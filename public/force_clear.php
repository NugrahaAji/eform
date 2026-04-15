<?php
function deleteFiles($dir) {
    if (!is_dir($dir)) return;
    $files = scandir($dir);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;
        if (pathinfo($file, PATHINFO_EXTENSION) === 'php') {
            unlink("$dir/$file");
        }
    }
}
deleteFiles(__DIR__.'/../storage/framework/views');
echo "Deleted.";
