<div class="px-4 py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">Live Order Monitor</h2>
            <p class="text-sm text-gray-500 mt-1">Real-time oversight of all active deliveries on the platform.</p>
        </div>
        <div class="mt-4 sm:mt-0 flex gap-2 items-center">
            
            <span class="inline-flex rounded-md shadow-sm isolate">
                <button type="button" wire:click="$set('viewMode', 'list')" class="relative inline-flex items-center px-4 py-2 rounded-l-md border border-gray-300 {{ $viewMode === 'list' ? 'bg-indigo-600 text-white border-transparent' : 'bg-white text-gray-700 hover:bg-gray-50' }} text-sm font-medium focus:z-10 focus:outline-none">
                    <svg class="h-5 w-5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                    List
                </button>
                <button type="button" wire:click="$set('viewMode', 'map')" class="relative -ml-px inline-flex items-center px-4 py-2 rounded-r-md border border-gray-300 {{ $viewMode === 'map' ? 'bg-indigo-600 text-white border-transparent' : 'bg-white text-gray-700 hover:bg-gray-50' }} text-sm font-medium focus:z-10 focus:outline-none">
                    <svg class="h-5 w-5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7l5.447-2.724A1 1 0 0116 5.618v10.764a1 1 0 01-1.447.894L9 20z"></path></svg>
                    Map Map
                </button>
            </span>
            <div wire:loading wire:target="viewMode">
                <svg class="animate-spin h-5 w-5 text-indigo-500" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none" class="opacity-25"></circle><path fill="currentColor" d="M4 12a8 8 0 018-8v8H4z" class="opacity-75"></path></svg>
            </div>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="mb-4 bg-green-50 border-l-4 border-green-400 p-4">
            <div class="flex">
                <div class="ml-3"><p class="text-sm text-green-700">{{ session('message') }}</p></div>
            </div>
        </div>
    @endif

    <!-- Filtering & Controls -->
    <div class="bg-white p-4 shadow sm:rounded-lg mb-6 border border-gray-200">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="md:col-span-2">
                <label for="search" class="sr-only">Search</label>
                <div class="relative rounded-md shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" wire:model.live.debounce.300ms="search" id="search" class="focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md" placeholder="Search SYG- ID, Vendor, Rider...">
                </div>
            </div>
            
            <div>
                <select wire:model.live="filterStatus" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                    <option value="all">All Active Statuses</option>
                    <option value="pending">Pending Acceptance</option>
                    <option value="preparing">Vendor Preparing</option>
                    <option value="ready_for_pickup">Ready for Pickup</option>
                    <option value="assigned">Rider Assigned</option>
                    <option value="at_vendor">Rider at Vendor</option>
                    <option value="picked_up">Out for Delivery</option>
                </select>
            </div>
            
            <div class="flex items-center text-sm text-gray-500 justify-end md:justify-start">
               <span class="flex h-3 w-3 relative mr-2">
                 <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                 <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
               </span>
               Auto-updating (3s)
            </div>
        </div>
    </div>

    <!-- Dynamic View Presentation -->
    @if($viewMode === 'list')
        <div wire:poll.3000ms class="bg-white shadow overflow-hidden sm:rounded-md border border-gray-200">
            @if($activeOrders->count() > 0)
                <ul role="list" class="divide-y divide-gray-200">
                    @foreach($activeOrders as $order)
                        <li>
                            <div class="px-4 py-4 flex items-center justify-between sm:px-6 hover:bg-gray-50 transition-colors">
                                <div class="flex-1 min-w-0 pr-4">
                                    <div class="flex items-center justify-between">
                                        <p class="text-sm font-medium text-indigo-600 truncate">
                                            #SYG-{{ $order->id }} &bull; <span class="text-gray-900">{{ $order->vendor->name ?? 'Vendor' }}</span>
                                        </p>
                                        <div class="ml-2 flex-shrink-0 flex">
                                            @php
                                                $statusColor = match($order->status) {
                                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                                    'preparing' => 'bg-orange-100 text-orange-800',
                                                    'ready_for_pickup' => 'bg-blue-100 text-blue-800',
                                                    'picked_up' => 'bg-indigo-100 text-indigo-800',
                                                    default => 'bg-gray-100 text-gray-800'
                                                };
                                            @endphp
                                            <p class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full uppercase tracking-wider {{ $statusColor }}">
                                                {{ str_replace('_', ' ', $order->status) }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="mt-2 sm:flex sm:justify-between">
                                        <div class="sm:flex text-sm text-gray-500 gap-6">
                                            <p class="flex items-center">
                                                <svg class="flex-shrink-0 mr-1.5 h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                                ₦{{ number_format($order->total_amount ?? 0, 2) }}
                                            </p>
                                            <p class="flex items-center mt-2 sm:mt-0">
                                                <svg class="flex-shrink-0 mr-1.5 h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                                Rider: {{ $order->rider->name ?? 'Unassigned' }}
                                            </p>
                                            <p class="flex items-center mt-2 sm:mt-0">
                                                <svg class="flex-shrink-0 mr-1.5 h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                                <span class="truncate max-w-[150px] inline-block">{{ $order->delivery_address }}</span>
                                            </p>
                                        </div>
                                        <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                                            <svg class="flex-shrink-0 mr-1.5 h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            <p>Placed <time datetime="{{ $order->created_at }}">{{ $order->created_at->diffForHumans() }}</time></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="ml-4 flex-shrink-0 flex gap-2">
                                     <button type="button" class="bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus:outline-none">
                                        Monitor
                                    </button>
                                    <button type="button" wire:click="cancelOrder({{ $order->id }})" wire:confirm="Are you sure you want to FORCE CANCEL this active order?" class="bg-white rounded-md font-medium text-red-600 hover:text-red-500 focus:outline-none ml-2">
                                        Force Cancel
                                    </button>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="px-4 py-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                    </svg>
                    <h3 class="text-sm font-medium text-gray-900">No active orders</h3>
                    <p class="mt-1 text-sm text-gray-500">There are currently no live orders matching your criteria.</p>
                </div>
            @endif
        </div>
    @else
        <!-- Map View Mock -->
        <div class="bg-white shadow overflow-hidden sm:rounded-lg border border-gray-200">
            <div class="h-[600px] bg-slate-100 flex flex-col items-center justify-center relative overflow-hidden">
                <!-- Map Background pattern -->
                <svg class="absolute inset-0 w-full h-full text-slate-200 opacity-50" fill="none">
                    <defs><pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M 40 0 L 0 0 0 40" fill="none" stroke="currentColor" stroke-width="1"></path></pattern></defs>
                    <rect width="100%" height="100%" fill="url(#grid)"></rect>
                </svg>

                <div class="relative z-10 flex flex-col items-center">
                    <svg class="h-16 w-16 text-indigo-500 animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <h3 class="mt-4 text-lg font-medium text-gray-900">Live Global Map Module</h3>
                    <p class="mt-2 text-sm text-gray-500 max-w-md text-center">Google Maps / Leaflet integration block. This view will plot {{ $activeOrders->count() }} active orders with pins connecting riders to vendors to customers.</p>
                </div>
            </div>
        </div>
    @endif
</div>