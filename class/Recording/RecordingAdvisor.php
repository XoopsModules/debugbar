<?php

declare(strict_types=1);

namespace XoopsModules\Debugbar\Recording;

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

/**
 * Turns the numbers of a recording into suggestions.
 *
 * Returns keys and values, no sentences: the page takes the text from the language file. A suggestion
 * needs a real effect, so each limit has a fixed part in milliseconds and a share of the page.
 *
 * @phpstan-type Environment array{opcache: bool, opcache_full: bool, xdebug: string, debug_mode: bool, modules: int}
 * @phpstan-type Finding array{key: string, level: 'high'|'medium'|'info', ms: float, args: list<string|int>}
 */
final class RecordingAdvisor
{
    public const ENOUGH_VIEWS = 5;

    /** The blocks of XOOPS that show something else for each visitor or page. They must not get a cache time. */
    private const PERSONAL_BLOCKS = ['b_system_user_show', 'b_system_login_show', 'b_system_main_show', 'b_system_language_show', 'b_system_online_show'];

    /**
     * @param Environment $environment
     * @param RecordingReport|null $others requests that are not pages
     *
     * @return list<Finding> the most important first
     */
    public static function advise(RecordingReport $report, array $environment, bool $admin = false, ?RecordingReport $others = null): array
    {
        $found = [];
        $add = static function (string $key, string $level, float $ms, string|int ...$args) use (&$found): void {
            /** @var 'high'|'medium'|'info' $level */
            $found[] = ['key' => $key, 'level' => $level, 'ms' => $ms, 'args' => array_values($args)];
        };
        $matters = static fn (float $ms, float $least, float $share): bool => $ms >= $least && $report->share($ms) >= $share;
        $percent = static fn (float $ms): int => (int) round($report->share($ms) * 100);
        $round = static fn (float $ms): int => (int) round($ms);
        // A large share of a fast page is nothing to worry about
        $level = static fn (float $ms): string => $ms >= 80 && $report->share($ms) >= 0.15 ? 'high' : 'medium';

        if (! $environment['opcache']) {
            $add('OPCACHE_OFF', 'high', INF);
        } elseif ($environment['opcache_full']) {
            $add('OPCACHE_FULL', 'medium', 0.0);
        }
        if ($environment['xdebug'] !== '' && $environment['xdebug'] !== 'off') {
            $add('XDEBUG', 'high', INF, $environment['xdebug']);
        }
        if ($environment['debug_mode']) {
            $add('DEBUG_MODE', 'info', 0.0);
        }
        if ($report->views === 0) {
            return $found;
        }
        if ($report->views < self::ENOUGH_VIEWS) {
            $add('FEW_VIEWS', 'info', 0.0, $report->views, self::ENOUGH_VIEWS);
        }

        $cacheable = 0;
        foreach ($report->blocks as $block) {
            if ($block['func'] === 'b_system_main_show') {
                if ($matters($block['ms'], 30, 0.10)) {
                    $add('MAIN_MENU', $level($block['ms']), $block['ms'], $round($block['ms']), $percent($block['ms']), $environment['modules']);
                }
            } elseif ($matters($block['ms'], 20, 0.05)) {
                if (in_array($block['func'], self::PERSONAL_BLOCKS, true)) {
                    $add('BLOCK_PERSONAL', 'info', $block['ms'], $block['name'], $round($block['ms']), $percent($block['ms']));
                } elseif ($block['cached'] * 2 < $block['shown'] && $cacheable++ < 3) {
                    $add('BLOCK', $level($block['ms']), $block['ms'], $block['name'], $round($block['ms']), $percent($block['ms']));
                }
            }
        }
        $start = $report->parts['start'] ?? 0.0;
        if ($matters($start, 60, 0.15)) {
            $add('START', $level($start), $start, $round($start), $percent($start), $environment['modules']);
        }
        if ($admin && $matters($report->pageFloor, 200, 0.20)) {
            $add('ADMIN_MENU', $level($report->pageFloor), $report->pageFloor, $round($report->pageFloor), $percent($report->pageFloor), $environment['modules']);
        }
        if ($others !== null && $others->views >= 2 * $report->views && $others->avg >= 200) {
            $add('OTHERS', 'medium', $others->avg, $others->views, $round($others->avg), $others->mostUsed());
        }
        foreach ($report->modules as $module => $ms) {
            if (in_array($module, ['', 'system', 'debugbar'], true) || ! $matters($ms, 20, 0.05)) {
                continue;
            }
            if ($module === 'protector') {
                $add('PROTECTOR', 'info', $ms, $round($ms), $percent($ms));
            } else {
                $add('MODULE', $level($ms), $ms, $module, $round($ms), $percent($ms));
            }
        }
        if ($report->queryMs !== null && $matters($report->queryMs, 50, 0.25)) {
            $add('DATABASE', 'high', $report->queryMs, $round($report->queryMs), $percent($report->queryMs));
        } elseif ($report->queries >= 150) {
            $add('QUERIES', 'info', 0.0, $report->queries);
        }
        $render = $report->parts['render'] ?? 0.0;
        if ($matters($render, 100, 0.30)) {
            $add('RENDER', 'medium', $render, $round($render), $percent($render));
        }
        $slowest = $report->pages[0] ?? null;
        if ($slowest !== null && count($report->pages) > 1 && $slowest['avg'] >= 500 && $slowest['avg'] >= 2 * $report->median) {
            $add('PAGE', 'medium', $slowest['avg'] - $report->median, $slowest['url'], $round($slowest['avg']), $round($report->median));
        }

        $order = ['high' => 0, 'medium' => 1, 'info' => 2];
        usort($found, static fn (array $a, array $b): int => [$order[$a['level']], -$a['ms']] <=> [$order[$b['level']], -$b['ms']]);

        return $found;
    }

    /** @return Environment */
    public static function environment(): array
    {
        $status = function_exists('opcache_get_status') ? @opcache_get_status(false) : false;
        $enabled = is_array($status) ? (bool) ($status['opcache_enabled'] ?? false) : (bool) ini_get('opcache.enable') && extension_loaded('Zend OPcache');
        $statistics = is_array($status) && is_array($status['opcache_statistics'] ?? null) ? $status['opcache_statistics'] : [];
        $keys = (int) ($statistics['max_cached_keys'] ?? 0);

        return [
            'opcache' => $enabled,
            'opcache_full' => is_array($status) && ((bool) ($status['cache_full'] ?? false) || ($keys > 0 && (int) ($statistics['num_cached_keys'] ?? 0) >= 0.95 * $keys)),
            'xdebug' => extension_loaded('xdebug') ? (string) ini_get('xdebug.mode') : '',
            'debug_mode' => (int) ($GLOBALS['xoopsConfig']['debug_mode'] ?? 0) !== 0,
            'modules' => self::activeModules(),
        ];
    }

    private static function activeModules(): int
    {
        if (! function_exists('xoops_getActiveModules')) {
            return 0;
        }
        $modules = xoops_getActiveModules();

        return is_array($modules) ? count($modules) : 0;
    }
}
