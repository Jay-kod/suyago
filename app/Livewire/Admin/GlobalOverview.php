<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Order;
use App\Models\User;
use App\Models\Dispute;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GlobalOverview extends Component
{
    public $kpis = [];
    public $recentAlerts = [];
    public $timeRange = 'today'; // today, week, month

    public function mount()
    {
        $this->loadData();
    }

    public function setTimeRange($range)
    {
        $this->timeRange = $range;
        $this->loadData();
    }

    public function loadData()
    {
        // Calculate date range
        $startDate = match ($this->timeRange) {
            'week' => Carbon::now()->subDays(7),
            'month' => Carbon::now()->subDays(30),
            default => Carbon::today()
        };

        // Orders KPI
        $totalOrders = Order::where('created_at', '>=', $startDate)->count();
        $completedOrders = Order::where('created_at', '>=', $startDate)->where('status', 'delivered')->count();
        
        // Revenue KPI (Mock 10% commission of total delivered orders value)
        $revenue = Order::where('created_at', '>=', $startDate)
                        ->where('status', 'delivered')
                        ->sum('total_amount') * 0.10;

        // Pending KYC
        $pendingVendors = User::role('vendor')->where('is_active', false)->count();
        $pendingRiders = User::role('rider')->where('is_active', false)->count();

        // Active Disputes
        $activeDisputes = Dispute::whereIn('status', ['open', 'investigating'])->count();

        $this->kpis = [
            'total_orders' => $totalOrders,
            'completion_rate' => $totalOrders > 0 ? round(($completedOrders / $totalOrders) * 100) : 0,
            'revenue_generated' => $revenue,
            'pending_kyc' => $pendingVendors + $pendingRiders,
            'active_disputes' => $activeDisputes,
        ];

        // Mock Alerts Data
        $this->recentAlerts = [
            ['type' => 'critical', 'message' => 'High dispute rate detected in Keffi Central zone.', 'time' => '10 mins ago'],
            ['type' => 'warning', 'message' => '5 vendor payouts are pending manual review.', 'time' => '1 hour ago'],
            ['type' => 'info', 'message' => 'System background dump completed successfully.', 'time' => '3 hours ago'],
        ];
    }

    public function render()
    {
        return view('livewire.admin.global-overview')->layout('layouts.app');
    }
}