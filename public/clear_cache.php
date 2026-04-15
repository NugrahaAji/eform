<?php
if (function_exists('opcache_reset')) {
    opcache_reset();
}
clearstatcache(true);
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

\Illuminate\Support\Facades\Artisan::call('view:clear');

echo "Cache cleared.";
