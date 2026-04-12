<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10" wire:poll.10s="refreshOrder">
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-200 bg-gray-50 flex justify-between items-center flex-wrap gap-4">
            <div>
                <h1 class="text-xl font-extrabold text-gray-900">Order #{{ $order->reference }}</h1>
                <p class="text-sm text-gray-500 mt-1">Placed on {{ $order->created_at->format('M j, Y h:i A') }}</p>
            </div>
            <div class="flex flex-col items-end">
                <span class="text-sm font-semibold text-gray-700">Total</span>
                <span class="text-lg font-bold text-amber-600">â‚¦{{ number_format($order->total_amount) }}</span>
            </div>
        </div>

        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Status: {{ str_replace('_', ' ', Str::title($order->status)) }}</h2>
            
            <!-- Progress Bar -->
            <div class="relative pt-1 max-w-xl">
                <div class="overflow-hidden h-2 mb-4 text-xs flex rounded bg-gray-200">
                    <div style="width: {{ $progress }}%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center 
                        {{ in_array($order->status, ['cancelled', 'vendor_rejected', 'refunded']) ? 'bg-red-500' : 'bg-amber-500' }}"></div>
                </div>
            </div>

            <!-- Actions based on status -->
            @if(in_array($order->status, ['pending_payment']))
                <div class="mt-4 p-4 bg-amber-50 text-amber-800 rounded-md border border-amber-200 text-sm">
                    Awaiting payment confirmation. Redirecting to Paystack or verifying.
                </div>
            @elseif($order->status === 'delivered')
                <div class="mt-4">
                    <button wire:click="confirmDelivery" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none">
                        Confirm Received
                    </button>
                    <p class="text-xs text-gray-500 mt-2">Please confirm when you receive the order to complete the transaction.</p>
                </div>
            @endif
        </div>

        <div class="p-6 flex flex-col md:flex-row gap-6">
            <div class="flex-1">
                <h3 class="text-sm font-semibold text-gray-900 mb-2">Delivery Details</h3>
                <p class="text-sm text-gray-600">{{ $order->delivery_address }}</p>
                @if($order->special_instructions)
                    <p class="text-sm text-gray-500 mt-2 italic">"{{ $order->special_instructions }}"</p>
                @endif
            </div>

            <div class="flex-1 border-t md:border-t-0 md:border-l border-gray-200 pt-4 md:pt-0 md:pl-6">
                <h3 class="text-sm font-semibold text-gray-900 mb-2">Order Items</h3>
                <ul role="list" class="divide-y divide-gray-100">
                    @foreach($order->items as $item)
                        <li class="py-2 text-sm flex justify-between">
                            <span class="text-gray-600">{{ $item->menuItem->name ?? 'Item' }} <span class="text-gray-400">x{{ $item->quantity }}</span></span>
                            <span class="text-gray-900 font-medium">â‚¦{{ number_format($item->subtotal) }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>