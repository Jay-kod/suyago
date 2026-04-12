<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" wire:init="mount">
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 pb-4 border-b border-gray-200 gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900">Financial Dashboard for Wallet</h1>
            <p class="text-gray-500 mt-1 flex items-center gap-2">
                Manage earnings, view transactions, and request withdrawals.
            </p>
        </div>
        
        <button wire:click="$set('showWithdrawalModal', true)" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-amber-600 hover:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500">
            <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
            </svg>
            Request Withdrawal
        </button>
    </div>

    @if(session('message'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded relative">
            <span class="block sm:inline">{{ session('message') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <!-- Wallet Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 flex flex-col justify-between">
            <div class="text-sm font-medium text-gray-500 mb-2">Available Balance</div>
            <div class="text-3xl font-bold text-gray-900">₦{{ number_format($wallet->available_balance, 2) }}</div>
            <div class="mt-4 text-xs text-gray-500">Funds available for withdrawal</div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 flex flex-col justify-between">
            <div class="text-sm font-medium text-gray-500 mb-2">Pending Escrow</div>
            <div class="text-3xl font-bold text-amber-600">₦{{ number_format($wallet->pending_balance, 2) }}</div>
            <div class="mt-4 text-xs text-gray-500">Funds awaiting release</div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 flex flex-col justify-between">
            <div class="text-sm font-medium text-gray-500 mb-2">Frozen Balance</div>
            <div class="text-3xl font-bold text-red-600">₦{{ number_format($wallet->frozen_balance, 2) }}</div>
            <div class="mt-4 text-xs text-gray-500">Processing withdrawals or disputed</div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 flex flex-col justify-between">
            <div class="text-sm font-medium text-gray-500 mb-2">Total Earned</div>
            <div class="text-3xl font-bold text-green-600">₦{{ number_format($wallet->total_earned, 2) }}</div>
            <div class="mt-4 text-xs text-gray-500">All-time net earnings</div>
        </div>
    </div>

    <!-- Tables Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Recent Transactions -->
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 border-b border-gray-200 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Recent Transactions</h3>
            </div>
            <ul role="list" class="divide-y divide-gray-200">
                @forelse($recentTransactions as $transaction)
                    <li class="px-4 py-4 sm:px-6 hover:bg-gray-50">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <div class="rounded-md p-2 {{ $transaction->type === 'credit' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                                        @if($transaction->type === 'credit')
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        @else
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                                        @endif
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-900">{{ $transaction->description }}</p>
                                    <p class="text-xs text-gray-500">Ref: {{ $transaction->reference }}</p>
                                </div>
                            </div>
                            <div class="ml-4 flex items-center">
                                <p class="text-sm font-bold {{ $transaction->type === 'credit' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $transaction->type === 'credit' ? '+' : '-' }}₦{{ number_format($transaction->amount, 2) }}
                                </p>
                            </div>
                        </div>
                    </li>
                @empty
                    <li class="px-4 py-8 text-center text-sm text-gray-500">No transactions found.</li>
                @endforelse
            </ul>
        </div>

        <!-- Recent Withdrawals -->
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 border-b border-gray-200 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Withdrawal History</h3>
            </div>
            <ul role="list" class="divide-y divide-gray-200">
                @forelse($recentWithdrawals as $withdrawal)
                    <li class="px-4 py-4 sm:px-6 hover:bg-gray-50">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="ml-2">
                                    <p class="text-sm font-medium text-gray-900">₦{{ number_format($withdrawal->amount, 2) }}</p>
                                    <p class="text-xs text-gray-500">{{ $withdrawal->bank_name }} - {{ substr($withdrawal->account_number, -4) }}</p>
                                </div>
                            </div>
                            <div class="ml-4 text-right">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($withdrawal->status === 'pending') bg-yellow-100 text-yellow-800 
                                    @elseif($withdrawal->status === 'processed') bg-green-100 text-green-800 
                                    @elseif($withdrawal->status === 'failed' || $withdrawal->status === 'rejected') bg-red-100 text-red-800 
                                    @endif">
                                    {{ ucfirst($withdrawal->status) }}
                                </span>
                                <p class="text-xs text-gray-500 mt-1">{{ $withdrawal->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                    </li>
                @empty
                    <li class="px-4 py-8 text-center text-sm text-gray-500">No withdrawal requests found.</li>
                @endforelse
            </ul>
        </div>
    </div>


    <!-- Withdrawal Modal -->
    @if($showWithdrawalModal)
    <div class="fixed z-10 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" wire:click="$set('showWithdrawalModal', false)"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full sm:p-6">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Request Withdrawal</h3>
                    <div class="mt-4 border-t border-gray-100 pt-4">
                        <form wire:submit.prevent="requestWithdrawal">
                            <p class="text-sm text-gray-500 mb-4">You have <span class="font-bold text-gray-900">₦{{ number_format($wallet->available_balance, 2) }}</span> available to withdraw.</p>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Amount (₦)</label>
                                    <div class="mt-1">
                                        <input type="number" wire:model="amountToWithdraw" step="0.01" class="shadow-sm focus:ring-amber-500 focus:border-amber-500 block w-full sm:text-sm border-gray-300 rounded-md" placeholder="1000.00">
                                    </div>
                                    @error('amountToWithdraw') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                    <p class="text-xs text-gray-400 mt-1">A standard transfer fee of ₦50 is applied.</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Bank Name</label>
                                    <div class="mt-1">
                                        <input type="text" wire:model="bankName" class="shadow-sm focus:ring-amber-500 focus:border-amber-500 block w-full sm:text-sm border-gray-300 rounded-md" placeholder="e.g. GTBank, Zenith">
                                    </div>
                                    @error('bankName') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Account Number</label>
                                    <div class="mt-1">
                                        <input type="text" wire:model="accountNumber" class="shadow-sm focus:ring-amber-500 focus:border-amber-500 block w-full sm:text-sm border-gray-300 rounded-md" placeholder="10 digits">
                                    </div>
                                    @error('accountNumber') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Account Name</label>
                                    <div class="mt-1">
                                        <input type="text" wire:model="accountName" class="shadow-sm focus:ring-amber-500 focus:border-amber-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                    </div>
                                    @error('accountName') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            
                            <div class="mt-5 sm:mt-6 sm:grid sm:grid-cols-2 sm:gap-3 sm:grid-flow-row-dense pt-4">
                                <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-amber-600 text-base font-medium text-white hover:bg-amber-700 focus:outline-none sm:col-start-2 sm:text-sm">
                                    Confirm Withdrawal
                                </button>
                                <button type="button" wire:click="$set('showWithdrawalModal', false)" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:col-start-1 sm:text-sm">
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>