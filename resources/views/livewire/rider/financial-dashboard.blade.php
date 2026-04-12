<div class="px-4 py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="md:grid md:grid-cols-3 md:gap-6">
        
        <!-- Left Column: Balance Overview -->
        <div class="md:col-span-1">
            <div class="px-4 py-5 bg-indigo-600 rounded-lg shadow-lg text-white mb-6">
                <h3 class="text-sm uppercase tracking-widest font-semibold text-indigo-200 mb-1">Available Earnings</h3>
                <p class="text-4xl font-extrabold mb-4">₦{{ number_format($wallet->available_balance ?? 0, 2) }}</p>
                <div class="text-sm font-medium text-indigo-100 bg-indigo-500 rounded px-3 py-2 flex items-center justify-between">
                    <span>Pending Withdrawals</span>
                    <span>₦{{ number_format($wallet->frozen_balance ?? 0, 2) }}</span>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h4 class="text-lg font-bold text-gray-900 mb-4">Quick Stats</h4>
                <dl class="space-y-4">
                    <div class="flex items-center justify-between">
                        <dt class="text-sm font-medium text-gray-500">Deliveries Completed</dt>
                        <dd class="text-sm font-bold text-gray-900">142</dd>
                    </div>
                    <div class="border-t border-gray-100 pt-4 flex items-center justify-between">
                        <dt class="text-sm font-medium text-gray-500">Average Daily Earnings</dt>
                        <dd class="text-sm font-bold text-indigo-600">₦2,500</dd>
                    </div>
                    <div class="border-t border-gray-100 pt-4 flex items-center justify-between">
                        <dt class="text-sm font-medium text-gray-500">Top Zone</dt>
                        <dd class="text-sm font-bold text-gray-900">Keffi Central</dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Right Column: Withdrawals & History -->
        <div class="mt-5 md:mt-0 md:col-span-2">
            
            <!-- Withdrawal Form -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 border border-gray-200">
                <div class="px-6 py-5 border-b border-gray-200 flex justify-between items-center bg-gray-50">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Request Withdrawal</h3>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Payouts every Friday</span>
                </div>
                <div class="p-6">
                    
                    @if (session()->has('withdrawal_error'))
                        <div class="mb-4 bg-red-50 border-l-4 border-red-400 p-4">
                            <div class="flex">
                                <div class="ml-3">
                                    <p class="text-sm text-red-700">{{ session('withdrawal_error') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if (session()->has('withdrawal_success'))
                        <div class="mb-4 bg-green-50 border-l-4 border-green-400 p-4">
                            <div class="flex">
                                <div class="ml-3">
                                    <p class="text-sm text-green-700">{{ session('withdrawal_success') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form wire:submit.prevent="requestWithdrawal" class="space-y-4">
                        <div>
                            <label for="amount" class="block text-sm font-medium text-gray-700">Amount (₦)</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">₦</span>
                                </div>
                                <input type="number" wire:model.defer="amountToWithdraw" id="amount" class="focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-7 pr-12 sm:text-sm border-gray-300 rounded-md py-2" placeholder="0.00">
                            </div>
                            @error('amountToWithdraw') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <button type="submit" wire:loading.attr="disabled" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none transition-colors">
                                <span wire:loading.remove wire:target="requestWithdrawal">Submit Request</span>
                                <span wire:loading wire:target="requestWithdrawal">Processing...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Recent Withdrawals -->
            <div class="bg-white shadow-sm sm:rounded-lg border border-gray-200">
                <div class="px-6 py-5 border-b border-gray-200">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Recent Withdrawal History</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($recentWithdrawals as $withdrawal)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $withdrawal->created_at->format('M d, Y H:i') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">₦{{ number_format($withdrawal->amount, 2) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($withdrawal->status === 'pending')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                        @elseif($withdrawal->status === 'completed')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Completed</span>
                                        @else
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Failed</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-10 text-center text-sm text-gray-500">No recent withdrawals found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>