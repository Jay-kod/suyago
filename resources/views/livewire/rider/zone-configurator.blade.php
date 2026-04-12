<div class="px-4 py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        
        <!-- Left: Operating Zones -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
            <div class="px-6 py-5 border-b border-gray-200 bg-gray-50">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Active Delivery Zones</h3>
                <p class="text-sm text-gray-500 mt-1">Select the areas in Keffi you want to receive orders from.</p>
            </div>
            
            <div class="p-6">
                @if (session()->has('zone_success'))
                    <div class="mb-4 bg-green-50 border-l-4 border-green-400 p-4">
                        <div class="flex items-center">
                            <div class="ml-3">
                                <p class="text-sm text-green-700">{{ session('zone_success') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <form wire:submit.prevent="saveZones">
                    <div class="space-y-4 max-h-60 overflow-y-auto pr-2">
                        @foreach($availableZones as $key => $zone)
                            <div class="flex items-start bg-gray-50 rounded-lg p-3 hover:bg-indigo-50 transition-colors">
                                <div class="flex items-center h-5">
                                    <input id="zone_{{ $key }}" name="selectedZones[]" type="checkbox" wire:model.defer="selectedZones" value="{{ $key }}" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                </div>
                                <div class="ml-3 text-sm">
                                    <label for="zone_{{ $key }}" class="font-medium text-gray-700">{{ $zone }}</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @error('selectedZones') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror

                    <div class="mt-6">
                        <button type="submit" wire:loading.attr="disabled" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none">
                            <span wire:loading.remove wire:target="saveZones">Update Zones</span>
                            <span wire:loading wire:target="saveZones">Saving...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right: Night Pricing Configuration -->
        <div class="bg-gray-900 overflow-hidden shadow-lg sm:rounded-lg text-white">
            <div class="px-6 py-5 border-b border-gray-800 flex justify-between items-center bg-gray-800">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-white">Night Pricing Configuration</h3>
                    <p class="text-sm text-gray-400 mt-1">Special surge pricing during curfew or night hours.</p>
                </div>
                <div class="bg-gray-700 p-2 rounded-full">
                    <svg class="w-6 h-6 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                </div>
            </div>

            <div class="p-6">
                @if (session()->has('night_success'))
                    <div class="mb-4 bg-green-900 border-l-4 border-green-500 p-4">
                        <div class="flex items-center">
                            <div class="ml-3">
                                <p class="text-sm text-green-300">{{ session('night_success') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="mb-6 bg-gray-800 rounded-lg p-5">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-medium text-gray-300">Base Delivery Fee</span>
                        <span class="text-lg font-bold text-white">₦{{ number_format($baseRate) }}</span>
                    </div>
                    <div class="border-t border-gray-700 my-3"></div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-300">Estimated Night Payout</span>
                        <span class="text-2xl font-black text-indigo-400">₦{{ number_format($baseRate * $nightMultiplier) }}</span>
                    </div>
                </div>

                <form wire:submit.prevent="requestNightPricing">
                    <div class="mb-6">
                        <label for="multiplier" class="block text-sm font-medium text-gray-300">Surge Multiplier (1.1x to 3.0x)</label>
                        <div class="mt-2 flex items-center justify-between">
                            <span class="text-sm font-bold bg-gray-800 px-3 py-1 rounded">1.1x</span>
                            <input type="range" id="multiplier" wire:model="nightMultiplier" min="1.1" max="3" step="0.1" class="w-full mx-4 h-2 bg-gray-700 rounded-lg appearance-none cursor-pointer">
                            <span class="text-sm font-bold bg-gray-800 px-3 py-1 rounded">3.0x</span>
                        </div>
                        <div class="text-center mt-2 text-xs text-yellow-500 font-bold">
                            Selected: {{ $nightMultiplier }}x
                        </div>
                        @error('nightMultiplier') <span class="text-red-400 text-xs mt-2 block">{{ $message }}</span> @enderror
                    </div>

                    @if(!$nightPricingEnabled)
                        <button type="submit" wire:loading.attr="disabled" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow text-sm font-bold text-gray-900 bg-yellow-400 hover:bg-yellow-500 focus:outline-none transition-transform active:scale-95">
                            Request Night Surge
                        </button>
                    @else
                        <button type="button" wire:click="disableNightPricing" wire:loading.attr="disabled" class="w-full flex justify-center py-3 px-4 border border-gray-600 rounded-md shadow text-sm font-bold text-white bg-gray-800 hover:bg-gray-700 focus:outline-none transition-colors">
                            Disable Night Surge
                        </button>
                        <p class="text-xs text-gray-500 text-center mt-3">Curfew/Night pricing is currently active for your deliveries.</p>
                    @endif
                </form>
            </div>
            
        </div>

    </div>
</div>