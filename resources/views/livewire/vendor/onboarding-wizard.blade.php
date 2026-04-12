<div>
    <div class="max-w-4xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 md:p-10">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-2">Vendor Onboarding</h2>
            <p class="text-gray-600 mb-8">Complete your shop profile to start receiving orders.</p>

            <!-- Progress Bar -->
            <div class="mb-8">
                <div class="flex items-center justify-between relative">
                    <div class="absolute left-0 top-1/2 transform -translate-y-1/2 w-full h-1 bg-gray-200 z-0"></div>
                    <div class="absolute left-0 top-1/2 transform -translate-y-1/2 h-1 bg-amber-500 z-0 transition-all duration-300" style="width: {{ ($currentStep - 1) / ($totalSteps - 1) * 100 }}%"></div>
                    
                    @for($i = 1; $i <= $totalSteps; $i++)
                        <div class="relative z-10 flex flex-col items-center">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm {{ $currentStep >= $i ? 'bg-amber-500 text-white' : 'bg-gray-200 text-gray-500' }}">
                                {{ $i }}
                            </div>
                        </div>
                    @endfor
                </div>
            </div>

            <!-- Form Content -->
            <div class="mt-6">
                @if ($currentStep === 1)
                    <!-- Step 1: Basic Info -->
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Step 1: Shop Basic Information</h3>
                        <div class="space-y-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700">Shop Name</label>
                                <input type="text" wire:model.defer="name" id="name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm">
                                @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label for="description" class="block text-sm font-medium text-gray-700">Shop Description</label>
                                <textarea wire:model.defer="description" id="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm"></textarea>
                                @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700">Contact Phone</label>
                                <input type="text" wire:model.defer="phone" id="phone" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm">
                                @error('phone') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                @elseif ($currentStep === 2)
                    <!-- Step 2: Location -->
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Step 2: Location Details</h3>
                        <div class="space-y-4">
                            <div>
                                <label for="address" class="block text-sm font-medium text-gray-700">Full Address</label>
                                <textarea wire:model.defer="address" id="address" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm"></textarea>
                                @error('address') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="latitude" class="block text-sm font-medium text-gray-700">Latitude (Optional)</label>
                                    <input type="text" wire:model.defer="latitude" id="latitude" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm">
                                </div>
                                <div>
                                    <label for="longitude" class="block text-sm font-medium text-gray-700">Longitude (Optional)</label>
                                    <input type="text" wire:model.defer="longitude" id="longitude" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm">
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif ($currentStep === 3)
                    <!-- Step 3: Experience -->
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Step 3: Experience</h3>
                        <div class="space-y-4">
                            <div>
                                <label for="years_of_service" class="block text-sm font-medium text-gray-700">Years of Service (Experience)</label>
                                <input type="number" wire:model.defer="years_of_service" id="years_of_service" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm">
                                @error('years_of_service') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                @elseif ($currentStep === 4)
                    <!-- Step 4: Bank Details -->
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Step 4: Bank Account for Payouts</h3>
                        <div class="space-y-4">
                            <div>
                                <label for="bank_name" class="block text-sm font-medium text-gray-700">Bank Name</label>
                                <input type="text" wire:model.defer="bank_name" id="bank_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm">
                                @error('bank_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label for="account_number" class="block text-sm font-medium text-gray-700">Account Number</label>
                                <input type="text" wire:model.defer="account_number" id="account_number" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm">
                                @error('account_number') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label for="account_name" class="block text-sm font-medium text-gray-700">Account Name</label>
                                <input type="text" wire:model.defer="account_name" id="account_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm">
                                @error('account_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                @elseif ($currentStep === 5)
                    <!-- Step 5: Review & Submit -->
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Step 5: Review & Submit</h3>
                        <div class="bg-gray-50 p-4 rounded-md border border-gray-200">
                            <ul class="space-y-3 text-sm text-gray-700">
                                <li><strong>Shop Name:</strong> {{ $name }}</li>
                                <li><strong>Phone:</strong> {{ $phone }}</li>
                                <li><strong>Address:</strong> {{ $address }}</li>
                                <li><strong>Experience:</strong> {{ $years_of_service }} years</li>
                                <li><strong>Bank:</strong> {{ $bank_name }}</li>
                            </ul>
                            <p class="mt-4 text-xs text-gray-500">Please review your information before submitting. Your shop will enter a pending state until approved by an administrator.</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Navigation Buttons -->
            <div class="mt-8 flex justify-between border-t border-gray-200 pt-6">
                @if ($currentStep > 1)
                    <button wire:click="previousStep" class="px-4 py-2 bg-gray-100 text-gray-700 font-medium rounded-md hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">Back</button>
                @else
                    <div></div>
                @endif

                @if ($currentStep < $totalSteps)
                    <button wire:click="nextStep" class="px-6 py-2 bg-amber-600 text-white font-medium rounded-md shadow hover:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500">Next</button>
                @else
                    <button wire:click="submit" class="px-6 py-2 bg-green-600 text-white font-medium rounded-md shadow hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">Submit Application</button>
                @endif
            </div>
        </div>
    </div>
</div>

