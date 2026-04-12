<div>
    <!-- Cart Trigger Button (Can be placed in layout) -->
    
    <!-- Slide-over -->
    <div x-data="{ open: @entangle('isOpen') }" 
         x-show="open" 
         class="fixed inset-0 overflow-hidden z-50 pointer-events-none" 
         aria-labelledby="slide-over-title" role="dialog" aria-modal="true" style="display: none;">
        
        <div class="absolute inset-0 overflow-hidden">
            <!-- Background overlay -->
            <div x-show="open" 
                 x-transition:enter="ease-in-out duration-500" 
                 x-transition:enter-start="opacity-0" 
                 x-transition:enter-end="opacity-100" 
                 x-transition:leave="ease-in-out duration-500" 
                 x-transition:leave-start="opacity-100" 
                 x-transition:leave-end="opacity-0" 
                 class="absolute inset-0 bg-gray-500 bg-opacity-75 transition-opacity pointer-events-auto" 
                 aria-hidden="true" 
                 wire:click="toggleDrawer"></div>

            <div class="fixed inset-y-0 right-0 pl-10 max-w-full flex">
                <!-- Slide-over panel -->
                <div x-show="open" 
                     x-transition:enter="transform transition ease-in-out duration-500 sm:duration-700" 
                     x-transition:enter-start="translate-x-full" 
                     x-transition:enter-end="translate-x-0" 
                     x-transition:leave="transform transition ease-in-out duration-500 sm:duration-700" 
                     x-transition:leave-start="translate-x-0" 
                     x-transition:leave-end="translate-x-full" 
                     class="w-screen max-w-md pointer-events-auto">
                    
                    <div class="h-full flex flex-col bg-white shadow-xl">
                        <div class="flex-1 py-6 overflow-y-auto px-4 sm:px-6">
                            <div class="flex items-start justify-between">
                                <h2 class="text-lg font-medium text-gray-900" id="slide-over-title">Shopping Cart</h2>
                                <div class="ml-3 h-7 flex items-center">
                                    <button type="button" wire:click="toggleDrawer" class="-m-2 p-2 text-gray-400 hover:text-gray-500">
                                        <span class="sr-only">Close panel</span>
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div class="mt-8">
                                <div class="flow-root">
                                    <ul role="list" class="-my-6 divide-y divide-gray-200">
                                        @forelse($cart as $item)
                                            <li class="py-6 flex">
                                                <div class="flex-shrink-0 w-24 h-24 border border-gray-200 rounded-md overflow-hidden bg-gray-100">
                                                    @if($item['image_url'])
                                                        <img src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-center object-cover">
                                                    @else
                                                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                                                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                        </div>
                                                    @endif
                                                </div>

                                                <div class="ml-4 flex-1 flex flex-col justify-center">
                                                    <div>
                                                        <div class="flex justify-between text-base font-medium text-gray-900">
                                                            <h3>{{ $item['name'] }}</h3>
                                                            <p class="ml-4">â‚¦{{ number_format($item['price'] * $item['quantity']) }}</p>
                                                        </div>
                                                        <p class="mt-1 text-sm text-gray-500">Unit: â‚¦{{ number_format($item['price']) }}</p>
                                                    </div>
                                                    <div class="flex-1 flex items-end justify-between text-sm mt-4">
                                                        <div class="flex items-center border border-gray-300 rounded-md">
                                                            <button wire:click="decrement('{{ $item['id'] }}')" class="px-3 py-1 text-gray-600 hover:bg-gray-100 transition focus:outline-none">-</button>
                                                            <span class="px-2 py-1 text-gray-900 font-medium">{{ $item['quantity'] }}</span>
                                                            <button wire:click="increment('{{ $item['id'] }}')" class="px-3 py-1 text-gray-600 hover:bg-gray-100 transition focus:outline-none">+</button>
                                                        </div>
                                                        <div class="flex">
                                                            <button type="button" wire:click="removeItem('{{ $item['id'] }}')" class="font-medium text-amber-600 hover:text-amber-500 transition">Remove</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                        @empty
                                            <div class="text-center py-12">
                                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                                                <h3 class="mt-2 text-sm font-medium text-gray-900">Cart is empty</h3>
                                                <p class="mt-1 text-sm text-gray-500">Add some delicious suya to get started.</p>
                                                <button wire:click="toggleDrawer" class="mt-4 px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-amber-600 hover:bg-amber-700">Browse Menu</button>
                                            </div>
                                        @endforelse
                                    </ul>
                                </div>
                            </div>
                        </div>

                        @if(count($cart) > 0)
                        <div class="border-t border-gray-200 py-6 px-4 sm:px-6">
                            <div class="flex justify-between text-base font-medium text-gray-900">
                                <p>Subtotal</p>
                                <p>â‚¦{{ number_format($subtotal) }}</p>
                            </div>
                            <p class="mt-0.5 text-sm text-gray-500">Delivery fees and taxes calculated at checkout.</p>
                            <div class="mt-6">
                                <a href="{{ route('checkout') }}" class="flex justify-center items-center px-6 py-3 border border-transparent rounded-md shadow-sm text-base font-medium text-white bg-amber-600 hover:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500">
                                    Proceed to Checkout
                                </a>
                            </div>
                            <div class="mt-6 flex justify-center text-sm text-center text-gray-500">
                                <p>
                                    or <button type="button" wire:click="toggleDrawer" class="text-amber-600 font-medium hover:text-amber-500">Continue Shopping<span aria-hidden="true"> &rarr;</span></button>
                                </p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>