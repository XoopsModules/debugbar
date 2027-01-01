<?php

declare(strict_types=1);

/**
 * DebugBar Module - Record page views and say what is slow
 *
 * Works without debug mode and without the toolbar: it shows times, names of blocks and modules
 * and paths of pages, but no SQL, no error texts and nothing about visitors. Webmasters only.
 *
 * @copyright       (c) 2000-2027 XOOPS Project (https://xoops.org)
 * @license             GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 * @package             debugbar
 */

use Xmf\Module\Admin;
use Xmf\Request;
use XoopsModules\Debugbar\Admin\AccessPolicy;
use XoopsModules\Debugbar\Recording\RecordingAdvisor;
use XoopsModules\Debugbar\Recording\RecordingReport;
use XoopsModules\Debugbar\Recording\RecordingStore;

require_once __DIR__ . '/admin_header.php';

if (! AccessPolicy::isSiteAdmin()) {
    redirect_header('index.php', 3, _AM_DEBUGBAR_REC_FORBIDDEN);
    exit;
}

$store = new RecordingStore();
$now = time();

$op = Request::getCmd('op', '', 'POST');
if ($op !== '') {
    if (! $GLOBALS['xoopsSecurity']->check(true, false, 'DEBUGBAR_RECORD')) {
        redirect_header('record.php', 3, _AM_DEBUGBAR_REC_BAD_TOKEN);
        exit;
    }
    $message = _AM_DEBUGBAR_REC_FAILED;
    if ($op === 'start') {
        $started = $store->start(Request::getInt('minutes', 15, 'POST'), $now);
        $message = $started === null ? _AM_DEBUGBAR_REC_FAILED : _AM_DEBUGBAR_REC_STARTED;
    } elseif ($op === 'stop') {
        $message = $store->stop($now) ? _AM_DEBUGBAR_REC_STOPPED : _AM_DEBUGBAR_REC_FAILED;
    } elseif ($op === 'delete') {
        $message = $store->delete(Request::getString('id', '', 'POST')) ? _AM_DEBUGBAR_REC_DELETED : _AM_DEBUGBAR_REC_FAILED;
    }
    redirect_header('record.php', 1, $message);
    exit;
}

$moduleWorkspace->header();
$moduleWorkspace->navigation(Admin::getInstance(), basename(__FILE__));

$esc = static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$ms = static fn (float $value): string => number_format($value, $value < 10 ? 1 : 0) . '&nbsp;ms';
$percent = static fn (float $share): string => round($share * 100) . '&nbsp;%';
$bar = static fn (float $share): string => '<div class="debugbar-rec-bar" aria-hidden="true"><span style="width:' . round(min(1.0, $share) * 100, 1) . '%"></span></div>';
$form = static fn (string $fields, string $button): string => '<form method="post" action="record.php">'
    . $GLOBALS['xoopsSecurity']->getTokenHTML('DEBUGBAR_RECORD') . $fields
    . '<button class="formButton btn btn-primary" type="submit">' . $esc($button) . '</button></form>';
/** @param list<string> $headers @param list<list<string>> $rows cells are HTML already */
$table = static function (array $headers, array $rows) use ($esc): string {
    $html = '<div class="debugbar-rec-scroll"><table class="outer debugbar-rec-table"><thead><tr>';
    foreach ($headers as $header) {
        $html .= '<th scope="col">' . $esc($header) . '</th>';
    }
    $html .= '</tr></thead><tbody>';
    foreach ($rows as $i => $row) {
        $html .= '<tr class="' . ($i % 2 === 0 ? 'even' : 'odd') . '"><td>' . implode('</td><td>', $row) . '</td></tr>';
    }

    return $html . '</tbody></table></div>';
};

echo '<style>
.debugbar-rec h3{margin:1.5em 0 .5em}
.debugbar-rec-box{padding:.8em 1em;margin:.6em 0;border:1px solid var(--border-color,#ccc);border-inline-start:4px solid var(--debugbar-rec,#4a78b5);border-radius:4px}
.debugbar-rec-high{--debugbar-rec:#c0392b}.debugbar-rec-medium{--debugbar-rec:#d68910}.debugbar-rec-info{--debugbar-rec:#4a78b5}.debugbar-rec-good{--debugbar-rec:#2e8b57}
.debugbar-rec-box p{margin:.3em 0}
.debugbar-rec-scroll{overflow-x:auto}
.debugbar-rec-table{width:100%;border-collapse:collapse}
.debugbar-rec-table th,.debugbar-rec-table td{padding:4px 8px;text-align:start;vertical-align:middle}
.debugbar-rec-bar{min-width:80px;height:10px;background:rgba(128,128,128,.25);border-radius:3px;overflow:hidden}
.debugbar-rec-bar span{display:block;height:100%;background:#4a78b5}
.debugbar-rec form{display:inline-block;margin:.2em .4em .2em 0}
</style><div class="debugbar-rec">';

// --- Start and stop ---
$active = $store->active($now);
if ($active !== null) {
    echo '<div class="debugbar-rec-box debugbar-rec-medium" role="status"><p><strong>'
        . $esc(sprintf(_AM_DEBUGBAR_REC_RUNNING, (int) ceil(($active['until'] - $now) / 60), $store->count($active['id']))) . '</strong></p><p>'
        . $esc(_AM_DEBUGBAR_REC_RUNNING_DSC) . '</p>'
        . $form('<input type="hidden" name="op" value="stop">', _AM_DEBUGBAR_REC_STOP)
        . '<a href="record.php?id=' . $esc($active['id']) . '">' . $esc(_AM_DEBUGBAR_REC_REFRESH) . '</a></div>';
} else {
    $options = '';
    foreach (RecordingStore::MINUTES as $minutes) {
        $options .= '<option value="' . $minutes . '"' . ($minutes === 15 ? ' selected' : '') . '>' . $esc(sprintf(_AM_DEBUGBAR_REC_MINUTES, $minutes)) . '</option>';
    }
    echo '<div class="debugbar-rec-box"><p>' . $esc(_AM_DEBUGBAR_REC_INTRO) . '</p><p>' . $esc(_AM_DEBUGBAR_REC_PRIVACY) . '</p>'
        . $form('<input type="hidden" name="op" value="start"><label>' . $esc(_AM_DEBUGBAR_REC_DURATION) . ' <select name="minutes">' . $options . '</select></label> ', _AM_DEBUGBAR_REC_BUTTON) . '</div>';
}

// --- One recording ---
$recordings = $store->all();
$id = Request::getString('id', '', 'GET');
$shown = null;
foreach ($recordings as $recording) {
    if ($recording['id'] === $id || ($id === '' && $shown === null)) {
        $shown = $recording;
    }
}
if ($shown !== null) {
    // The file is read again for each list. All rows of a large recording at once would need much memory.
    $pick = static function (string $area, bool $website = false) use ($store, $shown): \Generator {
        foreach ($store->rows($shown['id']) as $row) {
            if (RecordingReport::area($row) === $area && ! ($website && ($row['admin'] ?? false) === true)) {
                yield $row;
            }
        }
    };
    $counts = ['site' => 0, 'admin' => 0, 'other' => 0];
    foreach ($store->rows($shown['id']) as $row) {
        ++$counts[RecordingReport::area($row)];
    }
    $area = Request::getCmd('area', '', 'GET');
    if (! isset($counts[$area])) {
        $area = $counts['site'] === 0 && $counts['admin'] > 0 ? 'admin' : 'site';
    }
    $report = new RecordingReport($pick($area));

    echo '<h3>' . $esc(sprintf(_AM_DEBUGBAR_REC_TITLE, formatTimestamp($shown['started'], 'm'))) . '</h3><p>';
    foreach (['site' => _AM_DEBUGBAR_REC_SITE, 'admin' => _AM_DEBUGBAR_REC_ADMIN, 'other' => _AM_DEBUGBAR_REC_OTHER] as $key => $label) {
        $text = $esc(sprintf($label, $counts[$key]));
        echo $key === $area ? '<strong aria-current="true">' . $text . '</strong> ' : '<a href="record.php?id=' . $esc($shown['id']) . '&amp;area=' . $key . '">' . $text . '</a> ';
    }
    echo '</p>';
    if ($area === 'other') {
        echo '<p>' . $esc(_AM_DEBUGBAR_REC_OTHER_DSC) . '</p>';
    }

    if ($report->views === 0) {
        echo '<p>' . $esc($active !== null && $active['id'] === $shown['id'] ? _AM_DEBUGBAR_REC_WAITING : _AM_DEBUGBAR_REC_EMPTY) . '</p>';
    } else {
        echo '<p>' . $esc(sprintf($area === 'other' ? _AM_DEBUGBAR_REC_SUMMARY_OTHER : _AM_DEBUGBAR_REC_SUMMARY, $report->views, (int) round($report->avg), (int) round($report->median), (int) round($report->max), $report->queries)) . '</p>';
        if ($area !== 'other' && $report->median < 200) {
            echo '<div class="debugbar-rec-box debugbar-rec-good"><p>' . $esc(_AM_DEBUGBAR_REC_FAST) . '</p></div>';
        }
    }

    // Suggestions. The settings are those of now, the times those of the recording.
    echo '<h3>' . $esc(_AM_DEBUGBAR_REC_ADVICE) . '</h3>';
    $findings = RecordingAdvisor::advise(
        $report,
        RecordingAdvisor::environment(),
        $area === 'admin',
        $area === 'site' ? new RecordingReport($pick('other', true)) : null,
    );
    $important = false;
    foreach ($findings as $finding) {
        $important = $important || $finding['level'] !== 'info';
        $what = constant('_AM_DEBUGBAR_REC_' . $finding['key']);
        $fix = constant('_AM_DEBUGBAR_REC_' . $finding['key'] . '_FIX');
        echo '<div class="debugbar-rec-box debugbar-rec-' . $finding['level'] . '"><p><strong>' . $esc(constant('_AM_DEBUGBAR_REC_LEVEL_' . strtoupper($finding['level']))) . ':</strong> '
            . $esc(vsprintf((string) $what, $finding['args'])) . '</p><p>' . $esc((string) $fix) . '</p></div>';
    }
    if (! $important && $report->views > 0) {
        echo '<div class="debugbar-rec-box debugbar-rec-good"><p>' . $esc(_AM_DEBUGBAR_REC_ALL_GOOD) . '</p></div>';
    }

    if ($report->views > 0) {
        echo '<h3>' . $esc(_AM_DEBUGBAR_REC_PARTS) . '</h3>';
        $cells = [];
        foreach ($report->parts as $part => $time) {
            $cells[] = [$esc(constant('_AM_DEBUGBAR_REC_PART_' . strtoupper($part))), $ms($time), $percent($report->share($time)), $bar($report->share($time))];
        }
        echo $table([_AM_DEBUGBAR_REC_H_PART, _AM_DEBUGBAR_REC_H_TIME, _AM_DEBUGBAR_REC_H_SHARE, ''], $cells);

        echo '<h3>' . $esc(_AM_DEBUGBAR_REC_BLOCKS) . '</h3>';
        $cells = [];
        foreach (array_slice($report->blocks, 0, 25) as $block) {
            $cells[] = [$esc($block['name']), $esc($block['module']), $ms($block['ms']), $percent($report->share($block['ms'])), $bar($report->share($block['ms'])), (string) $block['shown'], $ms($block['each']), (string) $block['cached']];
        }
        echo $cells === [] ? '<p>' . $esc(_AM_DEBUGBAR_REC_NONE) . '</p>' : $table([_AM_DEBUGBAR_REC_H_BLOCK, _AM_DEBUGBAR_REC_H_MODULE, _AM_DEBUGBAR_REC_H_TIME, _AM_DEBUGBAR_REC_H_SHARE, '', _AM_DEBUGBAR_REC_H_SHOWN, _AM_DEBUGBAR_REC_H_EACH, _AM_DEBUGBAR_REC_H_CACHED], $cells);

        echo '<h3>' . $esc(_AM_DEBUGBAR_REC_MODULES) . '</h3><p>' . $esc(_AM_DEBUGBAR_REC_MODULES_DSC) . '</p>';
        $cells = [];
        foreach (array_slice($report->modules, 0, 25, true) as $module => $time) {
            $cells[] = [$esc($module), $ms($time), $percent($report->share($time)), $bar($report->share($time))];
        }
        echo $cells === [] ? '<p>' . $esc(_AM_DEBUGBAR_REC_NONE) . '</p>' : $table([_AM_DEBUGBAR_REC_H_MODULE, _AM_DEBUGBAR_REC_H_TIME, _AM_DEBUGBAR_REC_H_SHARE, ''], $cells);

        echo '<h3>' . $esc(_AM_DEBUGBAR_REC_PAGES) . '</h3>';
        $cells = [];
        foreach (array_slice($report->pages, 0, 25) as $page) {
            $cells[] = [$esc($page['url']), (string) $page['views'], $ms($page['avg']), $ms($page['max']), (string) $page['queries']];
        }
        echo $table([_AM_DEBUGBAR_REC_H_PAGE, _AM_DEBUGBAR_REC_H_VIEWS, _AM_DEBUGBAR_REC_H_AVG, _AM_DEBUGBAR_REC_H_MAX, _AM_DEBUGBAR_REC_H_QUERIES], $cells);
    }
}

// --- All recordings ---
if ($recordings !== []) {
    echo '<h3>' . $esc(_AM_DEBUGBAR_REC_LIST) . '</h3><p>' . $esc(sprintf(_AM_DEBUGBAR_REC_LIST_DSC, RecordingStore::KEEP)) . '</p>';
    $cells = [];
    foreach ($recordings as $recording) {
        $cells[] = [
            '<a href="record.php?id=' . $esc($recording['id']) . '">' . $esc(formatTimestamp($recording['started'], 'm')) . '</a>',
            $esc(sprintf(_AM_DEBUGBAR_REC_MINUTES, max(1, (int) round((min($recording['until'], $now) - $recording['started']) / 60)))),
            (string) $store->count($recording['id']),
            $form('<input type="hidden" name="op" value="delete"><input type="hidden" name="id" value="' . $esc($recording['id']) . '">', _AM_DEBUGBAR_REC_DELETE),
        ];
    }
    echo $table([_AM_DEBUGBAR_REC_H_STARTED, _AM_DEBUGBAR_REC_H_DURATION, _AM_DEBUGBAR_REC_H_REQUESTS, ''], $cells);
}
echo '</div>';

require_once __DIR__ . '/admin_footer.php';
