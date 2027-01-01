<?php

declare(strict_types=1);

namespace XoopsModules\Debugbar\Recording;

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

/**
 * Files of the recordings, in XOOPS_VAR_PATH/debugbar/recordings.
 *
 * active.php       exists only while a recording runs: {id, started, until}
 * <id>.php         start and end of a recording
 * <id>.rows.php    one line of JSON per request
 * lock             held while something changes, so that requests at the same time do not disturb each other
 *
 * Files and not the database, because the question "is a recording running?" is asked on
 * every page view, before the database is connected. Without a recording it is one is_file().
 *
 * The folder can be inside the web root, and .htaccess works on Apache only. So each file is a PHP
 * file that ends at once: asked for in a browser, it shows nothing on any server.
 *
 * @phpstan-type Meta array{id: string, started: int, until: int}
 */
final class RecordingStore
{
    public const MINUTES = [5, 15, 30, 60];
    public const KEEP = 5;
    private const MAX_BYTES = 8 * 1024 * 1024;
    private const ID = '/^\d{8}-\d{6}-[a-f0-9]{6}$/D';
    private const GUARD = "<?php exit; __halt_compiler();\n";

    public function __construct(private readonly ?string $directory = null, private readonly int $maxBytes = self::MAX_BYTES)
    {
    }

    /** @return Meta|null the running recording; one whose time is over ends here by itself */
    public function active(int $now): ?array
    {
        if (! is_file($this->marker())) {
            return null;
        }
        $meta = $this->running($now);
        if ($meta === null) {
            // Look again under the lock: a new recording can have started in between
            $this->locked(function () use ($now): void {
                if ($this->running($now) === null) {
                    $this->remove($this->marker());
                }
            });
        }

        return $meta;
    }

    /**
     * Start a recording. While one is running, this gives the running one: a form that is sent twice must not end it.
     *
     * @return Meta|null null when the files cannot be written
     */
    public function start(int $minutes, int $now): ?array
    {
        $dir = $this->directory();
        if (! in_array($minutes, self::MINUTES, true) || (! is_dir($dir) && ! @mkdir($dir, 0755, true) && ! is_dir($dir))) {
            return null;
        }
        foreach (['index.html' => '<script>history.go(-1);</script>', '.htaccess' => "Require all denied\n"] as $name => $text) {
            if (! is_file($dir . '/' . $name)) {
                @file_put_contents($dir . '/' . $name, $text);
            }
        }

        return $this->locked(function () use ($minutes, $now): ?array {
            $running = $this->running($now);
            if ($running !== null) {
                return $running;
            }
            $meta = ['id' => gmdate('Ymd-His', $now) . '-' . bin2hex(random_bytes(3)), 'started' => $now, 'until' => $now + $minutes * 60];
            if (! $this->write($this->metaFile($meta['id']), $meta) || ! $this->write($this->marker(), $meta)) {
                $this->remove($this->metaFile($meta['id']));

                return null;
            }
            foreach (array_slice($this->all(), self::KEEP) as $old) {
                $this->erase($old['id']);
            }

            return $meta;
        });
    }

    /**
     * End the running recording now.
     *
     * @param string|null $id end only this one; another one that has started meanwhile goes on
     *
     * @return bool true when it does not run any more
     */
    public function stop(int $now, ?string $id = null): bool
    {
        if (! is_file($this->marker())) {
            return true;
        }

        return $this->locked(fn (): bool => $this->end($now, $id)) ?? false;
    }

    /** @param array<string, mixed> $row */
    public function append(string $id, array $row, int $now): bool
    {
        $json = json_encode($row, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_PARTIAL_OUTPUT_ON_ERROR);
        if (preg_match(self::ID, $id) !== 1 || $json === false) {
            return false;
        }

        return $this->locked(function () use ($id, $json, $now): bool {
            // Deleted while this page was still being made: do not bring it back
            if (! is_file($this->metaFile($id))) {
                return false;
            }
            $file = $this->rowsFile($id);
            clearstatcache(true, $file);
            $size = is_file($file) ? (int) filesize($file) : 0;
            $line = ($size === 0 ? self::GUARD : '') . $json . "\n";
            if ($size + strlen($line) > $this->maxBytes) {
                $this->end($now, $id);

                return false;
            }

            return @file_put_contents($file, $line, FILE_APPEND) === strlen($line);
        }) ?? false;
    }

    /** @return list<Meta> newest first */
    public function all(): array
    {
        $found = [];
        $files = glob($this->directory() . '/*.php');
        foreach ($files === false ? [] : $files as $file) {
            if (preg_match(self::ID, basename($file, '.php')) === 1) {
                $meta = $this->readMeta($file);
                if ($meta !== null) {
                    $found[] = $meta;
                }
            }
        }
        usort($found, static fn (array $a, array $b): int => [$b['started'], $b['id']] <=> [$a['started'], $a['id']]);

        return $found;
    }

    /**
     * One row after the other, because all rows of a large recording together need much memory.
     *
     * @return \Generator<int, array<string, mixed>>
     */
    public function rows(string $id): \Generator
    {
        foreach ($this->lines($id) as $line) {
            $row = json_decode($line, true);
            if (is_array($row)) {
                yield $row;
            }
        }
    }

    public function count(string $id): int
    {
        return iterator_count($this->lines($id));
    }

    public function delete(string $id): bool
    {
        if (preg_match(self::ID, $id) !== 1 || ! is_dir($this->directory())) {
            return false;
        }

        return $this->locked(fn (): bool => $this->erase($id)) ?? false;
    }

    /** Call it under the lock. */
    private function end(int $now, ?string $id): bool
    {
        $meta = $this->running($now);
        if ($meta !== null && $id !== null && $meta['id'] !== $id) {
            return true;
        }
        if ($meta !== null) {
            $meta['until'] = $now;
            // Only the shown duration is wrong when this fails. The recording must end anyway.
            $this->write($this->metaFile($meta['id']), $meta);
        }

        return $this->remove($this->marker());
    }

    /** Call it under the lock. */
    private function erase(string $id): bool
    {
        if (($this->readMeta($this->marker())['id'] ?? '') === $id && ! $this->remove($this->marker())) {
            return false;
        }

        return $this->remove($this->rowsFile($id)) && $this->remove($this->metaFile($id));
    }

    /** @return Meta|null */
    private function running(int $now): ?array
    {
        $meta = $this->readMeta($this->marker());

        return $meta === null || $now >= $meta['until'] || $now < $meta['started'] - 60 ? null : $meta;
    }

    /**
     * @template T
     *
     * @param \Closure(): T $do
     *
     * @return T|null null when the lock is not available
     */
    private function locked(\Closure $do): mixed
    {
        $handle = @fopen($this->directory() . '/lock', 'c');
        if ($handle === false) {
            return null;
        }

        try {
            return flock($handle, LOCK_EX) ? $do() : null;
        } finally {
            fclose($handle);
        }
    }

    private function directory(): string
    {
        if ($this->directory !== null && $this->directory !== '') {
            return $this->directory;
        }
        $data = defined('XOOPS_VAR_PATH') ? (string) constant('XOOPS_VAR_PATH') : '';

        return ($data !== '' ? $data : XOOPS_ROOT_PATH . '/cache') . '/debugbar/recordings';
    }

    private function marker(): string
    {
        return $this->directory() . '/active.php';
    }

    private function metaFile(string $id): string
    {
        return $this->directory() . '/' . $id . '.php';
    }

    private function rowsFile(string $id): string
    {
        return $this->directory() . '/' . $id . '.rows.php';
    }

    /** @return \Generator<int, string> */
    private function lines(string $id): \Generator
    {
        $file = $this->rowsFile($id);
        $handle = preg_match(self::ID, $id) === 1 && is_file($file) ? @fopen($file, 'r') : false;
        if ($handle === false) {
            return;
        }

        try {
            fgets($handle); // the guard
            while (($line = fgets($handle)) !== false) {
                if (trim($line) !== '') {
                    yield $line;
                }
            }
        } finally {
            fclose($handle);
        }
    }

    /** @return Meta|null */
    private function readMeta(string $file): ?array
    {
        $text = is_file($file) ? (string) @file_get_contents($file) : '';
        $data = str_starts_with($text, self::GUARD) ? json_decode(substr($text, strlen(self::GUARD)), true) : null;
        if (! is_array($data) || ! is_string($data['id'] ?? null) || preg_match(self::ID, $data['id']) !== 1
            || ! is_int($data['started'] ?? null) || ! is_int($data['until'] ?? null)) {
            return null;
        }

        return ['id' => $data['id'], 'started' => $data['started'], 'until' => $data['until']];
    }

    /**
     * Write a complete file next to the old one and exchange them, so that nobody reads half of it.
     *
     * @param Meta $meta
     */
    private function write(string $file, array $meta): bool
    {
        $text = self::GUARD . json_encode($meta, JSON_THROW_ON_ERROR);
        $new = $file . '.new';
        if (@file_put_contents($new, $text) === strlen($text) && @rename($new, $file)) {
            clearstatcache(true, $file);

            return true;
        }
        $this->remove($new);

        return false;
    }

    /** @return bool true when the file is gone */
    private function remove(string $file): bool
    {
        if (is_file($file)) {
            @unlink($file);
        }
        clearstatcache(true, $file);

        return ! is_file($file);
    }
}
