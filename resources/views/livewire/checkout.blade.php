<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-3xl font-extrabold text-gray-900 mb-8">Checkout</h1>

    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Left Column: Delivery Details -->
        <div class="flex-1">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Delivery Address</h2>
                
                <div class="mb-4">
                    <label for="delivery_address" class="block text-sm font-medium text-gray-700">Detailed Address (House number, Street, Area) *</label>
                    <textarea wire:model.defer="delivery_address" id="delivery_address" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm" placeholder="123 Example Street, Near the junction, Keffi" required></textarea>
                    @error('delivery_address') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="special_instructions" class="block text-sm font-medium text-gray-700">Special Instructions (Optional)</label>
                    <textarea wire:model.defer="special_instructions" id="special_instructions" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 sm:text-sm" placeholder="e.g. Call me when you arrive. Extra spicy!"></textarea>
                    @error('special_instructions') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Payment Method</h2>
                <div class="space-y-4">
                    <label class="flex items-center p-4 border border-amber-200 rounded-lg cursor-pointer bg-amber-50">
                        <input type="radio" checked class="h-4 w-4 text-amber-600 focus:ring-amber-500 border-gray-300">
                        <span class="ml-3 block">
                            <span class="block text-sm font-medium text-gray-900">Paystack (Card/Transfer/USSD)</span>
                            <span class="block text-sm text-gray-500">Secure online payment via Paystack.</span>
                        </span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Right Column: Order Summary -->
        <div class="w-full lg:w-1/3">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 sticky top-24">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Order Summary</h2>
                
                <ul role="list" class="divide-y divide-gray-200 mb-6">
                    @foreach($cart as $item)
                        <li class="flex py-4 text-sm">
                            <div class="flex-1 flex flex-col">
                                <span class="text-gray-900 font-medium">{{ $item['name'] }} x {{ $item['quantity'] }}</span>
                            </div>
                            <span class="text-gray-900 font-medium whitespace-nowrap ml-4">â‚¦{{ number_format($item['price'] * $item['quantity']) }}</span>
                        </li>
                    @endforeach
                </ul>

                <dl class="space-y-2 text-sm text-gray-600 pt-4 border-t border-gray-200">
                    <div class="flex justify-between">
                        <dt>Subtotal</dt>
                        <dd class="text-gray-900 font-medium">â‚¦{{ number_format($subtotal) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="flex items-center">
                            Delivery Fee
                            <span class="ml-2 px-2 py-0.5 rounded text-xs bg-gray-100 text-gray-600">Fixed</span>
                        </dt>
                        <dd class="text-gray-900 font-medium">â‚¦{{ number_format($delivery_fee) }}</dd>
                    </div>
                    @if($night_surcharge > 0)
                    <div class="flex justify-between">
                        <dt class="text-amber-600">Night Surcharge (Late Hours)</dt>
                        <dd class="text-amber-600 font-medium">â‚¦{{ number_format($night_surcharge) }}</dd>
                    </div>
                    @endif
                    <div class="flex justify-between items-center border-t border-gray-200 pt-4 text-base font-bold">
                        <dt class="text-gray-900">Total</dt>
                        <dd class="text-gray-900">â‚¦{{ number_format($total) }}</dd>
                    </div>
                </dl>

                <div class="mt-6">
                    <button wire:click="processCheckout" wire:loading.attr="disabled" class="w-full bg-amber-600 border border-transparent rounded-md shadow-sm py-3 px-4 text-base font-medium text-white hover:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500 disabled:opacity-50 transition">
                        <span wire:loading.remove wire:target="processCheckout">Pay Now via Paystack</span>
                        <span wire:loading wire:target="processCheckout" class="flex items-center justify-center">
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Processing...
                        </span>
                    </button>
                    <p class="mt-4 text-xs text-center text-gray-500">
                        By placing your order, you agree to SuyaGo's <a href="#" class="text-amber-600 hover:underline">Terms of Service</a> and <a href="#" class="text-amber-600 hover:underline">Privacy Policy</a>.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>