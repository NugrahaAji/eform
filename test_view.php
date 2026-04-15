<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $id = '69c815ea7625d5eb1400b102';
    $service = app(\App\Services\CreditApplicationService::class);
    $application = $service->getApplicationDetail($id);
    if (!$application) {
        // Mock application data if ID not found
        $application = [
            'id' => 'dummy',
            'status' => 'SUBMITTED',
            'office_code' => 'BL001'
        ];
    }

    $breadcrumbs = [
        ['label' => 'Dashboard',       'url' => '#'],
        ['label' => 'Pengajuan Kredit','url' => '#'],
        ['label' => 'Detail',          'url' => '#'],
    ];

    $html = view('officer.fundingOfficer.applicationDetail', compact('application', 'breadcrumbs'))->render();
    echo "RENDER SUCCESS\n";
} catch (\Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "FILE: " . $e->getFile() . "\n";
    echo "LINE: " . $e->getLine() . "\n";
    echo "TRACE:\n" . $e->getTraceAsString() . "\n";
}
