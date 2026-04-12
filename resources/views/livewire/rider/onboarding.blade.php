<div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-xl">
        <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
            Rider Onboarding Process
        </h2>
        <p class="mt-2 text-center text-sm text-gray-600">
            Complete your profile to start receiving delivery requests in Keffi.
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-2xl">
        <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">

            <!-- Progress Bar -->
            <div class="mb-8">
                <div class="overflow-hidden bg-gray-200 rounded-full h-2">
                    <div class="bg-indigo-600 h-2 rounded-full transition-all duration-300" style="width: {{ ($currentStep / 4) * 100 }}%"></div>
                </div>
                <div class="mt-2 flex justify-between text-xs text-gray-500 font-medium">
                    <span class="{{ $currentStep >= 1 ? 'text-indigo-600' : '' }}">Vehicle Info</span>
                    <span class="{{ $currentStep >= 2 ? 'text-indigo-600' : '' }}">Identity Docs</span>
                    <span class="{{ $currentStep >= 3 ? 'text-indigo-600' : '' }}">Service Zone</span>
                    <span class="{{ $currentStep >= 4 ? 'text-indigo-600' : '' }}">Bank Details</span>
                </div>
            </div>

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="mb-4 bg-red-50 border-l-4 border-red-500 p-4">
                    <div class="flex">
                        <div class="ml-3">
                            <p class="text-sm text-red-700">Please fix the errors below before continuing.</p>
                            <ul class="mt-1 list-disc list-inside text-xs text-red-600">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <form wire:submit.prevent="submitForm">

                <!-- Step 1: Vehicle Details -->
                @if ($currentStep == 1)
                    <div>
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Step 1: Vehicle Information</h3>
                        <div class="space-y-4">
                            <div>
                                <label for="bike_details" class="block text-sm font-medium text-gray-700">Bike Make & Model</label>
                                <div class="mt-1">
                                    <input type="text" wire:model="bike_details" id="bike_details" class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" placeholder="e.g. Bajaj Boxer BM100">
                                </div>
                            </div>
                            <div>
                                <label for="plate_number" class="block text-sm font-medium text-gray-700">License Plate Number</label>
                                <div class="mt-1">
                                    <input type="text" wire:model="plate_number" id="plate_number" class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm uppercase" placeholder="e.g. KEF-123-AB">
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Step 2: Document Uploads -->
                @if ($currentStep == 2)
                    <div>
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Step 2: Identity Verification</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Upload Valid ID (NIN, Driver's License, Voter's Card)</label>
                                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md relative @error('id_document') border-red-300 @enderror">
                                    <div class="space-y-1 text-center">
                                        @if ($id_document)
                                            <div class="flex flex-col items-center justify-center">
                                                <img src="{{ $id_document->temporaryUrl() }}" class="h-24 w-auto object-cover rounded-md mb-2">
                                                <p class="text-sm text-gray-500">{{ $id_document->getClientOriginalName() }}</p>
                                                <button type="button" wire:click="$set('id_document', null)" class="mt-2 text-xs font-semibold text-red-600 hover:text-red-800">Remove</button>
                                            </div>
                                        @else
                                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <div class="flex text-sm text-gray-600 justify-center">
                                                <label for="id_doc_upload" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none">
                                                    <span>Upload a file</span>
                                                    <input id="id_doc_upload" wire:model="id_document" name="id_doc_upload" type="file" class="sr-only">
                                                </label>
                                            </div>
                                            <p class="text-xs text-gray-500">PNG, JPG up to 2MB</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Step 3: Zone Selection -->
                @if ($currentStep == 3)
                    <div>
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Step 3: Base Delivery Zone</h3>
                        <div class="space-y-4">
                            <div>
                                <label for="area_name" class="block text-sm font-medium text-gray-700">Primary Operating Area</label>
                                <div class="mt-1">
                                    <input type="text" wire:model="area_name" id="area_name" class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" placeholder="e.g. Keffi Metropolis">
                                </div>
                            </div>
                            <div>
                                <label for="price_per_km" class="block text-sm font-medium text-gray-700">Standard Rate Per KM (₦)</label>
                                <div class="mt-1 relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 sm:text-sm">₦</span>
                                    </div>
                                    <input type="number" step="0.01" wire:model="price_per_km" id="price_per_km" class="focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-7 pr-12 sm:text-sm border-gray-300 rounded-md" placeholder="100.00">
                                </div>
                                <p class="text-xs text-gray-500 mt-1">This is how you get paid dynamically for distances.</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Step 4: Bank Details -->
                @if ($currentStep == 4)
                    <div>
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Step 4: Payout Details</h3>
                        <div class="space-y-4">
                            <div>
                                <label for="bank_name" class="block text-sm font-medium text-gray-700">Bank Name</label>
                                <div class="mt-1">
                                    <input type="text" wire:model="bank_name" id="bank_name" class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" placeholder="e.g. GTBank">
                                </div>
                            </div>
                            <div>
                                <label for="account_number" class="block text-sm font-medium text-gray-700">Account Number</label>
                                <div class="mt-1">
                                    <input type="text" wire:model="account_number" id="account_number" class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" placeholder="10 digits">
                                </div>
                            </div>
                            <div>
                                <label for="account_name" class="block text-sm font-medium text-gray-700">Account Name</label>
                                <div class="mt-1">
                                    <input type="text" wire:model="account_name" id="account_name" class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Navigation Controls -->
                <div class="mt-8 flex justify-between">
                    @if ($currentStep > 1)
                        <button type="button" wire:click="previousStep" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none">
                            Back
                        </button>
                    @else
                        <div></div> <!-- Empty div for flex spacing -->
                    @endif

                    @if ($currentStep < 4)
                        <button type="button" wire:click="nextStep" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none">
                            Next Step
                        </button>
                    @endif

                    @if ($currentStep == 4)
                        <button type="submit" wire:loading.attr="disabled" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none">
                            <span wire:loading.remove wire:target="submitForm">Submit Profile</span>
                            <span wire:loading wire:target="submitForm">Uploading & Saving...</span>
                        </button>
                    @endif
                </div>

            </form>
        </div>
    </div>
</div>

