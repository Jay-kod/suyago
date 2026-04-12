<div class="min-h-screen bg-gray-100 py-8">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <!-- Header & Status Toggle -->
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg flex items-center justify-between p-6 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Available Orders Feed</h2>
                <p class="text-sm text-gray-500">Live view of orders around your Keffi zone.</p>
            </div>
            
            <button 
                wire:click="toggleStatus"
                class="{{ $isAcceptingOrders ? 'bg-green-500 hover:bg-green-600' : 'bg-red-500 hover:bg-red-600' }} text-white font-bold py-2 px-6 rounded-full transition-colors flex items-center gap-2">
                <span class="w-3 h-3 rounded-full {{ $isAcceptingOrders ? 'bg-white animate-pulse' : 'bg-white' }}"></span>
                {{ $isAcceptingOrders ? 'Online & Searching' : 'Offline' }}
            </button>
        </div>

        <!-- Orders Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" wire:poll.3000ms="refreshOrders">
            
            @if(count($availableOrders) === 0)
                <div class="col-span-full bg-white p-12 text-center rounded-lg shadow-sm border border-gray-200">
                    <svg class="mx-auto h-16 w-16 text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h3 class="text-lg font-medium text-gray-900">No Orders Available Right Now</h3>
                    <p class="text-gray-500">
                        {{ $isAcceptingOrders ? 'We are scanning the area. New orders will appear here automatically.' : 'You are currently offline. Toggle your status to start accepting requests.' }}
                    </p>
                </div>
            @else
                
                @foreach($availableOrders as $order)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow relative">
                        
                        <!-- Live Ping Indicator -->
                        <span class="absolute top-4 right-4 flex h-3 w-3">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-3 w-3 bg-indigo-500"></span>
                        </span>

                        <div class="p-6">
                            <div class="mb-4">
                                <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Pickup</h4>
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $order->vendor->name ?? 'Suyago Vendor' }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ $order->vendor->address ?? 'Keffi Main Market' }}</p>
                            </div>
                            
                            <div class="mb-6 relative">
                                <div class="absolute left-1.5 top-0 bottom-0 w-0.5 bg-gray-200"></div>
                                <div class="pl-6 relative">
                                    <div class="absolute -left-1 top-1.5 w-3 h-3 bg-white border-2 border-indigo-500 rounded-full"></div>
                                    <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Drop-off</h4>
                                    <p class="text-sm font-medium text-gray-900 truncate">{{ $order->delivery_address }}</p>
                                    <p class="text-xs text-gray-500 truncate">Est. 3.2km total</p>
                                </div>
                            </div>
                            
                            <div class="flex items-end justify-between border-t border-gray-100 pt-4">
                                <div>
                                    <p class="text-xs text-gray-500 mb-1">Earning Potential</p>
                                    <p class="text-xl font-bold text-gray-900">₦{{ number_format($order->delivery_fee ?? 500, 2) }}</p>
                                </div>
                                <button 
                                    wire:click="acceptOrder({{ $order->id }})"
                                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg text-sm font-medium transition-colors">
                                    Accept Order
                                </button>
                            </div>
                        </div>
                        
                        <!-- Time ago bar -->
                        <div class="bg-gray-50 px-6 py-3 border-t border-gray-200 text-xs text-gray-500 flex justify-between">
                            <span>Order #SYG-{{ $order->id }}</span>
                            <span>{{ $order->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                @endforeach
            @endif

        </div>

    </div>
</div>