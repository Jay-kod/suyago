<div class="px-4 py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">Financial Overviews & Payouts</h2>
            <p class="text-sm text-gray-500 mt-1">Review and approve manual withdrawal requests for Vendors and Riders.</p>
        </div>
    </div>

    <!-- Alert Messages -->
    @if (session()->has('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded shadow-sm">
            <div class="flex items-center">
                <div class="ml-3"><p class="text-sm font-medium text-green-800">{{ session('success') }}</p></div>
            </div>
        </div>
    @endif

    @if (session()->has('warning'))
        <div class="mb-6 bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded shadow-sm">
            <div class="flex items-center">
                <div class="ml-3"><p class="text-sm font-medium text-yellow-800">{{ session('warning') }}</p></div>
            </div>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded shadow-sm">
            <div class="flex items-center">
                <div class="ml-3"><p class="text-sm font-medium text-red-800">{{ session('error') }}</p></div>
            </div>
        </div>
    @endif

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3 mb-8">
        <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-200">
            <div class="p-5">
                <dt class="text-sm font-medium text-gray-500 truncate">Pending Payout Count</dt>
                <dd class="mt-1 text-3xl font-semibold text-gray-900">{{ $stats['pending_count'] }}</dd>
            </div>
        </div>
        <div class="bg-yellow-50 overflow-hidden shadow rounded-lg border border-yellow-200">
            <div class="p-5">
                <dt class="text-sm font-medium text-yellow-700 truncate">Total Pending Volume</dt>
                <dd class="mt-1 text-3xl font-semibold text-yellow-900">₦{{ number_format($stats['pending_volume'], 2) }}</dd>
            </div>
        </div>
        <div class="bg-green-50 overflow-hidden shadow rounded-lg border border-green-200">
            <div class="p-5">
                <dt class="text-sm font-medium text-green-700 truncate">All-Time Processed Volume</dt>
                <dd class="mt-1 text-3xl font-semibold text-green-900">₦{{ number_format($stats['processed_volume'], 2) }}</dd>
            </div>
        </div>
    </div>

    <!-- Tabs -->
    <div class="mb-6 border-b border-gray-200">
        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <button wire:click="setTab('pending')" class="{{ $activeTab === 'pending' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors flex items-center gap-2">
                Pending Requests
                @if($stats['pending_count'] > 0)
                    <span class="bg-indigo-100 text-indigo-600 py-0.5 px-2 rounded-full text-xs font-bold">{{ $stats['pending_count'] }}</span>
                @endif
            </button>
            <button wire:click="setTab('processed')" class="{{ $activeTab === 'processed' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors flex items-center gap-2">
                Processed History
            </button>
        </nav>
    </div>

    <!-- Data Table -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg border border-gray-200">
        @if($withdrawals->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID & Date</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User Info</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bank Details</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            @if($activeTab === 'pending')
                                <th scope="col" class="relative px-6 py-3"><span class="sr-only">Actions</span></th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($withdrawals as $withdrawal)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-bold text-gray-900">#W-{{ str_pad($withdrawal->id, 4, '0', STR_PAD_LEFT) }}</span>
                                    <div class="text-xs text-gray-500">{{ $withdrawal->created_at->format('Y-m-d H:i') }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $withdrawal->user->name ?? 'Unknown User' }}</div>
                                    <div class="text-xs text-gray-500 capitalize">{{ $withdrawal->user->roles->first()->name ?? 'User' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-bold text-indigo-600">₦{{ number_format($withdrawal->amount, 2) }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $withdrawal->account_details ?? 'N/A' }}</div>
                                    <div class="text-xs text-gray-500">Note: {{ $withdrawal->note ?? 'None' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($withdrawal->status === 'pending')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                    @elseif($withdrawal->status === 'completed')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Completed</span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Rejected</span>
                                    @endif
                                </td>
                                @if($activeTab === 'pending')
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <button wire:click="approve({{ $withdrawal->id }})" wire:confirm="Confirm manual payment of ₦{{ number_format($withdrawal->amount, 2) }} to {{ $withdrawal->user->name }}?" class="text-white bg-green-600 hover:bg-green-700 px-3 py-1 rounded text-xs font-semibold uppercase tracking-wider mr-2 transition">
                                            Approve
                                        </button>
                                        <button wire:click="reject({{ $withdrawal->id }})" wire:confirm="Reject withdrawal? Funds will bounce back to vendor's available balance." class="text-red-600 border border-red-300 hover:bg-red-50 px-3 py-1 rounded text-xs font-semibold uppercase tracking-wider transition">
                                            Reject
                                        </button>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="py-16 px-4 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No {{ $activeTab }} requests found</h3>
                <p class="mt-1 text-sm text-gray-500">You are fully caught up with financial payouts.</p>
            </div>
        @endif
    </div>

</div>