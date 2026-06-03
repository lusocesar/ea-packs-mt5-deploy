<?php

namespace App\Providers;

use App\Events\FraudDetected;
use App\Events\OrderPaid;
use App\Listeners\SendFraudAlert;
use App\Listeners\SendPurchaseConfirmation;
use App\Listeners\SendWelcomeEmail;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use SocialiteProviders\Apple\AppleExtendSocialite;
use SocialiteProviders\Auth0\Auth0ExtendSocialite;
use SocialiteProviders\Manager\SocialiteWasCalled;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        Registered::class => [
            SendWelcomeEmail::class,
        ],
        OrderPaid::class => [
            SendPurchaseConfirmation::class,
        ],
        FraudDetected::class => [
            SendFraudAlert::class,
        ],
        SocialiteWasCalled::class => [
            AppleExtendSocialite::class . '@handle',
            Auth0ExtendSocialite::class . '@handle',
        ],
    ];

    public function boot(): void
    {
        //
    }
}
