<div class="px-4 py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">Global System Configuration</h2>
            <p class="text-sm text-gray-500 mt-1">Configure foundational parameters, commissions, and global references across the platform.</p>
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
    @if (session()->has('error'))
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded shadow-sm">
            <div class="flex items-center">
                <div class="ml-3"><p class="text-sm font-medium text-red-800">{{ session('error') }}</p></div>
            </div>
        </div>
    @endif

    <form wire:submit.prevent="save">
        <div class="space-y-8 divide-y divide-gray-200">
            
            <!-- Financial Settings -->
            <div class="pt-8 space-y-6 sm:pt-10 sm:space-y-5">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Financial & Commissions</h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">Settings related to platform fee splits and payment thresholds.</p>
                </div>
                <div class="space-y-6 sm:space-y-5">
                    <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:border-t sm:border-gray-200 sm:pt-5">
                        <label for="commission_rate" class="block text-sm font-medium text-gray-700 sm:mt-px sm:pt-2">
                            Global Commission Rate (%)
                        </label>
                        <div class="mt-1 sm:mt-0 sm:col-span-2">
                            <div class="max-w-lg flex rounded-md shadow-sm">
                                <input type="number" step="0.01" wire:model="commission_rate" id="commission_rate" class="flex-1 block w-full focus:ring-indigo-500 focus:border-indigo-500 min-w-0 rounded-none rounded-l-md sm:text-sm border-gray-300">
                                <span class="inline-flex items-center px-3 rounded-r-md border border-l-0 border-gray-300 bg-gray-50 text-gray-500 sm:text-sm">
                                    %
                                </span>
                            </div>
                            <p class="mt-2 text-xs text-gray-500">Percentage deducted as platform fee on incoming orders.</p>
                            @error('commission_rate') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:border-t sm:border-gray-200 sm:pt-5">
                        <label for="min_withdrawal" class="block text-sm font-medium text-gray-700 sm:mt-px sm:pt-2">
                            Minimum Withdrawal (₦)
                        </label>
                        <div class="mt-1 sm:mt-0 sm:col-span-2">
                            <input type="number" step="1" wire:model="min_withdrawal" id="min_withdrawal" class="max-w-lg block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border-gray-300 rounded-md">
                            @error('min_withdrawal') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:border-t sm:border-gray-200 sm:pt-5">
                        <label for="max_withdrawal" class="block text-sm font-medium text-gray-700 sm:mt-px sm:pt-2">
                            Maximum Withdrawal (₦)
                        </label>
                        <div class="mt-1 sm:mt-0 sm:col-span-2">
                            <input type="number" step="1" wire:model="max_withdrawal" id="max_withdrawal" class="max-w-lg block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border-gray-300 rounded-md">
                            @error('max_withdrawal') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Referral Settings -->
            <div class="pt-8 space-y-6 sm:pt-10 sm:space-y-5">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Affiliate & Referrals</h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">Configure bonuses and limits for the customer referral program.</p>
                </div>
                <div class="space-y-6 sm:space-y-5">
                    <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:border-t sm:border-gray-200 sm:pt-5">
                        <label for="referral_bonus_amount" class="block text-sm font-medium text-gray-700 sm:mt-px sm:pt-2">
                            Referral Bonus Amount (₦)
                        </label>
                        <div class="mt-1 sm:mt-0 sm:col-span-2">
                            <input type="number" step="1" wire:model="referral_bonus_amount" id="referral_bonus_amount" class="max-w-lg block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border-gray-300 rounded-md">
                            <p class="mt-2 text-xs text-gray-500">Credited to customer wallet upon successful referral order completion.</p>
                            @error('referral_bonus_amount') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:border-t sm:border-gray-200 sm:pt-5">
                        <label for="max_referral_uses" class="block text-sm font-medium text-gray-700 sm:mt-px sm:pt-2">
                            Max Referral Uses
                        </label>
                        <div class="mt-1 sm:mt-0 sm:col-span-2">
                            <input type="number" step="1" wire:model="max_referral_uses" id="max_referral_uses" class="max-w-lg block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border-gray-300 rounded-md">
                            @error('max_referral_uses') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- General Platform Info -->
            <div class="pt-8 space-y-6 sm:pt-10 sm:space-y-5">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">General Details</h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">Visible system contact details utilized in receipts and emails.</p>
                </div>
                <div class="space-y-6 sm:space-y-5">
                    <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:border-t sm:border-gray-200 sm:pt-5">
                        <label for="app_name" class="block text-sm font-medium text-gray-700 sm:mt-px sm:pt-2">
                            Application Name
                        </label>
                        <div class="mt-1 sm:mt-0 sm:col-span-2">
                            <input type="text" wire:model="app_name" id="app_name" class="max-w-lg block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border-gray-300 rounded-md">
                            @error('app_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:border-t sm:border-gray-200 sm:pt-5">
                        <label for="support_email" class="block text-sm font-medium text-gray-700 sm:mt-px sm:pt-2">
                            Support Email
                        </label>
                        <div class="mt-1 sm:mt-0 sm:col-span-2">
                            <input type="email" wire:model="support_email" id="support_email" class="max-w-lg block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border-gray-300 rounded-md">
                            @error('support_email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="sm:grid sm:grid-cols-3 sm:gap-4 sm:items-start sm:border-t sm:border-gray-200 sm:pt-5">
                        <label for="contact_phone" class="block text-sm font-medium text-gray-700 sm:mt-px sm:pt-2">
                            Support Phone
                        </label>
                        <div class="mt-1 sm:mt-0 sm:col-span-2">
                            <input type="text" wire:model="contact_phone" id="contact_phone" class="max-w-lg block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border-gray-300 rounded-md">
                            @error('contact_phone') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-5 mt-8 border-t border-gray-200 pb-10">
            <div class="flex justify-end">
                <button type="submit" class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                    Save Global Settings
                </button>
            </div>
        </div>
    </form>
</div>
