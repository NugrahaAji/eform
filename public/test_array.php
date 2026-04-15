<?php
$text = file_get_contents('../resources/views/officer/fundingOfficer/applicationDetail.blade.php');
preg_match_all('/\$[\w_]+\[([^\]]+)\]/', $text, $matches, PREG_OFFSET_CAPTURE);
$out = ["Array accesses in blade without plain string keys:"];
foreach ($matches[1] as $idx => $m) {
    $key = trim($m[0]);
    if (!(strlen($key) >= 2 && ($key[0] === "'" && substr($key, -1) === "'") || ($key[0] === '"' && substr($key, -1) === '"'))) {
        $line = substr_count($text, "\n", 0, $m[1]) + 1;
        $out[] = "Line $line: " . $matches[0][$idx][0];
    }
}

$text2 = file_get_contents('../app/Services/CreditApplicationService.php');
preg_match_all('/\$[\w_]+\[([^\]]+)\]/', $text2, $matches2, PREG_OFFSET_CAPTURE);
$out[] = "\nService accesses:";
foreach ($matches2[1] as $idx => $m) {
    $key = trim($m[0]);
    if (!(strlen($key) >= 2 && ($key[0] === "'" && substr($key, -1) === "'") || ($key[0] === '"' && substr($key, -1) === '"'))) {
        $line = substr_count($text2, "\n", 0, $m[1]) + 1;
        $out[] = "Line $line: " . $matches2[0][$idx][0];
    }
}
echo implode("\n", $out);
