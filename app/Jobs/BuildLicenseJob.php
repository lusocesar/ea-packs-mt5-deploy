<?php

namespace App\Jobs;

use App\Console\Commands\BuildLicense;
use App\Models\License;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Artisan;

class BuildLicenseJob implements ShouldQueue
{
    use Queueable, InteractsWithQueue, SerializesModels;

    public int $licenseId;

    public function __construct(int $licenseId)
    {
        $this->licenseId = $licenseId;
    }

    public function handle(): void
    {
        $license = License::find($this->licenseId);

        if (! $license) {
            return;
        }

        // Reset is_built to false while building
        $license->update(['is_built' => false]);

        // Call the artisan command
        $exitCode = Artisan::call('ea:build-license', [
            'license' => $this->licenseId,
        ]);

        if ($exitCode !== 0) {
            \Log::error("BuildLicenseJob failed for license #{$this->licenseId}", [
                'output' => Artisan::output(),
            ]);
            return;
        }

        \Log::info("BuildLicenseJob completed for license #{$this->licenseId}");
    }
}
