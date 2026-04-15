<?php

$file = 'resources/views/officer/fundingOfficer/applicationDetail.blade.php';
$content = file_get_contents($file);

$tags = ['if', 'elseif', 'else', 'endif', 'foreach', 'endforeach', 'empty', 'endempty', 'forelse', 'endforelse', 'push', 'endpush', 'isset', 'endisset', 'auth', 'endauth', 'guest', 'endguest', 'can', 'endcan', 'hasSection', 'hasRole', 'error', 'enderror', 'section', 'endsection'];

$stack = [];

$lines = explode("\n", $content);
foreach ($lines as $lineNum => $line) {
    preg_match_all('/@([a-zA-Z]+)/', $line, $matches);
    foreach ($matches[1] as $tag) {
        if (in_array($tag, $tags)) {
            echo "Line " . ($lineNum + 1) . ": @" . $tag . "\n";
        }
    }
}
