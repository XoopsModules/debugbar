<?php

declare(strict_types=1);

namespace XoopsModules\Debugbar\Tests\Unit\Recording;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use XoopsModules\Debugbar\Recording\RecordingAdvisor;
use XoopsModules\Debugbar\Recording\RecordingReport;
use XoopsModules\Debugbar\Recording\RecordingStore;
use XoopsModules\Debugbar\Recording\RequestRecorder;

if (! defined('XOOPS_ROOT_PATH')) {
    define('XOOPS_ROOT_PATH', dirname(__DIR__, 3));
}

#[CoversClass(RecordingStore::class)]
#[CoversClass(RequestRecorder::class)]
#[CoversClass(RecordingReport::class)]
#[CoversClass(RecordingAdvisor::class)]
final class RecordingTest extends TestCase
{
    private const CALM = ['opcache' => true, 'opcache_full' => false, 'xdebug' => '', 'debug_mode' => false, 'modules' => 20];

    private string $dir = '';

    protected function setUp(): void
    {
        $this->dir = sys_get_temp_dir() . '/debugbar-rec-' . bin2hex(random_bytes(4));
    }

    protected function tearDown(): void
    {
        if (! str_contains($this->dir, 'debugbar-rec-') || ! is_dir($this->dir)) {
            return;
        }
        foreach ([...(array) glob($this->dir . '/*'), $this->dir . '/.htaccess'] as $file) {
            if (is_file((string) $file)) {
                unlink((string) $file);
            }
        }
        rmdir($this->dir);
    }

    public function testARecordingEndsByItself(): void
    {
        $store = new RecordingStore($this->dir);
        self::assertNull($store->active(1000));
        $meta = $store->start(5, 1000);
        self::assertNotNull($meta);
        self::assertSame(1300, $meta['until']);
        self::assertSame($meta, $store->active(1299));
        self::assertNull($store->active(1300));
        self::assertFileDoesNotExist($this->dir . '/active.php');
        self::assertCount(1, $store->all(), 'the results stay');
        self::assertFileExists($this->dir . '/.htaccess');
    }

    public function testOnlyTheOfferedDurationsAreAccepted(): void
    {
        self::assertNull((new RecordingStore($this->dir))->start(100000, 1000));
    }

    public function testStopKeepsTheRealEnd(): void
    {
        $store = new RecordingStore($this->dir);
        $store->start(60, 1000);
        self::assertTrue($store->stop(1100));
        self::assertNull($store->active(1101));
        self::assertSame(1100, $store->all()[0]['until']);
    }

    public function testRowsComeBackAndADeletedRecordingStaysDeleted(): void
    {
        $store = new RecordingStore($this->dir);
        $id = $store->start(5, 1000)['id'] ?? '';
        self::assertTrue($store->append($id, ['ms' => 12.5, 'url' => "/\xff"], 1001));
        file_put_contents($this->dir . '/' . $id . '.rows.php', "broken\n", FILE_APPEND);
        self::assertSame([12.5], array_column(iterator_to_array($store->rows($id)), 'ms'));
        self::assertSame(2, $store->count($id));
        self::assertTrue($store->delete($id));
        self::assertNull($store->active(1002));
        self::assertFalse($store->append($id, ['ms' => 1], 1003));
        self::assertSame([], iterator_to_array($store->rows($id)));
        self::assertSame([], glob($this->dir . '/' . $id . '*'), 'nothing of it is left');
    }

    public function testAFullRecordingStops(): void
    {
        $store = new RecordingStore($this->dir, 70);
        $id = $store->start(60, 1000)['id'] ?? '';
        self::assertTrue($store->append($id, ['url' => '/a-long-enough-path'], 1001));
        self::assertFalse($store->append($id, ['url' => '/b-long-enough-path'], 1002));
        self::assertNull($store->active(1003));
        self::assertLessThanOrEqual(70, filesize($this->dir . '/' . $id . '.rows.php'), 'never more than allowed');
    }

    public function testALateRequestDoesNotEndTheNextRecording(): void
    {
        $store = new RecordingStore($this->dir, 70);
        $old = $store->start(5, 1000)['id'] ?? '';
        self::assertTrue($store->append($old, ['url' => '/a-long-enough-path'], 1001));
        $store->stop(1002);
        $new = $store->start(5, 1003)['id'] ?? '';
        self::assertFalse($store->append($old, ['url' => '/b-long-enough-path'], 1004));
        self::assertSame($new, $store->active(1005)['id'] ?? null);
        self::assertTrue($store->stop(1006, $old));
        self::assertSame($new, $store->active(1007)['id'] ?? null);
    }

    public function testAFormSentTwiceKeepsTheFirstRecording(): void
    {
        $store = new RecordingStore($this->dir);
        $first = $store->start(5, 1000);
        self::assertSame($first, $store->start(60, 1002));
        self::assertCount(1, $store->all());
    }

    public function testAFailedStartLeavesNothingBehind(): void
    {
        $store = new RecordingStore($this->dir);
        mkdir($this->dir . '/active.php', 0755, true);
        self::assertNull($store->start(5, 1000));
        rmdir($this->dir . '/active.php');
        self::assertSame([], $store->all());
        self::assertSame([], glob($this->dir . '/*.new'));
    }

    public function testABrowserSeesNothingOfTheFiles(): void
    {
        $store = new RecordingStore($this->dir);
        $id = $store->start(5, 1000)['id'] ?? '';
        $store->append($id, ['url' => '/<?php echo "seen"; ?>'], 1001);
        $files = glob($this->dir . '/*.php');
        self::assertIsArray($files);
        self::assertCount(3, $files);
        foreach ($files as $file) {
            self::assertSame('', shell_exec(escapeshellarg(PHP_BINARY) . ' -n -d display_errors=1 ' . escapeshellarg($file)) ?? '', basename($file));
        }
    }

    public function testALargeRecordingNeedsLittleMemory(): void
    {
        $store = new RecordingStore($this->dir);
        $id = $store->start(5, 1000)['id'] ?? '';
        $store->append($id, $this->row(1, [], ['full' => true]), 1001);
        $line = json_encode($this->row(5, [['name' => str_repeat('A', 100), 'module' => 'x', 'ms' => 1, 'cached' => false]], ['full' => true])) . "\n";
        file_put_contents($this->dir . '/' . $id . '.rows.php', str_repeat($line, 20000), FILE_APPEND);
        $before = memory_get_usage();
        memory_reset_peak_usage();
        self::assertSame(20001, (new RecordingReport($store->rows($id)))->views);
        self::assertLessThan(8 * 1024 * 1024, memory_get_peak_usage() - $before);
    }

    public function testOnlyTheNewestRecordingsAreKept(): void
    {
        $store = new RecordingStore($this->dir);
        for ($i = 1; $i <= RecordingStore::KEEP + 3; ++$i) {
            $store->start(5, 1000 * $i);
        }
        self::assertCount(RecordingStore::KEEP, $store->all());
        self::assertSame(1000 * (RecordingStore::KEEP + 3), $store->all()[0]['started']);
    }

    public function testAPathIsNoRecording(): void
    {
        $store = new RecordingStore($this->dir);
        self::assertSame([], iterator_to_array($store->rows('../../mainfile')));
        self::assertSame(0, $store->count('../../mainfile'));
        self::assertFalse($store->delete('../../mainfile'));
        self::assertFalse($store->append('../x', [], 1));
    }

    public function testThePartsOfAPageAddUp(): void
    {
        $now = 10.0;
        $recorder = new RequestRecorder(9.9, 10.0, static function () use (&$now): float {
            return $now;
        });
        $at = static function (float $time, \Closure $do) use (&$now): void {
            $now = $time;
            $do();
        };
        $block = static fn (string $name, bool $cached = false): array => ['channel' => 'Blocks', 'name' => $name, 'cached' => $cached];
        $at(10.2, static fn () => $recorder->event('coreincludecommonend'));
        $at(10.3, static fn () => $recorder->event('coreheaderstart'));
        $recorder->plan('_MI_MENU', 'system', 'b_system_main_show', 'Main Menu');
        $at(10.35, static fn () => $recorder->log('debug', '', $block('_MI_MENU')));
        $at(10.55, static fn () => $recorder->log('debug', '', $block('News &amp; more', true)));
        $at(10.56, static fn () => $recorder->event('some.other.event'));
        $at(10.6, static fn () => $recorder->event('coreheaderend'));
        $recorder->log('debug', 'SELECT secret', ['channel' => 'Queries', 'sql' => 'SELECT secret', 'query_time' => null]);
        $recorder->listener('UserlogCorePreload', 5.0);
        $recorder->listener('UserlogSystemPreload', 2.0);
        $at(10.7, static fn () => $recorder->event('corefooterstart'));
        $now = 11.0;
        $row = $recorder->finish(static fn (string $class): string => 'userlog');

        self::assertSame(1100.0, $row['ms']);
        self::assertSame(['start' => 100.0, 'boot' => 200.0, 'page' => 200.0, 'blocks' => 250.0, 'theme' => 50.0, 'render' => 300.0], $row['parts']);
        self::assertSame([
            ['name' => 'Main Menu', 'module' => 'system', 'func' => 'b_system_main_show', 'ms' => 200.0, 'cached' => false],
            ['name' => 'News & more', 'module' => '', 'func' => '', 'ms' => 50.0, 'cached' => true],
        ], $row['blocks']);
        self::assertSame(['userlog' => 7.0], $row['listeners']);
        self::assertSame(1, $row['queries']);
        self::assertNull($row['query_ms']);
        self::assertStringNotContainsString('secret', (string) json_encode($row));
    }

    public function testAPageThatStopsEarlyStillAddsUp(): void
    {
        $recorder = new RequestRecorder(1.0, 1.1, static fn (): float => 1.5);
        $row = $recorder->finish(static fn (string $class): string => $class);
        self::assertSame(500.0, $row['ms']);
        self::assertSame(500.0, array_sum($row['parts']));
        self::assertFalse($row['full']);
    }

    public function testAPageOfTheAdministrationIsAFullPage(): void
    {
        foreach (['systemclassguiheader', 'systemclassguifooterstart', 'coreheaderend'] as $event) {
            $recorder = new RequestRecorder(1.0, 1.1, static fn (): float => 1.5);
            $recorder->event($event);
            self::assertTrue($recorder->finish(static fn (string $class): string => $class)['full'], $event);
        }
    }

    public function testImagesDoNotHideTheMainMenu(): void
    {
        $menu = [['name' => 'Main Menu', 'module' => 'system', 'func' => 'b_system_main_show', 'ms' => 600, 'cached' => false]];
        $rows = [
            ...array_fill(0, 2, $this->row(2000, $menu, ['full' => true])),
            ...array_fill(0, 15, $this->row(500, [], ['full' => false, 'url' => '/image.php'])),
            $this->row(900, [], ['full' => true, 'admin' => true]),
        ];
        $areas = ['site' => [], 'admin' => [], 'other' => []];
        foreach ($rows as $row) {
            $areas[RecordingReport::area($row)][] = $row;
        }
        self::assertSame(['site' => 2, 'admin' => 1, 'other' => 15], array_map(count(...), $areas));
        $found = RecordingAdvisor::advise(new RecordingReport($areas['site']), self::CALM, false, new RecordingReport($areas['other']));
        self::assertSame(['MAIN_MENU', 'OTHERS', 'FEW_VIEWS'], array_column($found, 'key'));
        self::assertSame([600, 30, 20], $found[0]['args']);
        self::assertSame([15, 500, '/image.php'], $found[1]['args']);
    }

    public function testWhatAllPagesOfTheAdministrationShareIsFound(): void
    {
        $page = fn (string $url, float $ms): array => $this->row(3000, [], ['url' => $url, 'parts' => ['page' => $ms]]);
        $rows = [$page('/a', 2400), $page('/a', 2300), $page('/b', 2500), $page('/c', 2900), $page('/c', 2900)];
        $report = new RecordingReport($rows);
        self::assertSame(2300.0, $report->pageFloor);
        self::assertSame(['ADMIN_MENU'], array_column(RecordingAdvisor::advise($report, self::CALM, true), 'key'));
        self::assertSame([], RecordingAdvisor::advise($report, self::CALM));
        $rows[] = $page('/fast', 20);
        self::assertSame([], RecordingAdvisor::advise(new RecordingReport($rows), self::CALM, true));
        self::assertSame(0.0, (new RecordingReport(array_slice($rows, 0, 3)))->pageFloor, 'two pages are not enough');
    }

    public function testTheReportAverages(): void
    {
        $report = new RecordingReport([
            $this->row(100, [['name' => 'A', 'module' => 'x', 'ms' => 50, 'cached' => false]], ['url' => '/a', 'queries' => 10, 'query_ms' => 20]),
            $this->row(300, [], ['url' => '/b', 'queries' => 30]),
            ['ms' => 'broken', 'blocks' => 'broken', 'parts' => null],
        ]);
        self::assertSame(3, $report->views);
        self::assertEqualsWithDelta(133.3, $report->avg, 0.1);
        self::assertSame(100.0, $report->median);
        self::assertSame(300.0, $report->max);
        self::assertSame(20.0, $report->queryMs);
        self::assertSame('/b', $report->pages[0]['url']);
        self::assertSame(1, $report->blocks[0]['shown']);
        self::assertSame(50.0, $report->blocks[0]['each']);
        self::assertEqualsWithDelta(16.7, $report->blocks[0]['ms'], 0.1);
    }

    public function testAnEmptyReportHasNoDivisionByZero(): void
    {
        $report = new RecordingReport([]);
        self::assertSame(0.0, $report->avg);
        self::assertSame(0.0, $report->share(5));
        self::assertSame([], RecordingAdvisor::advise($report, self::CALM));
    }

    public function testAFastSiteGetsNoSuggestions(): void
    {
        $rows = array_fill(0, 10, $this->row(80, [['name' => 'A', 'module' => 'x', 'ms' => 10, 'cached' => false]]));
        self::assertSame([], RecordingAdvisor::advise(new RecordingReport($rows), self::CALM));
    }

    public function testALargeShareOfAFastPageIsNotImportant(): void
    {
        $rows = array_fill(0, 10, $this->row(100, [['name' => 'Main Menu', 'module' => 'system', 'func' => 'b_system_main_show', 'ms' => 32, 'cached' => false]]));
        self::assertSame(['medium'], array_column(RecordingAdvisor::advise(new RecordingReport($rows), self::CALM), 'level'));
    }

    public function testTheSlowPartsAreFoundTheMostImportantFirst(): void
    {
        $rows = array_fill(0, 10, $this->row(1000, [
            ['name' => 'Main Menu', 'module' => 'system', 'func' => 'b_system_main_show', 'ms' => 400, 'cached' => false],
            ['name' => 'News', 'module' => 'news', 'func' => 'b_news', 'ms' => 90, 'cached' => false],
            ['name' => 'Cached', 'module' => 'news', 'func' => 'b_cached', 'ms' => 90, 'cached' => true],
            ['name' => 'Login', 'module' => 'system', 'func' => 'b_system_login_show', 'ms' => 90, 'cached' => false],
        ], ['parts' => ['start' => 200], 'listeners' => ['seo' => 60, 'protector' => 95, 'system' => 300, 'debugbar' => 500]]));
        $found = RecordingAdvisor::advise(new RecordingReport($rows), ['opcache' => false, 'xdebug' => 'debug', 'modules' => 182] + self::CALM);
        self::assertSame(['OPCACHE_OFF', 'XDEBUG', 'MAIN_MENU', 'START', 'BLOCK', 'MODULE', 'PROTECTOR', 'BLOCK_PERSONAL'], array_column($found, 'key'));
        self::assertSame([400, 40, 182], $found[2]['args']);
        self::assertSame(['News', 90, 9], $found[4]['args']);
    }

    public function testEverySuggestionHasItsTextsWithTheRightPlaceholders(): void
    {
        $root = dirname(__DIR__, 3);
        $language = (string) file_get_contents($root . '/language/english/admin.php');
        preg_match_all("/define\\('(_AM_DEBUGBAR_REC_\\w+)', '((?:[^'\\\\]|\\\\.)*)'\\)/", $language, $matches);
        self::assertSame($matches[1], array_values(array_unique($matches[1])), 'a name is used twice');
        $texts = array_combine($matches[1], $matches[2]);
        preg_match_all("/\\\$add\\('(\\w+)',[^;]*;/", (string) file_get_contents($root . '/class/Recording/RecordingAdvisor.php'), $keys);
        self::assertGreaterThan(12, count($keys[1]));
        foreach ($keys[1] as $key) {
            self::assertArrayHasKey('_AM_DEBUGBAR_REC_' . $key, $texts);
            self::assertArrayHasKey('_AM_DEBUGBAR_REC_' . $key . '_FIX', $texts);
        }
        self::assertSame('The block "News" takes 90 ms per page (9 %).', vsprintf($texts['_AM_DEBUGBAR_REC_BLOCK'], ['News', 90, 9]));
        preg_match_all('/_AM_DEBUGBAR_REC_[A-Z_]+[A-Z]/', (string) file_get_contents($root . '/admin/record.php'), $used);
        foreach (array_unique($used[0]) as $constant) {
            if (! in_array($constant, ['_AM_DEBUGBAR_REC_LEVEL', '_AM_DEBUGBAR_REC_PART'], true)) {
                self::assertArrayHasKey($constant, $texts);
            }
        }
        foreach (RecordingReport::PARTS as $part) {
            self::assertArrayHasKey('_AM_DEBUGBAR_REC_PART_' . strtoupper($part), $texts);
        }
    }

    public function testThePageIsForWebmastersAndChecksTheToken(): void
    {
        $page = (string) file_get_contents(dirname(__DIR__, 3) . '/admin/record.php');
        self::assertLessThan(strpos($page, 'new RecordingStore'), strpos($page, '! AccessPolicy::isSiteAdmin()'));
        self::assertLessThan(strpos($page, '->start('), strpos($page, "->check(true, false, 'DEBUGBAR_RECORD')"));
    }

    /**
     * @param list<array<string, mixed>> $blocks
     * @param array<string, mixed> $more
     *
     * @return array<string, mixed>
     */
    private function row(float $ms, array $blocks, array $more = []): array
    {
        return $more + ['url' => '/', 'ms' => $ms, 'blocks' => $blocks, 'parts' => [], 'listeners' => [], 'queries' => 5, 'query_ms' => null];
    }
}
