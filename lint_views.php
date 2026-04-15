<?php

$dir = new DirectoryIterator(__DIR__ . '/storage/framework/views');
foreach ($dir as $fileinfo) {
    if (!$fileinfo->isDot() && $fileinfo->getExtension() == 'php') {
        $file = $fileinfo->getPathname();

        // Lint the file using exec
        $output = [];
        $return_var = 0;
        exec("php -l \"$file\" 2>&1", $output, $return_var);

        if ($return_var !== 0) {
            echo "SYNTAX ERROR IN: " . $fileinfo->getFilename() . "\n";
            echo implode("\n", $output) . "\n\n";

            // Try to find the original view path
            $content = file_get_contents($file);
            preg_match('/<!-- (.*?) -->/', $content, $matches);
            if (!empty($matches)) {
                echo "Original View: " . $matches[1] . "\n\n";
            }
        }
    }
}
echo "Done linting.\n";
