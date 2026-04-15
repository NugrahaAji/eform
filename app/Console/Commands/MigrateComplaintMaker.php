<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Complaint;
use Illuminate\Support\Facades\Log;

class MigrateComplaintMaker extends Command
{
    /**
     * One-time migration: convert complaint.maker from array-of-objects
     * [ { name, email, phone, rekening } ]
     * to a plain object
     * { name, email, phone, rekening }
     *
     * Run once after deploying the new Service-Repository code.
     *
     * Usage: php artisan complaints:migrate-maker [--dry-run]
     */
    protected $signature   = 'complaints:migrate-maker {--dry-run : Preview changes without writing to DB}';
    protected $description = 'Migrate complaint.maker field from array to object format';

    public function handle()
    {
        $dryRun   = $this->option('dry-run');
        $migrated = 0;
        $skipped  = 0;
        $failed   = 0;

        $this->info($dryRun ? '[DRY RUN] Previewing changes...' : 'Starting migration...');

        // Include soft-deleted documents so nothing is left behind
        Complaint::withTrashed()->chunk(100, function ($complaints) use (&$migrated, &$skipped, &$failed, $dryRun) {
            foreach ($complaints as $complaint) {
                $maker = $complaint->getRawOriginal('maker') ?? $complaint->maker;

                // Already an associative object / array with 'name' key directly
                if (is_array($maker) && isset($maker['name'])) {
                    $skipped++;
                    continue;
                }

                // Needs migration: it's a numeric-indexed array
                if (is_array($maker) && isset($maker[0]) && is_array($maker[0])) {
                    $newMaker = [
                        'name'     => $maker[0]['name']     ?? null,
                        'email'    => $maker[0]['email']    ?? null,
                        'phone'    => $maker[0]['phone']    ?? null,
                        'rekening' => $maker[0]['rekening'] ?? null,
                    ];

                    $this->line("  ID: {$complaint->_id} — migrating maker: {$newMaker['name']}");

                    if (!$dryRun) {
                        try {
                            $complaint->maker = $newMaker;
                            $complaint->save();
                            $migrated++;
                        } catch (\Exception $e) {
                            $this->error("  FAILED on {$complaint->_id}: " . $e->getMessage());
                            Log::error('complaints:migrate-maker failed', ['id' => (string) $complaint->_id, 'error' => $e->getMessage()]);
                            $failed++;
                        }
                    } else {
                        $migrated++;
                    }

                    continue;
                }

                $this->warn("  ID: {$complaint->_id} — unrecognised maker format, skipping.");
                $skipped++;
            }
        });

        $this->newLine();
        $this->table(
            ['Status', 'Count'],
            [
                ['Migrated' . ($dryRun ? ' (preview)' : ''), $migrated],
                ['Already correct (skipped)', $skipped],
                ['Failed', $failed],
            ]
        );

        if ($failed > 0) {
            $this->error('Some documents failed. Check laravel.log for details.');
            return 1;
        }

        $this->info($dryRun ? 'Dry run complete. Run without --dry-run to apply changes.' : 'Migration complete.');
        return 0;
    }
}
