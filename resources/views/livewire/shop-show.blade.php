<div>
    <!-- Shop Banner -->
    <div class="h-64 md:h-80 w-full relative bg-gray-900">
        @if($shop->banner_image)
            <img src="{{ $shop->banner_image }}" alt="{{ $shop->name }}" class="w-full h-full object-cover opacity-60">
        @else
            <div class="w-full h-full bg-amber-900 opacity-80"></div>
        @endif
        
        <div class="absolute inset-0 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col justify-end pb-8">
            <div class="flex items-center gap-4">
                <div class="h-24 w-24 rounded-full border-4 border-white bg-white overflow-hidden flex-shrink-0 shadow-lg relative">
                    @if($shop->logo)
                        <img src="{{ $shop->logo }}" alt="{{ $shop->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-amber-100 flex items-center justify-center text-amber-500 font-bold text-2xl">
                            {{ substr($shop->name, 0, 1) }}
                        </div>
                    @endif
                </div>
                <div>
                    <h1 class="text-3xl font-extrabold text-white">{{ $shop->name }}</h1>
                    <div class="mt-1 flex items-center text-sm text-gray-200 gap-4">
                        <span class="flex items-center">
                            <svg class="h-4 w-4 text-amber-400 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            {{ number_format($shop->average_rating, 1) }} ({{ $shop->rating_count }}+ reviews)
                        </span>
                        <span>â€¢</span>
                        <span>{{ $shop->delivery_time_estimate }} min</span>
                        <span>â€¢</span>
                        <span class="{{ $shop->is_open ? 'text-green-400' : 'text-red-400' }} font-semibold">
                            {{ $shop->is_open ? 'Open Now' : 'Closed' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col md:flex-row gap-8 relative">
        <!-- Menu Categories / Filters -->
        <div class="w-full md:w-1/4 hidden md:block">
            <div class="sticky top-24 bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                <h3 class="font-bold text-gray-900 mb-4 whitespace-nowrap">About This Shop</h3>
                <p class="text-sm text-gray-600 mb-4">{{ $shop->description }}</p>
                <div class="border-t border-gray-100 pt-4">
                    <p class="text-sm text-gray-500 flex items-start gap-2 mb-2">
                        <svg class="h-5 w-5 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        {{ $shop->address }}
                    </p>
                    <p class="text-sm text-gray-500 flex items-center gap-2">
                         <svg class="h-5 w-5 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>
                        Min. Order: â‚¦{{ number_format($shop->minimum_order_amount) }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Menu Items Grid -->
        <div class="w-full md:w-3/4">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Menu</h2>
            
            @if($shop->menuItems->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-6">
                    @foreach($shop->menuItems as $item)
                        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col sm:flex-row h-full">
                            <div class="p-4 flex-1 flex flex-col justify-between">
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900">{{ $item->name }}</h3>
                                    <p class="mt-1 text-sm text-gray-500 line-clamp-2">{{ $item->description }}</p>
                                </div>
                                <div class="mt-4 flex items-center justify-between">
                                    <span class="text-lg font-semibold text-gray-900">â‚¦{{ number_format($item->price) }}</span>
                                    
                                    <button wire:click="addToCart('{{ $item->id }}')" 
                                            class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-full shadow-sm text-white bg-amber-600 hover:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500 {{ !$shop->is_open ? 'opacity-50 cursor-not-allowed' : '' }}"
                                            {{ !$shop->is_open ? 'disabled' : '' }}>
                                        <svg class="-ml-0.5 mr-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                                        Add
                                    </button>
                                </div>
                            </div>
                            @if($item->image_url)
                                <div class="w-full sm:w-1/3 h-32 sm:h-auto border-l border-gray-100 flex-shrink-0">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No menu items found</h3>
                    <p class="mt-1 text-sm text-gray-500">This shop hasn't added any menu items yet.</p>
                </div>
            @endif
        </div>
    </div>
</div>
