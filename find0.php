<?php
$content = file_get_contents('resources/views/officer/fundingOfficer/applicationDetail.blade.php');
$lines = explode("\n", $content);
foreach ($lines as $i => $line) {
    if (strpos($line, '0') !== false) {
        echo "Line " . ($i + 1) . ": " . trim($line) . "\n";
    }
}
