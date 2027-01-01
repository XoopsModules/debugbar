<?php

declare(strict_types=1);

namespace XoopsModules\Debugbar\Recording;

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

/**
 * Measures one page view while a recording runs.
 *
 * Registered with XoopsLogger, which passes on every block and query also when debug mode is off,
 * and with PreloadEventSpy, which reports events and the time of each listener. It prints nothing,
 * keeps no SQL and no user data, and only adds up times.
 *
 * XOOPS says when a block starts, not when it ends. So a block lasts until the next block starts,
 * or until the theme has collected all of them.
 */
final class RequestRecorder
{
    /** Events that mark the parts of a page view, as XoopsPreload writes them */
    private const MARKS = [
        'coreincludecommonend' => 'boot',
        'coreheaderstart' => 'header',
        'coreheaderend' => 'body',
        'corefooterstart' => 'footer',
        // The administration. XOOPS 2.7 reports only the second one.
        'systemclassguiheaderstart' => 'header',
        'systemclassguiheader' => 'body',
        'systemclassguifooterstart' => 'footer',
    ];

    /** @var array<string, float> */
    private array $marks = [];

    /** @var list<array{name: string, ms: float, cached: bool}> */
    private array $blocks = [];

    /** @var array{name: string, cached: bool, start: float}|null */
    private ?array $open = null;

    /** @var array<string, array{module: string, func: string, label: string}> */
    private array $planned = [];

    /** @var array<string, float> class of the listener => ms */
    private array $listeners = [];

    private int $queries = 0;
    private float $queryMs = 0.0;
    private bool $queryTimed = false;

    /** @var \Closure(): float */
    private readonly \Closure $clock;

    /** @param (\Closure(): float)|null $clock */
    public function __construct(private readonly float $requestStart, private readonly float $recorderStart, ?\Closure $clock = null)
    {
        $this->clock = $clock ?? static fn (): float => microtime(true);
    }

    /** @param string $name in lower case and without dots */
    public function event(string $name): void
    {
        $part = self::MARKS[$name] ?? null;
        if ($part === null) {
            return;
        }
        $now = ($this->clock)();
        $this->marks[$part] ??= $now;
        if ($part === 'body' || $part === 'footer') {
            $this->closeBlock($now);
        }
    }

    public function listener(string $class, float $ms): void
    {
        $this->listeners[$class] = ($this->listeners[$class] ?? 0.0) + $ms;
    }

    /** What the page is going to show. Only the name of a block arrives later, so its module is kept here. */
    public function plan(string $name, string $module, string $function, string $label = ''): void
    {
        $this->planned[$name] ??= ['module' => $module, 'func' => $function, 'label' => $label];
    }

    /** @param array<string, mixed> $context */
    public function log(mixed $level, mixed $message, array $context = []): void
    {
        $channel = $context['channel'] ?? '';
        if ($channel === 'Queries') {
            ++$this->queries;
            if (is_numeric($context['query_time'] ?? null)) {
                $this->queryTimed = true;
                $this->queryMs += (float) $context['query_time'] * 1000;
            }
        } elseif ($channel === 'Blocks') {
            $now = ($this->clock)();
            $this->closeBlock($now);
            $this->open = ['name' => (string) ($context['name'] ?? ''), 'cached' => (bool) ($context['cached'] ?? false), 'start' => $now];
        }
    }

    /**
     * @param \Closure(string): string $moduleOf name of the module to which a listener class belongs
     *
     * @return array<string, mixed>
     */
    public function finish(\Closure $moduleOf): array
    {
        $end = ($this->clock)();
        $this->closeBlock($end);
        $total = $this->ms($this->requestStart, $end);
        $before = $this->ms($this->requestStart, $this->recorderStart);
        $blocks = array_sum(array_column($this->blocks, 'ms'));

        $boot = $this->ms($this->recorderStart, $this->marks['boot'] ?? $end);
        $theme = $render = 0.0;
        if (isset($this->marks['header'], $this->marks['body'])) {
            $theme = max(0.0, $this->ms($this->marks['header'], $this->marks['body']) - $blocks);
        }
        if (isset($this->marks['footer'])) {
            $render = $this->ms($this->marks['footer'], $end);
        }
        $modules = [];
        foreach ($this->listeners as $class => $ms) {
            if ($ms >= 0.05) {
                $module = $moduleOf($class);
                $modules[$module] = ($modules[$module] ?? 0.0) + $ms;
            }
        }
        arsort($modules);

        return [
            'ms' => round($total, 1),
            // false: an image, a style sheet, a redirect, an answer to a script
            'full' => isset($this->marks['body']) || isset($this->marks['footer']),
            'parts' => array_map(static fn (float $ms): float => round($ms, 1), [
                'start' => $before,
                'boot' => $boot,
                'page' => max(0.0, $total - $before - $boot - $blocks - $theme - $render),
                'blocks' => $blocks,
                'theme' => $theme,
                'render' => $render,
            ]),
            'queries' => $this->queries,
            'query_ms' => $this->queryTimed ? round($this->queryMs, 1) : null,
            'blocks' => array_map(fn (array $block): array => [
                'name' => html_entity_decode(($this->planned[$block['name']]['label'] ?? '') !== '' ? $this->planned[$block['name']]['label'] : $block['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                'module' => $this->planned[$block['name']]['module'] ?? '',
                'func' => $this->planned[$block['name']]['func'] ?? '',
                'ms' => round($block['ms'], 1),
                'cached' => $block['cached'],
            ], $this->blocks),
            'listeners' => array_map(static fn (float $ms): float => round($ms, 1), $modules),
        ];
    }

    private function closeBlock(float $now): void
    {
        if ($this->open !== null) {
            $this->blocks[] = ['name' => $this->open['name'], 'ms' => $this->ms($this->open['start'], $now), 'cached' => $this->open['cached']];
            $this->open = null;
        }
    }

    private function ms(float $from, float $to): float
    {
        return max(0.0, ($to - $from) * 1000);
    }
}
