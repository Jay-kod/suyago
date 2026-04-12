<?php

namespace App\Observers;

use App\Models\Dispute;

class DisputeObserver
{
    /**
     * Handle the Dispute "created" event.
     */
    public function created(Dispute $dispute): void
    {
        //
    }

    /**
     * Handle the Dispute "updated" event.
     */
    public function updated(Dispute $dispute): void
    {
        //
    }

    /**
     * Handle the Dispute "deleted" event.
     */
    public function deleted(Dispute $dispute): void
    {
        //
    }

    /**
     * Handle the Dispute "restored" event.
     */
    public function restored(Dispute $dispute): void
    {
        //
    }

    /**
     * Handle the Dispute "force deleted" event.
     */
    public function forceDeleted(Dispute $dispute): void
    {
        //
    }
}
