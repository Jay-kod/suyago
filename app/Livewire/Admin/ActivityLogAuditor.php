<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Activitylog\Models\Activity;

class ActivityLogAuditor extends Component
{
    use WithPagination;

    public $search = '';
    public $eventFilter = '';
    public $logNameFilter = '';

    public function mount()
    {
        if (!auth()->user()->hasRole('super-admin')) {
            abort(403, 'Unauthorized action.');
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingEventFilter()
    {
        $this->resetPage();
    }

    public function updatingLogNameFilter()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Activity::with(['causer', 'subject'])->latest();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('description', 'like', '%' . $this->search . '%')
                  ->orWhereHas('causer', function ($qc) {
                      $qc->where('name', 'like', '%' . $this->search . '%')
                         ->orWhere('email', 'like', '%' . $this->search . '%');
                  })
                  ->orWhere('properties', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->eventFilter) {
            $query->where('event', $this->eventFilter);
        }

        if ($this->logNameFilter) {
            $query->where('log_name', $this->logNameFilter);
        }

        $logs = $query->paginate(20);

        // Get unique log names and events for filters
        $logNames = Activity::select('log_name')->distinct()->pluck('log_name');
        $events = Activity::select('event')->distinct()->whereNotNull('event')->pluck('event');

        return view('livewire.admin.activity-log-auditor', [
            'logs' => $logs,
            'logNames' => $logNames,
            'events' => $events,
        ])->layout('layouts.admin');
    }
}
