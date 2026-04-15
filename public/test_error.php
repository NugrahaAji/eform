<?php
$out = [];
try {
    $str = "hello";
    $a = $str['status'];
} catch (\Throwable $e) {
    $out[] = "String offset type: " . get_class($e) . " - " . $e->getMessage();
}

try {
    $arr = ['name' => 'John'];
    $a = $arr[0];
} catch (\Throwable $e) {
    $out[] = "Array missing 0: " . get_class($e) . " - " . $e->getMessage();
}

try {
    function getData($array, $key, $default = '-') { return $array[$key] ?? $default; }
    $arr = "hello";
    getData($arr, 'status');
} catch (\Throwable $e) {
    $out[] = "getData with string: " . get_class($e) . " - " . $e->getMessage();
}

try {
    $arr = json_decode('""', true);
    $a = $arr[0];
} catch (\Throwable $e) {
    $out[] = "json_decode empty string: " . get_class($e) . " - " . $e->getMessage();
}

echo implode("\n", $out);
