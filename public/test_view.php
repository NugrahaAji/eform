<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    // Mock application data matching what CreditApplicationService::getApplicationDetail returns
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

    // Ensure $errors is defined for the view
    $errors = new \Illuminate\Support\ViewErrorBag();

    echo view('officer.fundingOfficer.applicationDetail', compact('application', 'breadcrumbs', 'errors'))->render();
} catch (\Throwable $e) {
    echo "RENDER ERROR: " . $e->getMessage() . "\n";
    echo "FILE: " . $e->getFile() . "\n";
    echo "LINE: " . $e->getLine() . "\n";
}
