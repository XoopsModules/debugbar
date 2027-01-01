<?php

declare(strict_types=1);

namespace XoopsModules\Debugbar\Recording;

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

/**
 * Averages of a recording. All times are milliseconds per page view, so that the blocks,
 * modules and parts of a page can be compared with each other.
 *
 * @phpstan-type BlockRow array{name: string, module: string, func: string, ms: float, shown: int, each: float, cached: int}
 * @phpstan-type PageRow array{url: string, views: int, avg: float, max: float, queries: int}
 */
final class RecordingReport
{
    public const PARTS = ['start', 'boot', 'page', 'blocks', 'theme', 'render'];

    public readonly int $views;
    public readonly float $avg;
    public readonly float $median;
    public readonly float $max;
    public readonly int $queries;
    public readonly ?float $queryMs;

    /** @var array<string, float> */
    public readonly array $parts;

    /** @var list<BlockRow> */
    public readonly array $blocks;

    /** @var array<string, float> module => ms */
    public readonly array $modules;

    /** @var list<PageRow> */
    public readonly array $pages;

    /** What the code of the page takes at least, whichever page it is; 0 when fewer than three pages were seen */
    public readonly float $pageFloor;

    /** @param list<array<string, mixed>> $rows */
    public function __construct(array $rows)
    {
        $this->views = count($rows);
        $count = max(1, $this->views);
        $times = $parts = $blocks = $modules = $pages = $floors = [];
        $queries = 0;
        $queryMs = 0.0;
        $timed = 0;
        foreach ($rows as $row) {
            $ms = self::number($row['ms'] ?? 0);
            $times[] = $ms;
            $rowQueries = (int) self::number($row['queries'] ?? 0);
            $queries += $rowQueries;
            if (is_numeric($row['query_ms'] ?? null)) {
                ++$timed;
                $queryMs += (float) $row['query_ms'];
            }
            $rowParts = is_array($row['parts'] ?? null) ? $row['parts'] : [];
            foreach (self::PARTS as $part) {
                $parts[$part] = ($parts[$part] ?? 0.0) + self::number($rowParts[$part] ?? 0) / $count;
            }
            foreach (is_array($row['blocks'] ?? null) ? $row['blocks'] : [] as $block) {
                if (! is_array($block)) {
                    continue;
                }
                $key = self::text($block['module'] ?? '') . "\0" . self::text($block['name'] ?? '');
                $blocks[$key] ??= ['name' => self::text($block['name'] ?? ''), 'module' => self::text($block['module'] ?? ''), 'func' => self::text($block['func'] ?? ''), 'sum' => 0.0, 'shown' => 0, 'cached' => 0];
                $blocks[$key]['sum'] += self::number($block['ms'] ?? 0);
                ++$blocks[$key]['shown'];
                $blocks[$key]['cached'] += ($block['cached'] ?? false) === true ? 1 : 0;
            }
            foreach (is_array($row['listeners'] ?? null) ? $row['listeners'] : [] as $module => $listenerMs) {
                $modules[(string) $module] = ($modules[(string) $module] ?? 0.0) + self::number($listenerMs) / $count;
            }
            $url = self::text($row['url'] ?? '');
            $pages[$url] ??= ['url' => $url, 'views' => 0, 'sum' => 0.0, 'max' => 0.0, 'queries' => 0];
            ++$pages[$url]['views'];
            $pages[$url]['sum'] += $ms;
            $pages[$url]['max'] = max($pages[$url]['max'], $ms);
            $pages[$url]['queries'] += $rowQueries;
            $pageMs = self::number($rowParts['page'] ?? 0);
            $floors[$url] = min($floors[$url] ?? $pageMs, $pageMs);
        }
        sort($times);
        $middle = intdiv($this->views, 2);
        $this->avg = array_sum($times) / $count;
        $this->median = $times === [] ? 0.0 : ($this->views % 2 === 1 ? $times[$middle] : ($times[$middle - 1] + $times[$middle]) / 2);
        $this->max = $times === [] ? 0.0 : $times[$this->views - 1];
        $this->queries = (int) round($queries / $count);
        $this->queryMs = $timed === 0 ? null : $queryMs / $timed;
        $this->parts = $parts;
        arsort($modules);
        $this->modules = $modules;

        $blockRows = [];
        foreach ($blocks as $block) {
            $blockRows[] = ['name' => $block['name'], 'module' => $block['module'], 'func' => $block['func'], 'ms' => $block['sum'] / $count, 'shown' => $block['shown'], 'each' => $block['sum'] / $block['shown'], 'cached' => $block['cached']];
        }
        usort($blockRows, static fn (array $a, array $b): int => $b['ms'] <=> $a['ms']);
        $this->blocks = $blockRows;

        $pageRows = [];
        foreach ($pages as $page) {
            $pageRows[] = ['url' => $page['url'], 'views' => $page['views'], 'avg' => $page['sum'] / $page['views'], 'max' => $page['max'], 'queries' => (int) round($page['queries'] / $page['views'])];
        }
        usort($pageRows, static fn (array $a, array $b): int => $b['avg'] <=> $a['avg']);
        $this->pages = $pageRows;
        $this->pageFloor = count($floors) < 3 ? 0.0 : min($floors);
    }

    /**
     * A site answers more than pages: images through image.php, style sheets, scripts, redirects.
     * They have no blocks and no theme, so together with pages they would spoil every average.
     *
     * @param list<array<string, mixed>> $rows
     *
     * @return array{site: list<array<string, mixed>>, admin: list<array<string, mixed>>, other: list<array<string, mixed>>}
     */
    public static function split(array $rows): array
    {
        $areas = ['site' => [], 'admin' => [], 'other' => []];
        foreach ($rows as $row) {
            $admin = ($row['admin'] ?? false) === true;
            $parts = is_array($row['parts'] ?? null) ? $row['parts'] : [];
            // Recordings of the first test version do not say what a request was
            $full = $row['full'] ?? ($admin || self::number($parts['render'] ?? 0) > 0);
            $areas[$full !== true ? 'other' : ($admin ? 'admin' : 'site')][] = $row;
        }

        return $areas;
    }

    /** The path that was asked for most often */
    public function mostUsed(): string
    {
        $views = array_column($this->pages, 'views', 'url');
        arsort($views);

        return (string) array_key_first($views);
    }

    /** @return float 0 to 1 */
    public function share(float $ms): float
    {
        return $this->avg > 0 ? min(1.0, $ms / $this->avg) : 0.0;
    }

    private static function number(mixed $value): float
    {
        return is_numeric($value) ? max(0.0, (float) $value) : 0.0;
    }

    private static function text(mixed $value): string
    {
        return is_scalar($value) ? (string) $value : '';
    }
}
