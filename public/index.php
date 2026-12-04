<?php

declare(strict_types=1);

/**
 * Laravel - A PHP Framework For Web Artisans.
 *
 * @author   Taylor Otwell <taylor@laravel.com>
 */

define('LARAVEL_START', microtime(true));

// --- FIX: Override temp directory for shared hosting environments ---
// LiteSpeed/cPanel sometimes uses /tmp owned by root, causing tempnam() failures.
// Force all PHP processes to use a user-writable temp directory.
$customTmp = __DIR__.'/../storage/tmp';
if (!is_dir($customTmp)) {
    @mkdir($customTmp, 0777, true);
}
putenv("TMPDIR={$customTmp}");
putenv("TEMP={$customTmp}");
putenv("TMP={$customTmp}");
$_ENV['TMPDIR'] = $customTmp;
$_ENV['TEMP'] = $customTmp;
$_ENV['TMP'] = $customTmp;
ini_set('upload_tmp_dir', $customTmp);
ini_set('session.save_path', $customTmp);

// Override upload limits for shared hosting (cPanel default is too low)
ini_set('upload_max_filesize', '64M');
ini_set('post_max_size', '64M');
ini_set('max_execution_time', '300');
ini_set('memory_limit', '256M');
putenv('UPLOAD_MAX_FILESIZE=64M');
putenv('POST_MAX_SIZE=64M');
umask(0); // Allow world-writable files on upload
// -----------------------------------------------------------------

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
*/

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';

/*
|--------------------------------------------------------------------------
| Run The Application
|--------------------------------------------------------------------------
*/

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$response->send();

$kernel->terminate($request, $response);
