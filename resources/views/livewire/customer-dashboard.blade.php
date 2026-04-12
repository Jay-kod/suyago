<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 pb-4 border-b border-gray-200">
        <h1 class="text-3xl font-extrabold text-gray-900">My Dashboard</h1>
        <div class="flex items-center gap-4 text-sm font-medium text-gray-500 hidden md:flex">
            Welcome back, {{ auth()->user()->first_name }}
            <a href="{{ route('profile.edit') }}" class="text-amber-600 hover:underline inline-flex items-center gap-1">Update Profile</a>
        </div>
    </div>

    <!-- Active Orders Section -->
    <div class="mb-12">
        <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
            <svg class="h-6 w-6 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            Active Orders ({{ $activeOrders->count() }})
        </h2>

        @if($activeOrders->isEmpty())
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8 text-center">
                <p class="text-gray-500 mb-4">You have no active orders in transit.</p>
                <a href="{{ route('browse') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-amber-600 hover:bg-amber-700">Find something to eat</a>
            </div>
        @else
            <div class="grid gap-6 grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
                @foreach($activeOrders as $order)
                    <a href="{{ route('order.track', $order->reference) }}" class="block bg-white rounded-lg shadow-sm border border-gray-200 hover:shadow-md transition group overflow-hidden">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wide">ORDER #{{ $order->reference }}</p>
                                    <h3 class="text-lg font-bold text-gray-900 mt-1 line-clamp-1">{{ $order->shop->name ?? 'Suya Vendor' }}</h3>
                                </div>
                                <span class="bg-amber-100 text-amber-800 text-xs px-2 py-1 rounded-full font-semibold">{{ str_replace('_', ' ', Str::title($order->status)) }}</span>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-500">{{ $order->items->sum('quantity') }} items</span>
                                <span class="font-bold text-gray-900">â‚¦{{ number_format($order->total_amount) }}</span>
                            </div>
                            <div class="mt-4 pt-4 border-t border-gray-100 text-amber-600 text-sm font-medium group-hover:text-amber-700 flex items-center justify-end">
                                Track Delivery
                                <svg class="ml-1 h-4 w-4 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Order History Section -->
    <div>
        <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
            <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
            Order History
        </h2>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            @if($pastOrders->isEmpty())
                <div class="p-8 text-center text-gray-500">No past orders to display.</div>
            @else
                <ul role="list" class="divide-y divide-gray-200">
                    @foreach($pastOrders as $order)
                        <li>
                            <a href="{{ route('order.track', $order->reference) }}" class="block hover:bg-gray-50 transition p-4 sm:px-6">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-4 min-w-0">
                                        <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 flex-shrink-0">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-sm font-medium text-gray-900 truncate">#{{ $order->reference }} &mdash; {{ $order->shop->name ?? 'Shop' }}</p>
                                            <p class="text-xs text-gray-500 truncate mt-1">Placed {{ $order->created_at->format('M j, Y') }}</p>
                                        </div>
                                    </div>
                                    <div class="ml-4 flex-shrink-0 flex items-center gap-4">
                                        <span class="text-sm font-semibold text-gray-900 hidden sm:block">â‚¦{{ number_format($order->total_amount) }}</span>
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                        <svg class="h-5 w-5 text-gray-400 hidden sm:block" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                                    </div>
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>
                <div class="bg-gray-50 px-4 py-3 border-t border-gray-200 sm:px-6">
                    {{ $pastOrders->links() }}
                </div>
            @endif
        </div>
    </div>
</div>