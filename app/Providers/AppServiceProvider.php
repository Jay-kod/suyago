<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Order;
use App\Models\ChatMessage;
use App\Models\Dispute;
use App\Observers\OrderObserver;
use App\Observers\ChatMessageObserver;
use App\Observers\DisputeObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Order::observe(OrderObserver::class);
        ChatMessage::observe(ChatMessageObserver::class);
        Dispute::observe(DisputeObserver::class);
    }
}
