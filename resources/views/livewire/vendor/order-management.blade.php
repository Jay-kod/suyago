<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" wire:poll.30s>
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 pb-4 border-b border-gray-200 gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900">Live Order Management</h1>
            <p class="text-gray-500 mt-1 flex items-center gap-2">
                Manage incoming orders and update their statuses in real-time.
            </p>
        </div>
        
        <div class="flex gap-2">
            <button wire:click="$set('filter', 'all')" class="px-3 py-1 text-sm rounded-full {{ $filter === 'all' ? 'bg-amber-600 text-white' : 'bg-gray-100 text-gray-700' }}">All</button>
            <button wire:click="$set('filter', 'pending')" class="px-3 py-1 text-sm rounded-full {{ $filter === 'pending' ? 'bg-amber-600 text-white' : 'bg-gray-100 text-gray-700' }}">Pending</button>
            <button wire:click="$set('filter', 'active')" class="px-3 py-1 text-sm rounded-full {{ $filter === 'active' ? 'bg-amber-600 text-white' : 'bg-gray-100 text-gray-700' }}">Active</button>
            <button wire:click="$set('filter', 'completed')" class="px-3 py-1 text-sm rounded-full {{ $filter === 'completed' ? 'bg-amber-600 text-white' : 'bg-gray-100 text-gray-700' }}">Completed</button>
        </div>
    </div>

    @if(session('message'))
        <div class="mb-4 bg-green-50 border-l-4 border-green-500 p-4">
            <p class="text-sm text-green-700">{{ session('message') }}</p>
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 bg-red-50 border-l-4 border-red-500 p-4">
            <p class="text-sm text-red-700">{{ session('error') }}</p>
        </div>
    @endif

    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul role="list" class="divide-y divide-gray-200">
            @forelse($orders as $order)
                <li>
                    <div class="px-4 py-4 sm:px-6">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-amber-600 truncate">
                                Order #{{ $order->reference }}
                            </p>
                            <div class="ml-2 flex-shrink-0 flex">
                                <p class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if(in_array($order->status, ['pending', 'paid'])) bg-yellow-100 text-yellow-800 
                                    @elseif($order->status === 'preparing') bg-blue-100 text-blue-800 
                                    @elseif($order->status === 'ready_for_pickup') bg-green-100 text-green-800 
                                    @elseif($order->status === 'cancelled') bg-red-100 text-red-800 
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                </p>
                            </div>
                        </div>
                        <div class="mt-2 sm:flex sm:justify-between">
                            <div class="sm:flex">
                                <p class="flex items-center text-sm text-gray-500">
                                    Items: {{ $order->items->sum('quantity') }} | Total: ₦{{ number_format($order->total_amount, 2) }}
                                </p>
                            </div>
                            <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0 gap-3">
                                <p>
                                    Ordered {{ $order->created_at->diffForHumans() }}
                                </p>
                                
                                <div class="flex gap-2">
                                    @if(in_array($order->status, ['pending', 'paid']))
                                        <button wire:click="acceptOrder({{ $order->id }})" class="bg-green-600 text-white px-3 py-1 rounded text-xs hover:bg-green-700">Accept</button>
                                        <button wire:click="rejectOrder({{ $order->id }})" class="bg-red-600 text-white px-3 py-1 rounded text-xs hover:bg-red-700">Reject</button>
                                    @elseif($order->status === 'preparing')
                                        <button wire:click="markReady({{ $order->id }})" class="bg-blue-600 text-white px-3 py-1 rounded text-xs hover:bg-blue-700">Mark Ready</button>
                                    @endif
                                    <button class="bg-gray-100 text-gray-700 border border-gray-300 px-3 py-1 rounded text-xs hover:bg-gray-200">View Details</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
            @empty
                <li class="px-4 py-8 sm:px-6 text-center text-gray-500">
                    No orders found matching this status.
                </li>
            @endforelse
        </ul>
        <div class="p-4 border-t border-gray-200">
            {{ $orders->links() }}
        </div>
    </div>
</div>
