<div class="px-4 py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">Dispute Resolution Center</h2>
            <p class="text-sm text-gray-500 mt-1">Review active support tickets, execute overrides, and trigger customer refunds.</p>
        </div>
    </div>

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

    <!-- Tabs -->
    <div class="mb-6 border-b border-gray-200">
        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <button wire:click="setTab('active')" class="{{ $activeTab === 'active' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors flex items-center gap-2">
                Active Disputes
                <span class="bg-red-100 text-red-600 py-0.5 px-2 rounded-full text-xs font-bold">{{ $activeTab === 'active' ? $disputes->count() : \App\Models\Dispute::whereIn('status', ['open','investigating'])->count() }}</span>
            </button>
            <button wire:click="setTab('resolved')" class="{{ $activeTab === 'resolved' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors flex items-center gap-2">
                Resolved Archive
            </button>
        </nav>
    </div>

    <!-- Data Table -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg border border-gray-200">
        @if($disputes->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ticket ID</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer / Vendor</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order Info</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="relative px-6 py-3"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($disputes as $dispute)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-bold text-indigo-600">DS-{{ str_pad($dispute->id, 5, '0', STR_PAD_LEFT) }}</span>
                                    <div class="text-xs text-gray-500">{{ $dispute->created_at->diffForHumans() }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $dispute->customer->name ?? 'Customer' }}</div>
                                    <div class="text-xs text-gray-500 text-red-500">Vs: {{ $dispute->order->vendor->name ?? 'Unknown Vendor' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-medium text-gray-900 border-b border-dashed border-gray-400 cursor-help" title="Amount: ₦{{ number_format($dispute->order->total_amount ?? 0) }}">
                                        Order #SYG-{{ $dispute->order->id ?? '???' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($activeTab === 'active')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 uppercase tracking-wider animate-pulse">Action Required</span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 uppercase tracking-wider">Resolved</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <button wire:click="openDisputeModal({{ $dispute->id }})" class="text-indigo-600 hover:text-indigo-900 font-semibold uppercase tracking-wider text-xs bg-indigo-50 px-3 py-1.5 rounded transition">
                                        Review & Resolve &rarr;
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="py-16 px-4 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">All caught up!</h3>
                <p class="mt-1 text-sm text-gray-500">No {{ $activeTab === 'active' ? 'active disputes' : 'resolved disputes' }} requiring your attention.</p>
            </div>
        @endif
    </div>

    <!-- Resolution Modal -->
    @if($selectedDisputeId && isset($selectedDispute))
        <div class="fixed z-10 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" wire:click="closeModal"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                
                <div class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-3xl sm:w-full sm:p-6 animate-fade-in-up">
                    <div class="hidden sm:block absolute top-0 right-0 pt-4 pr-4">
                        <button type="button" wire:click="closeModal" class="bg-white rounded-md text-gray-400 hover:text-gray-500 focus:outline-none">
                            <span class="sr-only">Close</span>
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>

                    <div class="sm:flex sm:items-start">
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                            <h3 class="text-xl leading-6 font-bold text-gray-900 uppercase" id="modal-title">
                                Dispute Evaluation - DS-{{ str_pad($selectedDispute->id, 5, '0', STR_PAD_LEFT) }}
                            </h3>
                            
                            <div class="mt-6 border-t border-gray-200 pt-6">
                                <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                                    <div class="sm:col-span-1 border-r border-gray-200">
                                        <dt class="text-sm font-medium text-gray-500">Complainant (Customer)</dt>
                                        <dd class="mt-1 text-md font-bold text-gray-900">{{ $selectedDispute->customer->name ?? 'Unknown' }}</dd>
                                        <dd class="mt-1 text-sm text-gray-500">Contact: {{ $selectedDispute->customer->email ?? 'No email' }}</dd>
                                    </div>
                                    <div class="sm:col-span-1 pl-4">
                                        <dt class="text-sm font-medium text-gray-500">Accused (Vendor)</dt>
                                        <dd class="mt-1 text-md font-bold text-red-600">{{ $selectedDispute->order->vendor->name ?? 'Unknown Vendor' }}</dd>
                                        <dd class="mt-1 text-sm text-gray-500">Contact: {{ $selectedDispute->order->vendor->phone ?? 'No phone' }}</dd>
                                    </div>
                                    <div class="sm:col-span-2 bg-gray-50 p-4 rounded-md">
                                        <dt class="text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">Customer Complaint Message</dt>
                                        <dd class="text-sm text-gray-900 italic">"{{ $selectedDispute->description ?? 'No detailed description provided by the customer at creation.' }}"</dd>
                                    </div>
                                    <div class="sm:col-span-2 bg-indigo-50 border border-indigo-100 p-4 rounded-md flex justify-between items-center">
                                        <div>
                                            <dt class="text-xs font-semibold text-indigo-800 uppercase tracking-widest mb-1">Financial Exposure (Order Amount)</dt>
                                            <dd class="text-xl font-black text-indigo-900">₦{{ number_format($selectedDispute->order->total_amount ?? 0, 2) }}</dd>
                                        </div>
                                        <a href="#" class="text-indigo-600 hover:text-indigo-900 text-sm font-bold underline">View Full Order Record &rarr;</a>
                                    </div>
                                </dl>
                            </div>

                            @if($activeTab === 'active')
                                <!-- Resolution Controls -->
                                <div class="mt-6 border-t border-gray-200 pt-6">
                                    <h4 class="text-sm font-medium text-gray-900 mb-4">Execute Admin Override</h4>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <!-- Override Option A -->
                                        <div class="border border-green-200 bg-green-50 rounded-lg p-5">
                                            <h5 class="font-bold text-green-800 mb-2">Rule in favor of Customer</h5>
                                            <p class="text-xs text-green-700 mb-4">Execute full refund to the customer. This logic automatically rolls back the escrow payout preventing the vendor from being credited.</p>
                                            <button wire:click="processRefundAndResolve" wire:confirm="Are you 100% sure? This will strip the vendor of funds and initiate a wallet refund to the customer." class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded shadow">
                                                Execute Full Refund (₦{{ number_format($selectedDispute->order->total_amount ?? 0, 2) }})
                                            </button>
                                        </div>
                                        
                                        <!-- Override Option B -->
                                        <div class="border border-gray-300 bg-white rounded-lg p-5">
                                            <h5 class="font-bold text-gray-800 mb-2">Rule in favor of Vendor</h5>
                                            <p class="text-xs text-gray-600 mb-4">The customer claim is invalid. Vendor keeps the funds and the dispute is dismissed permanently.</p>
                                            <button wire:click="dismissDispute" wire:confirm="Dismiss this ticket? Vendor funds will be released on standard schedule." class="w-full bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded shadow">
                                                Dismiss Customer Claim
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>