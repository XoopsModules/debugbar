<?php
declare(strict_types=1);

/**
 * DebugBar Module - Admin Language Constants
 *
 * @copyright       (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license             GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 * @package             debugbar
 */

// Status panel labels
\define('_AM_DEBUGBAR_PHP_DEBUGBAR', 'PHP DebugBar library');
\define('_AM_DEBUGBAR_MONOLOG', 'Monolog library');
\define('_AM_DEBUGBAR_PHP_VERSION', 'PHP Version');
\define('_AM_DEBUGBAR_ASSETS', 'DebugBar Assets');
\define('_AM_DEBUGBAR_RAY', 'Ray Integration');

// Status values
\define('_AM_DEBUGBAR_INSTALLED', 'Installed');
\define('_AM_DEBUGBAR_NOT_FOUND', 'Not Found');
\define('_AM_DEBUGBAR_AVAILABLE', 'Available');
\define('_AM_DEBUGBAR_NOT_INSTALLED', 'Not installed');
\define('_AM_DEBUGBAR_COPIED', 'Copied');
\define('_AM_DEBUGBAR_NOT_COPIED', 'Not yet copied (run module update)');
\define('_AM_DEBUGBAR_ANALYTICS', 'Performance Analytics');
\define('_AM_DEBUGBAR_ANALYTICS_TITLE', 'DebugBar Performance Analytics');
\define('_AM_DEBUGBAR_NO_PROFILES', 'No stored profiles are available.');
\define('_AM_DEBUGBAR_PROFILE_COUNT', 'Stored profiles');
\define('_AM_DEBUGBAR_RECENT_VIOLATIONS', 'Recent budget violations');
\define('_AM_DEBUGBAR_WORST_URLS', 'Slowest request paths');
\define('_AM_DEBUGBAR_FLIGHT_RECORDS', 'Flight recorder files');

// Analytics (kept aligned with the XMF 2 DebugBar navigation vocabulary)
\define('_AM_DEBUGBAR_AN_NODATA', 'No data is available for this period.');
\define('_AM_DEBUGBAR_AN_DAYS', 'Last %d day(s)');
\define('_AM_DEBUGBAR_AN_ROWCOUNT', '%s profiles stored');
\define('_AM_DEBUGBAR_AN_BACK', 'Back to Analytics');
\define('_AM_DEBUGBAR_AN_RECORD', 'Flight record: %s');
\define('_AM_DEBUGBAR_AN_RECORD_MISSING', 'The requested flight record is unavailable.');
\define('_AM_DEBUGBAR_AN_OPCACHE', 'OPcache health (server-wide)');
\define('_AM_DEBUGBAR_AN_OPCACHE_UNAVAILABLE', 'OPcache status is unavailable.');
\define('_AM_DEBUGBAR_AN_HIT_RATE', 'Hit rate');
\define('_AM_DEBUGBAR_AN_MEMORY', 'Memory');
\define('_AM_DEBUGBAR_AN_CACHED_SCRIPTS', 'Cached scripts');
\define('_AM_DEBUGBAR_AN_RESTARTS', 'Restarts');
\define('_AM_DEBUGBAR_AN_WORST', 'Worst offenders (slowest URLs)');
\define('_AM_DEBUGBAR_AN_NPLUS1', 'N+1 leaderboard');
\define('_AM_DEBUGBAR_AN_MODULES', 'Per-module comparison');
\define('_AM_DEBUGBAR_AN_VIOLATIONS_FEED', 'Recent budget violations');
\define('_AM_DEBUGBAR_AN_VITALS', 'Field web-vitals (RUM beacon)');
\define('_AM_DEBUGBAR_AN_VITALS_UNAVAILABLE', 'Web-vitals collection is available after the XMF 2 migration; this compatibility module does not inject a browser beacon.');
\define('_AM_DEBUGBAR_AN_FLIGHT', 'Flight recorder (full request dumps)');
\define('_AM_DEBUGBAR_AN_URL', 'URL');
\define('_AM_DEBUGBAR_AN_MODULE', 'Module');
\define('_AM_DEBUGBAR_AN_HITS', 'Hits');
\define('_AM_DEBUGBAR_AN_AVG_MS', 'Avg ms');
\define('_AM_DEBUGBAR_AN_MAX_MS', 'Max ms');
\define('_AM_DEBUGBAR_AN_AVG_QUERIES', 'Avg queries');
\define('_AM_DEBUGBAR_AN_MAX_NPLUS1', 'Worst N+1');
\define('_AM_DEBUGBAR_AN_VIOLATIONS', 'Violations');
\define('_AM_DEBUGBAR_AN_SAMPLE_FP', 'Sample fingerprint');
\define('_AM_DEBUGBAR_AN_AVG_PAYLOAD', 'Avg payload KB');
\define('_AM_DEBUGBAR_AN_BLOCKS', 'Blocks cached / uncached');
\define('_AM_DEBUGBAR_AN_FRAGMENTS', 'Fragment hits');
\define('_AM_DEBUGBAR_AN_WHEN', 'When');
\define('_AM_DEBUGBAR_AN_TOTAL_MS', 'Total ms');
\define('_AM_DEBUGBAR_AN_QUERIES', 'Queries');
\define('_AM_DEBUGBAR_AN_FLAGS', 'Violated budgets');
\define('_AM_DEBUGBAR_AN_STATUS', 'Status');
\define('_AM_DEBUGBAR_AN_REQUEST', 'Request ID');
\define('_AM_DEBUGBAR_AN_SIZE', 'Size');
\define('_AM_DEBUGBAR_AN_VIEW', 'View');
\define('_AM_DEBUGBAR_AN_VIOLATION', 'Violation');
\define('_AM_DEBUGBAR_AN_OK', 'OK');
\define('_AM_DEBUGBAR_AN_CG_SECTION', 'Xdebug profiles');
\define('_AM_DEBUGBAR_AN_CG_EXTENSION', 'Xdebug extension');
\define('_AM_DEBUGBAR_AN_CG_MODES', 'Effective modes');
\define('_AM_DEBUGBAR_AN_CG_START', 'start_with_request');
\define('_AM_DEBUGBAR_AN_CG_DIR', 'Output directory');
\define('_AM_DEBUGBAR_AN_CG_ZLIB', 'zlib (for .gz output)');
\define('_AM_DEBUGBAR_AN_CG_FILE', 'File');
\define('_AM_DEBUGBAR_AN_CG_LOADED', 'Loaded');
\define('_AM_DEBUGBAR_AN_CG_NOT_LOADED', 'Not loaded');
\define('_AM_DEBUGBAR_AN_CG_ALTERNATIVES', 'Open these files in QCacheGrind/KCacheGrind or another cachegrind viewer for call-graph analysis.');
\define('_AM_DEBUGBAR_AN_CG_PURGE', 'Purge files older than 30 days');
\define('_AM_DEBUGBAR_AN_CG_PURGE_CONFIRM', 'Permanently delete Xdebug profile files older than 30 days?');
\define('_AM_DEBUGBAR_AN_CG_PURGED', '%d expired Xdebug profile file(s) deleted.');
\define('_AM_DEBUGBAR_AN_CG_BAD_TOKEN', 'The security token expired. No files were deleted.');

\define('_AM_DEBUGBAR_LOGS_TITLE', 'XOOPS logs');
\define('_AM_DEBUGBAR_LOGS_DESCRIPTION', 'Monolog files are stored outside the web root. The XOOPS core debug log (logs/debug.log inside the configured XOOPS data directory, switched on in its data/debug.php) is also shown when present, as plain text.');
\define('_AM_DEBUGBAR_LOGS_EMPTY', 'No readable XOOPS log files were found.');
\define('_AM_DEBUGBAR_LOGS_FILE', 'Log file');
\define('_AM_DEBUGBAR_LOGS_SOURCE', 'Source');
\define('_AM_DEBUGBAR_LOGS_MODIFIED', 'Last modified');
\define('_AM_DEBUGBAR_LOGS_SIZE', 'Size');
\define('_AM_DEBUGBAR_LOGS_VIEW', 'View tail');
\define('_AM_DEBUGBAR_LOGS_BACK', 'Back to Logs');
\define('_AM_DEBUGBAR_LOGS_MISSING', 'The requested log is unavailable.');
\define('_AM_DEBUGBAR_LOGS_TAIL_NOTE', 'Showing at most the last 256 KB.');
\define('_AM_DEBUGBAR_LOGS_ENTRY_COUNT', '%d log entries');
\define('_AM_DEBUGBAR_LOGS_NEWEST_FIRST', 'Newest first');
\define('_AM_DEBUGBAR_LOGS_CONTEXT', 'Show structured context');
\define('_AM_DEBUGBAR_LOGS_ACTIVITY', 'Activity Log');
\define('_AM_DEBUGBAR_LOGS_TIME', 'Time');
\define('_AM_DEBUGBAR_LOGS_LEVEL', 'Level');
\define('_AM_DEBUGBAR_LOGS_DESCRIPTION_COLUMN', 'Description');
\define('_AM_DEBUGBAR_LOGS_CHANNEL', 'Channel');
\define('_AM_DEBUGBAR_LOGS_LOCATION', 'Location');
\define('_AM_DEBUGBAR_LOGS_DETAILS', 'Details');
\define('_AM_DEBUGBAR_REGISTERED', 'Registered and active');
\define('_AM_DEBUGBAR_INSTALLED_INACTIVE', 'Installed, not active');
\define('_AM_DEBUGBAR_XOOPS_DEBUG', 'XOOPS Debug');
\define('_AM_DEBUGBAR_XOOPS_DEBUG_CONTROL', 'XOOPS Debug control');
\define('_AM_DEBUGBAR_XOOPS_DEBUG_DSC', 'The DebugBar toolbar requires global XOOPS Debug. Optional exception integrations can also use this state. Enable it while testing, then turn it off on a production site.');
\define('_AM_DEBUGBAR_XOOPS_DEBUG_TURN_ON', 'Turn XOOPS Debug ON');
\define('_AM_DEBUGBAR_XOOPS_DEBUG_TURN_OFF', 'Turn XOOPS Debug OFF');
\define('_AM_DEBUGBAR_XOOPS_DEBUG_ENABLED_MSG', 'XOOPS Debug is now enabled. The DebugBar toolbar can run on the next administrator request.');
\define('_AM_DEBUGBAR_XOOPS_DEBUG_DISABLED_MSG', 'XOOPS Debug is now disabled.');
\define('_AM_DEBUGBAR_XOOPS_DEBUG_FAILED', 'XOOPS Debug could not be updated.');
\define('_AM_DEBUGBAR_XOOPS_DEBUG_BAD_TOKEN', 'The security token expired. XOOPS Debug was not changed.');
\define('_AM_DEBUGBAR_XOOPS_DEBUG_BY_FILE', 'Enabled by debug.php');
\define('_AM_DEBUGBAR_XOOPS_DEBUG_BY_FILE_DSC', 'DebugBar is switched on by the "debugbar" block in xoops_data/data/debug.php, which does not use the database. The button below still changes the database Debug Mode, but it cannot turn DebugBar off while that file says otherwise - remove or disable the block there instead. DebugBar never edits that file.');
\define('_AM_DEBUGBAR_DIAG_DEBUG_FILE', 'debug.php');
\define('_AM_DEBUGBAR_ENABLED', 'Enabled');
\define('_AM_DEBUGBAR_DISABLED', 'Disabled');
\define('_AM_DEBUGBAR_WAITING_FOR_XOOPS_DEBUG', 'Enabled, waiting for XOOPS Debug');
\define('_AM_DEBUGBAR_TOOLBAR', 'DebugBar toolbar');
\define('_AM_DEBUGBAR_TOOLBAR_CONTROL', 'DebugBar toolbar control');
\define('_AM_DEBUGBAR_TOOLBAR_DSC', 'Controls the PHP DebugBar toolbar preference. The module and global XOOPS Debug must also be enabled.');
\define('_AM_DEBUGBAR_TOOLBAR_BLOCKED', 'The toolbar preference is enabled, but XOOPS Debug is OFF. Turn XOOPS Debug ON to display the toolbar.');
\define('_AM_DEBUGBAR_TOOLBAR_TURN_ON', 'Turn DebugBar toolbar ON');
\define('_AM_DEBUGBAR_TOOLBAR_TURN_OFF', 'Turn DebugBar toolbar OFF');
\define('_AM_DEBUGBAR_TOOLBAR_ENABLED_MSG', 'The DebugBar toolbar preference is now enabled.');
\define('_AM_DEBUGBAR_TOOLBAR_DISABLED_MSG', 'The DebugBar toolbar preference is now disabled.');
\define('_AM_DEBUGBAR_TOOLBAR_FAILED', 'The DebugBar toolbar preference could not be updated.');
\define('_AM_DEBUGBAR_TOOLBAR_BAD_TOKEN', 'The security token expired. The DebugBar toolbar was not changed.');
\define('_AM_DEBUGBAR_TRACY', 'Tracy toolbar');
\define('_AM_DEBUGBAR_WHOOPS', 'Whoops error screen');
\define('_AM_DEBUGBAR_TRACY_HINT_LIBRARY', 'The Tracy library is missing. Install xTracy 1.0.0-Beta2 or later and open it in the administration: its start page shows how to add the library.');
\define('_AM_DEBUGBAR_TRACY_HINT_DISABLED_IN_FILE', 'Tracy is switched off in xoops_data/data/debug.php. Set "enabled" to true in the "xtracy" block to start it.');
\define('_AM_DEBUGBAR_WHOOPS_HINT_LIBRARY', 'The Whoops library is missing. xWhoops 2.0.0-Beta3 and later bundle it in release packages. For a git checkout, run "composer install --no-dev" in modules/xwhoops.');
\define('_AM_DEBUGBAR_ERROR_TOOL_HINT_MODULE', 'The %s module is not active. Install or activate it under Modules.');
\define('_AM_DEBUGBAR_ERROR_TOOL_HINT_DEBUG_FILE', 'xoops_data/data/debug.php is missing or switched off. If it is missing, copy debug.dist.php to debug.php in the same folder. Set "enabled" to true in debug.php. Test sites only.');
\define('_AM_DEBUGBAR_ERROR_TOOL_HINT_DEBUG_ERROR', 'Check and repair xoops_data/data/debug.php. %s');
\define('_AM_DEBUGBAR_ERROR_TOOL_HINT_OWNER', 'The error screen belongs to "%1$s". To use %2$s instead, set "error_screen" to "%3$s" in xoops_data/data/debug.php.');
\define('_AM_DEBUGBAR_ERROR_TOOL_HINT_STARTUP', '%s did not start. Check the error-screen status in Diagnostics.');
\define('_AM_DEBUGBAR_TRACY_CONTROL', 'Tracy toolbar control');
\define('_AM_DEBUGBAR_TRACY_DSC', 'Controls the Tracy bootstrap toolbar for the next request. This writes a protected JSON override, not executable PHP.');
\define('_AM_DEBUGBAR_TRACY_TURN_ON', 'Turn Tracy toolbar ON');
\define('_AM_DEBUGBAR_TRACY_TURN_OFF', 'Turn Tracy toolbar OFF');
\define('_AM_DEBUGBAR_TRACY_ENABLED_MSG', 'The Tracy toolbar is now enabled.');
\define('_AM_DEBUGBAR_TRACY_DISABLED_MSG', 'The Tracy toolbar is now disabled.');
\define('_AM_DEBUGBAR_TRACY_FAILED', 'The Tracy toolbar setting could not be updated. Check that xoops_data/data is writable.');
\define('_AM_DEBUGBAR_TRACY_BAD_TOKEN', 'The security token expired. Tracy was not changed.');
\define('_AM_DEBUGBAR_TRACY_UNAVAILABLE', 'This installation does not expose an optional Tracy bootstrap control. DebugBar itself does not require Tracy.');

// Safe, read-only system diagnostics
\define('_AM_DEBUGBAR_DIAG_TITLE', 'System diagnostics');
\define('_AM_DEBUGBAR_DIAG_DESCRIPTION', 'A read-only snapshot of the XOOPS runtime, themes, diagnostic tools, and required storage.');
\define('_AM_DEBUGBAR_DIAG_PRIVACY', 'Admin only · no secrets or file contents');
\define('_AM_DEBUGBAR_DIAG_RUNTIME', 'Runtime');
\define('_AM_DEBUGBAR_DIAG_THEMES', 'Themes');
\define('_AM_DEBUGBAR_DIAG_TOOLS', 'Diagnostic tools');
\define('_AM_DEBUGBAR_DIAG_STORAGE', 'Writable storage');
\define('_AM_DEBUGBAR_DIAG_THEME_SYSTEM', 'Theme system files');
\define('_AM_DEBUGBAR_DIAG_CHECK', 'Check');
\define('_AM_DEBUGBAR_DIAG_VALUE', 'Value');
\define('_AM_DEBUGBAR_DIAG_STATUS', 'Status');
\define('_AM_DEBUGBAR_DIAG_DETAILS', 'Details');
\define('_AM_DEBUGBAR_DIAG_OK', 'OK');
\define('_AM_DEBUGBAR_DIAG_WARNING', 'Review');
\define('_AM_DEBUGBAR_DIAG_INFO', 'Info');
\define('_AM_DEBUGBAR_DIAG_XOOPS_VERSION', 'XOOPS version');
\define('_AM_DEBUGBAR_DIAG_ENVIRONMENT', 'Environment');
\define('_AM_DEBUGBAR_DIAG_TIMEZONE', 'Timezone');
\define('_AM_DEBUGBAR_DIAG_FRONT_THEME', 'Front-end theme');
\define('_AM_DEBUGBAR_DIAG_ADMIN_THEME', 'Admin theme');
\define('_AM_DEBUGBAR_DIAG_XDEBUG', 'Xdebug extension');
\define('_AM_DEBUGBAR_DIAG_OPCACHE', 'OPcache extension');
\define('_AM_DEBUGBAR_DIAG_WHOOPS', 'Whoops library');
\define('_AM_DEBUGBAR_DIAG_TRACY', 'Tracy library');
\define('_AM_DEBUGBAR_DIAG_ERROR_SCREEN', 'Error screen owner');
\define('_AM_DEBUGBAR_DIAG_EXPLAIN_SECRET', 'EXPLAIN signing key');
\define('_AM_DEBUGBAR_DIAG_LOG_DIR', 'XOOPS log directory');
\define('_AM_DEBUGBAR_DIAG_CACHE_DIR', 'XOOPS cache directory');
\define('_AM_DEBUGBAR_DIAG_DATA_DIR', 'XOOPS data directory');
\define('_AM_DEBUGBAR_DIAG_DEBUGBAR_DIR', 'DebugBar data directory');
\define('_AM_DEBUGBAR_DIAG_COMPILE_DIR', 'Template compile directory');
\define('_AM_DEBUGBAR_DIAG_THEME_ENGINE', 'Theme engine');
\define('_AM_DEBUGBAR_DIAG_THEME_BLOCKS', 'Theme block renderer');
\define('_AM_DEBUGBAR_DIAG_FRONT_ENTRY', 'Front theme entry file');
\define('_AM_DEBUGBAR_DIAG_ADMIN_ENTRY', 'Admin theme entry file');
\define('_AM_DEBUGBAR_DIAG_EXPLAIN_STASH', 'EXPLAIN stash');
\define('_AM_DEBUGBAR_DIAG_FORBIDDEN', 'You are not allowed to view system diagnostics.');

// Analytics access control / empty states
\define('_AM_DEBUGBAR_AN_FORBIDDEN', 'You are not allowed to view performance analytics.');
\define('_AM_DEBUGBAR_LOGS_FORBIDDEN', 'You are not allowed to view the logs.');
\define('_AM_DEBUGBAR_AN_NOTABLE', 'The performance analytics table does not exist yet. Update the module to create it.');
\define('_AM_DEBUGBAR_AN_DELETE', 'Delete');

// OPcache panel
\define('_AM_DEBUGBAR_AN_OPCACHE_HITRATE', 'Hit rate');
\define('_AM_DEBUGBAR_AN_OPCACHE_MEM', 'Memory');
\define('_AM_DEBUGBAR_AN_OPCACHE_SCRIPTS', 'Cached scripts');
\define('_AM_DEBUGBAR_AN_OPCACHE_RESTARTS', 'Restarts');
\define('_AM_DEBUGBAR_AN_OPCACHE_OFF', 'OPcache is not available on this server.');

// Field web-vitals (RUM)
\define('_AM_DEBUGBAR_AN_SAMPLES', 'Samples');
\define('_AM_DEBUGBAR_AN_LCP', 'LCP (ms)');
\define('_AM_DEBUGBAR_AN_INP', 'INP (ms)');
\define('_AM_DEBUGBAR_AN_CLS', 'CLS');
\define('_AM_DEBUGBAR_AN_SERVER_MS', 'Server ms');

// Cachegrind / Xdebug profile viewer
\define('_AM_DEBUGBAR_AN_CG_DELETED', 'The Xdebug profile file was deleted.');
\define('_AM_DEBUGBAR_AN_CG_MISSING', 'The requested Xdebug profile is unavailable.');
\define('_AM_DEBUGBAR_AN_CG_CREATOR', 'Creator');
\define('_AM_DEBUGBAR_AN_CG_COMMAND', 'Command');
\define('_AM_DEBUGBAR_AN_CG_TOTAL', 'Total');
\define('_AM_DEBUGBAR_AN_CG_PARTIAL', 'partial, recording truncated');
\define('_AM_DEBUGBAR_AN_CG_TOP_FUNCTIONS', 'Top functions');
\define('_AM_DEBUGBAR_AN_CG_FUNCTION', 'Function');
\define('_AM_DEBUGBAR_AN_CG_CALLS', 'Calls');
\define('_AM_DEBUGBAR_AN_CG_SELF', 'Self');
\define('_AM_DEBUGBAR_AN_CG_SELF_PCT', 'Self %');
\define('_AM_DEBUGBAR_AN_CG_INCL', 'Inclusive');
\define('_AM_DEBUGBAR_AN_CG_RECURSION_NOTE', 'This profile contains recursive calls; self/inclusive totals for recursive functions may be approximate.');
\define('_AM_DEBUGBAR_AN_CG_SIZE', 'Size (KB)');
\define('_AM_DEBUGBAR_AN_CG_VIEW', 'View');
\define('_AM_DEBUGBAR_AN_CG_DIR_UNCONFIGURED', 'Not configured');
\define('_AM_DEBUGBAR_AN_CG_DIR_MISSING', 'Directory missing');
\define('_AM_DEBUGBAR_AN_CG_DIR_UNREADABLE', 'Directory unreadable');
\define('_AM_DEBUGBAR_AN_CG_DIR_OK', 'OK');
\define('_AM_DEBUGBAR_AN_CG_SHARED_DIR', 'The configured output directory is shared with other applications. Consider using a dedicated directory to avoid mixing profile files.');
\define('_AM_DEBUGBAR_AN_CG_INI_HINT', 'Xdebug profiling could not be triggered automatically. Add the following to your php.ini to enable it:');

// Ray integration
\define('_AM_DEBUGBAR_INSTALLED_ACTIVE', 'Installed, active');
\define('_AM_DEBUGBAR_RAY_CONTROL', 'Ray control');
\define('_AM_DEBUGBAR_RAY_DSC', 'Controls the Ray preference for this module. The Ray desktop application must also be running to receive data.');
\define('_AM_DEBUGBAR_RAY_TURN_ON', 'Turn Ray ON');
\define('_AM_DEBUGBAR_RAY_TURN_OFF', 'Turn Ray OFF');
\define('_AM_DEBUGBAR_RAY_ENABLED_MSG', 'Ray is now enabled.');
\define('_AM_DEBUGBAR_RAY_DISABLED_MSG', 'Ray is now disabled.');
\define('_AM_DEBUGBAR_RAY_FAILED', 'The Ray preference could not be updated.');
\define('_AM_DEBUGBAR_RAY_BAD_TOKEN', 'The security token expired. Ray was not changed.');

// Diagnostics: database strictness
\define('_AM_DEBUGBAR_DIAG_SQL_MODE', 'MySQL sql_mode');

// Diagnostics: PHP error/exception handler ownership
\define('_AM_DEBUGBAR_DIAG_ERROR_HANDLER', 'PHP error handler');

// Record page views and say what is slow
\define('_AM_DEBUGBAR_REC_FORBIDDEN', 'Only webmasters can use recordings.');
\define('_AM_DEBUGBAR_REC_BAD_TOKEN', 'The security token expired. Nothing was changed.');
\define('_AM_DEBUGBAR_REC_FAILED', 'This did not work. Can XOOPS write to the folder debugbar in xoops_data?');
\define('_AM_DEBUGBAR_REC_STARTED', 'Recording has started.');
\define('_AM_DEBUGBAR_REC_STOPPED', 'Recording has stopped.');
\define('_AM_DEBUGBAR_REC_DELETED', 'The recording was deleted.');
\define('_AM_DEBUGBAR_REC_INTRO', 'Is your site slow? Start a recording and use the site as usual. DebugBar measures every page view, also those of visitors, and stops by itself. Then it shows which blocks and modules take the time and what you can do.');
\define('_AM_DEBUGBAR_REC_PRIVACY', 'Visitors see nothing of it. Only times, names of blocks and modules, and the paths of pages are stored. Debug mode is not needed.');
\define('_AM_DEBUGBAR_REC_DURATION', 'Record for');
\define('_AM_DEBUGBAR_REC_MINUTES', '%d min');
\define('_AM_DEBUGBAR_REC_BUTTON', 'Start recording');
\define('_AM_DEBUGBAR_REC_STOP', 'Stop now');
\define('_AM_DEBUGBAR_REC_REFRESH', 'Show the latest results');
\define('_AM_DEBUGBAR_REC_RUNNING', 'Recording: %1$d min left, %2$d requests so far.');
\define('_AM_DEBUGBAR_REC_RUNNING_DSC', 'Open the pages that are slow, each one a few times. The recording stops by itself.');
\define('_AM_DEBUGBAR_REC_TITLE', 'Recording of %s');
\define('_AM_DEBUGBAR_REC_SITE', 'Website (%d)');
\define('_AM_DEBUGBAR_REC_ADMIN', 'Administration (%d)');
\define('_AM_DEBUGBAR_REC_OTHER', 'Other requests (%d)');
\define('_AM_DEBUGBAR_REC_OTHER_DSC', 'These are not pages: images through image.php, style sheets and scripts that XOOPS delivers, redirects. They start XOOPS, too, so they are slow when its start is slow. Files that the web server delivers by itself are not counted.');
\define('_AM_DEBUGBAR_REC_WAITING', 'No page views yet. Open some pages of your site, then come back.');
\define('_AM_DEBUGBAR_REC_EMPTY', 'This recording has no page views here.');
\define('_AM_DEBUGBAR_REC_SUMMARY', '%1$d page views. Average %2$d ms, typical (median) %3$d ms, slowest %4$d ms, %5$d database queries per page.');
\define('_AM_DEBUGBAR_REC_SUMMARY_OTHER', '%1$d requests. Average %2$d ms, typical (median) %3$d ms, slowest %4$d ms, %5$d database queries per request.');
\define('_AM_DEBUGBAR_REC_FAST', 'These pages are fast: a typical one takes less than 200 ms. Suggestions below are for fine-tuning.');
\define('_AM_DEBUGBAR_REC_ADVICE', 'What you can do');
\define('_AM_DEBUGBAR_REC_LEVEL_HIGH', 'Important');
\define('_AM_DEBUGBAR_REC_LEVEL_MEDIUM', 'Worth a look');
\define('_AM_DEBUGBAR_REC_LEVEL_INFO', 'Note');
\define('_AM_DEBUGBAR_REC_ALL_GOOD', 'Nothing stands out. No single block, module or setting takes a large part of the time.');
\define('_AM_DEBUGBAR_REC_LIST', 'Recordings');
\define('_AM_DEBUGBAR_REC_LIST_DSC', 'The newest %d are kept.');
\define('_AM_DEBUGBAR_REC_DELETE', 'Delete');
\define('_AM_DEBUGBAR_REC_NONE', 'Nothing was measured here.');
// Suggestions: what was found, and what to do
\define('_AM_DEBUGBAR_REC_OPCACHE_OFF', 'OPcache is off. PHP translates all files of XOOPS again on every page view.');
\define('_AM_DEBUGBAR_REC_OPCACHE_OFF_FIX', 'Set opcache.enable=1 in php.ini and restart the web server. At a hosting company, switch it on in the PHP settings or ask the support.');
\define('_AM_DEBUGBAR_REC_OPCACHE_FULL', 'OPcache is full, so PHP translates some files again and again.');
\define('_AM_DEBUGBAR_REC_OPCACHE_FULL_FIX', 'Raise opcache.max_accelerated_files and opcache.memory_consumption in php.ini, then restart the web server.');
\define('_AM_DEBUGBAR_REC_XDEBUG', 'Xdebug is loaded (mode: %s). It slows down every page, also while you do not debug.');
\define('_AM_DEBUGBAR_REC_XDEBUG_FIX', 'Set xdebug.mode=off in php.ini when you do not need it, and restart the web server.');
\define('_AM_DEBUGBAR_REC_DEBUG_MODE', 'The debug mode of XOOPS is on. Pages of administrators take longer than those of visitors.');
\define('_AM_DEBUGBAR_REC_DEBUG_MODE_FIX', 'Switch it off on the start page of DebugBar when you are done. Recordings work without it.');
\define('_AM_DEBUGBAR_REC_FEW_VIEWS', 'Only %1$d page views were recorded. At least %2$d are needed for a reliable result.');
\define('_AM_DEBUGBAR_REC_FEW_VIEWS_FIX', 'Record again and open several pages, each one a few times.');
\define('_AM_DEBUGBAR_REC_MAIN_MENU', 'The main menu takes %1$d ms per page (%2$d %%). It asks every module in the menu for its details, and %3$d modules are active.');
\define('_AM_DEBUGBAR_REC_MAIN_MENU_FIX', 'Deactivate modules that you do not use, and take those out of the menu that visitors do not need (System, Modules).');
\define('_AM_DEBUGBAR_REC_BLOCK', 'The block "%1$s" takes %2$d ms per page (%3$d %%).');
\define('_AM_DEBUGBAR_REC_BLOCK_FIX', 'Give it a cache time in System, Blocks, for example 1 hour. Do not do this when the block shows something else on each page. Or show it only where it is needed.');
\define('_AM_DEBUGBAR_REC_BLOCK_PERSONAL', 'The block "%1$s" takes %2$d ms per page (%3$d %%). It shows something else for each visitor or page, so it must not get a cache time.');
\define('_AM_DEBUGBAR_REC_BLOCK_PERSONAL_FIX', 'Show it only on the pages where it is needed.');
\define('_AM_DEBUGBAR_REC_START', 'XOOPS needs %1$d ms per page (%2$d %%) before it starts the page. Part of it is the search for files in the folders of all %3$d active modules.');
\define('_AM_DEBUGBAR_REC_START_FIX', 'Deactivate modules that you do not use. On Windows, an exception for the web folder in the virus scanner can help, too.');
\define('_AM_DEBUGBAR_REC_ADMIN_MENU', 'Every page of the administration takes at least %1$d ms (%2$d %%) for itself, whichever module it belongs to. So the reason is not one module, but something that all these pages share, such as the menu of the admin theme, which lists the modules (%3$d are active).');
\define('_AM_DEBUGBAR_REC_ADMIN_MENU_FIX', 'Choose another admin theme in the Preferences, record again and compare. Deactivate modules that you do not use.');
\define('_AM_DEBUGBAR_REC_OTHERS', 'Besides the pages, browsers asked XOOPS %1$d times for something else, mostly for %3$s. Each time takes %2$d ms on average.');
\define('_AM_DEBUGBAR_REC_OTHERS_FIX', 'Open "Other requests" above. Images are much faster when a page links to the file itself and not to image.php.');
\define('_AM_DEBUGBAR_REC_MODULE', 'The module "%1$s" works in the background on every page and takes %2$d ms (%3$d %%).');
\define('_AM_DEBUGBAR_REC_MODULE_FIX', 'Look for a setting in its Preferences that you do not need. To be sure, deactivate the module, record again and compare.');
\define('_AM_DEBUGBAR_REC_PROTECTOR', 'Protector checks every page view and takes %1$d ms (%2$d %%). This protects your site.');
\define('_AM_DEBUGBAR_REC_PROTECTOR_FIX', 'Leave it active. This time is well spent.');
\define('_AM_DEBUGBAR_REC_DATABASE', 'The database takes %1$d ms per page (%2$d %%).');
\define('_AM_DEBUGBAR_REC_DATABASE_FIX', 'Switch on the toolbar of DebugBar and open the slowest page below: the tab Queries shows the slow queries.');
\define('_AM_DEBUGBAR_REC_QUERIES', 'A page asks the database %d times on average. That is a lot.');
\define('_AM_DEBUGBAR_REC_QUERIES_FIX', 'Switch on the toolbar of DebugBar. The page Analytics shows pages that repeat the same query.');
\define('_AM_DEBUGBAR_REC_RENDER', 'The theme and the templates take %1$d ms per page (%2$d %%).');
\define('_AM_DEBUGBAR_REC_RENDER_FIX', 'Record once with another theme and compare. In the Preferences, "Check templates for modifications" can be off on a live site.');
\define('_AM_DEBUGBAR_REC_PAGE', 'The page %1$s takes %2$d ms, a typical page %3$d ms.');
\define('_AM_DEBUGBAR_REC_PAGE_FIX', 'Switch on the toolbar of DebugBar and open this page: it shows its queries, blocks and templates.');
// Tables
\define('_AM_DEBUGBAR_REC_PARTS', 'Where the time goes');
\define('_AM_DEBUGBAR_REC_PART_START', 'Before XOOPS starts the page');
\define('_AM_DEBUGBAR_REC_PART_BOOT', 'Start of XOOPS (session, user, settings)');
\define('_AM_DEBUGBAR_REC_PART_PAGE', 'The page itself (the module)');
\define('_AM_DEBUGBAR_REC_PART_BLOCKS', 'Blocks');
\define('_AM_DEBUGBAR_REC_PART_THEME', 'Preparing the theme');
\define('_AM_DEBUGBAR_REC_PART_RENDER', 'Templates and output');
\define('_AM_DEBUGBAR_REC_BLOCKS', 'Blocks');
\define('_AM_DEBUGBAR_REC_MODULES', 'Modules that work in the background');
\define('_AM_DEBUGBAR_REC_MODULES_DSC', 'Modules can run something on every page, also where you do not see them. These times are contained in the parts above.');
\define('_AM_DEBUGBAR_REC_PAGES', 'Slowest pages');
\define('_AM_DEBUGBAR_REC_H_PART', 'Part');
\define('_AM_DEBUGBAR_REC_H_TIME', 'Time per page');
\define('_AM_DEBUGBAR_REC_H_SHARE', 'Share');
\define('_AM_DEBUGBAR_REC_H_BLOCK', 'Block');
\define('_AM_DEBUGBAR_REC_H_MODULE', 'Module');
\define('_AM_DEBUGBAR_REC_H_SHOWN', 'Shown');
\define('_AM_DEBUGBAR_REC_H_EACH', 'Time when shown');
\define('_AM_DEBUGBAR_REC_H_CACHED', 'From the cache');
\define('_AM_DEBUGBAR_REC_H_PAGE', 'Page');
\define('_AM_DEBUGBAR_REC_H_VIEWS', 'Page views');
\define('_AM_DEBUGBAR_REC_H_REQUESTS', 'Requests');
\define('_AM_DEBUGBAR_REC_H_AVG', 'Average');
\define('_AM_DEBUGBAR_REC_H_MAX', 'Slowest');
\define('_AM_DEBUGBAR_REC_H_QUERIES', 'Queries');
\define('_AM_DEBUGBAR_REC_H_STARTED', 'Started');
\define('_AM_DEBUGBAR_REC_H_DURATION', 'Duration');
