<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;

class FraudDetected
{
    use Dispatchable;

    public function __construct(
        public string $type,
        public ?string $licenseKey,
        public string $details,
        public string $autoAction,
    ) {}
}
