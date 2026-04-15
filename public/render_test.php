<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $application = [
        'id' => '69c815ea7625d5eb1400b102',
        'status' => 'SUBMITTED',
        'name' => 'John Doe',
        'amount' => 10000000,
        'monthly_income' => 5000000,
        'additional_income' => 0,
        'term' => 12,
        'ktp_url' => 'test.jpg',
        'kk_url' => 'test.jpg',
        'slip_url' => 'test.jpg',
    ];

    $breadcrumbs = [
        ['label' => 'Dashboard', 'url' => '#'],
    ];

    $errors = new \Illuminate\Support\ViewErrorBag();

    echo view('officer.fundingOfficer.applicationDetail', compact('application', 'breadcrumbs', 'errors'))->render();
} catch (\Throwable $e) {
    echo "RENDER ERROR: " . $e->getMessage() . "<br>";
    echo "FILE: " . $e->getFile() . "<br>";
    echo "LINE: " . $e->getLine() . "<br>";
    echo "TRACE:<br><pre>" . $e->getTraceAsString() . "</pre>";
}
