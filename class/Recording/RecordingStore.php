<?php

declare(strict_types=1);

namespace XoopsModules\Debugbar\Recording;

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

/**
 * Files of the recordings, in XOOPS_VAR_PATH/debugbar/recordings.
 *
 * active.json   exists only while a recording runs: {id, started, until}
 * <id>.json     start and end of a recording
 * <id>.jsonl    one line per page view
 *
 * Files and not the database, because the question "is a recording running?" is asked on
 * every page view, before the database is connected. Without a recording it is one is_file().
 *
 * @phpstan-type Meta array{id: string, started: int, until: int}
 */
final class RecordingStore
{
    public const MINUTES = [5, 15, 30, 60];
    public const KEEP = 5;
    private const MAX_BYTES = 8 * 1024 * 1024;
    private const ID = '/^\d{8}-\d{6}-[a-f0-9]{6}$/D';

    public function __construct(private readonly ?string $directory = null, private readonly int $maxBytes = self::MAX_BYTES)
    {
    }

    /** @return Meta|null the running recording; one whose time is over ends here by itself */
    public function active(int $now): ?array
    {
        $file = $this->directory() . '/active.json';
        if (! is_file($file)) {
            return null;
        }
        $meta = $this->readMeta($file);
        if ($meta === null || $now >= $meta['until'] || $now < $meta['started'] - 60) {
            $this->remove($file);

            return null;
        }

        return $meta;
    }

    /** @return Meta|null null when the files cannot be written */
    public function start(int $minutes, int $now): ?array
    {
        if (! in_array($minutes, self::MINUTES, true)) {
            return null;
        }
        $this->stop($now);
        $dir = $this->directory();
        if (! is_dir($dir) && ! @mkdir($dir, 0755, true) && ! is_dir($dir)) {
            return null;
        }
        // The folder can be inside the web root, and .htaccess works on Apache only
        foreach (['index.html' => '<script>history.go(-1);</script>', '.htaccess' => "Require all denied\n"] as $name => $text) {
            if (! is_file($dir . '/' . $name)) {
                @file_put_contents($dir . '/' . $name, $text);
            }
        }
        $meta = ['id' => gmdate('Ymd-His', $now) . '-' . bin2hex(random_bytes(3)), 'started' => $now, 'until' => $now + $minutes * 60];
        if (! $this->write($dir . '/' . $meta['id'] . '.json', $meta) || ! $this->write($dir . '/active.json', $meta)) {
            return null;
        }
        $this->prune();

        return $meta;
    }

    /** End the running recording now. */
    public function stop(int $now): void
    {
        $meta = $this->active($now);
        if ($meta === null) {
            return;
        }
        $meta['until'] = $now;
        $this->write($this->directory() . '/' . $meta['id'] . '.json', $meta);
        $this->remove($this->directory() . '/active.json');
    }

    /** @param array<string, mixed> $row */
    public function append(string $id, array $row, int $now): bool
    {
        if (preg_match(self::ID, $id) !== 1) {
            return false;
        }
        $file = $this->directory() . '/' . $id . '.jsonl';
        // Deleted while this page was still being made: do not bring it back
        if (! is_file($this->directory() . '/' . $id . '.json')) {
            return false;
        }
        if (is_file($file) && (int) filesize($file) >= $this->maxBytes) {
            $this->stop($now);

            return false;
        }
        $json = json_encode($row, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_PARTIAL_OUTPUT_ON_ERROR);

        return $json !== false && @file_put_contents($file, $json . "\n", FILE_APPEND | LOCK_EX) !== false;
    }

    /** @return list<Meta> newest first */
    public function all(): array
    {
        $found = [];
        foreach ($this->files('*.json') as $file) {
            if (preg_match(self::ID, basename($file, '.json')) === 1) {
                $meta = $this->readMeta($file);
                if ($meta !== null) {
                    $found[] = $meta;
                }
            }
        }
        usort($found, static fn (array $a, array $b): int => [$b['started'], $b['id']] <=> [$a['started'], $a['id']]);

        return $found;
    }

    /** @return list<array<string, mixed>> */
    public function rows(string $id): array
    {
        $file = $this->directory() . '/' . $id . '.jsonl';
        if (preg_match(self::ID, $id) !== 1 || ! is_file($file)) {
            return [];
        }
        $rows = [];
        foreach ((array) file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $row = json_decode((string) $line, true);
            if (is_array($row)) {
                $rows[] = $row;
            }
        }

        return $rows;
    }

    public function delete(string $id): bool
    {
        if (preg_match(self::ID, $id) !== 1) {
            return false;
        }
        $active = $this->directory() . '/active.json';
        if (is_file($active) && ($this->readMeta($active)['id'] ?? '') === $id) {
            $this->remove($active);
        }
        $this->remove($this->directory() . '/' . $id . '.json');
        $this->remove($this->directory() . '/' . $id . '.jsonl');

        return ! is_file($this->directory() . '/' . $id . '.json');
    }

    private function prune(): void
    {
        foreach (array_slice($this->all(), self::KEEP) as $old) {
            $this->delete($old['id']);
        }
    }

    private function directory(): string
    {
        if ($this->directory !== null && $this->directory !== '') {
            return $this->directory;
        }

        return (defined('XOOPS_VAR_PATH') ? XOOPS_VAR_PATH : XOOPS_ROOT_PATH . '/cache') . '/debugbar/recordings';
    }

    /** @return list<string> */
    private function files(string $pattern): array
    {
        $files = glob($this->directory() . '/' . $pattern);

        return $files === false ? [] : $files;
    }

    /** @return Meta|null */
    private function readMeta(string $file): ?array
    {
        $data = json_decode((string) @file_get_contents($file), true);
        if (! is_array($data) || ! is_string($data['id'] ?? null) || preg_match(self::ID, $data['id']) !== 1
            || ! is_int($data['started'] ?? null) || ! is_int($data['until'] ?? null)) {
            return null;
        }

        return ['id' => $data['id'], 'started' => $data['started'], 'until' => $data['until']];
    }

    /** @param Meta $meta */
    private function write(string $file, array $meta): bool
    {
        return @file_put_contents($file, json_encode($meta, JSON_THROW_ON_ERROR), LOCK_EX) !== false;
    }

    private function remove(string $file): void
    {
        if (is_file($file)) {
            @unlink($file);
            clearstatcache(true, $file);
        }
    }
}
