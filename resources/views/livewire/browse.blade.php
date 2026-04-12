<div>
    <div class="bg-amber-600 pb-16 pt-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-extrabold text-white">Find Your Next Meal</h1>
            <p class="mt-2 text-xl text-amber-100">Explore the best food Keffi has to offer.</p>

            <div class="mt-8 flex rounded-md shadow-sm xl:w-2/3">
                <input wire:model.live.debounce.300ms="search" type="text" name="search" id="search" class="focus:ring-amber-500 focus:border-amber-500 flex-1 block w-full rounded-none rounded-l-md sm:text-sm border-gray-300 py-3 px-4" placeholder="Search for shops, dishes, or categories...">
                <button type="button" class="-ml-px relative inline-flex items-center space-x-2 px-4 py-2 border border-transparent text-sm font-medium rounded-r-md text-white bg-amber-800 hover:bg-amber-900 focus:outline-none focus:ring-1 focus:ring-amber-500 focus:border-amber-500">
                    <svg class="h-5 w-5 text-amber-100" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                    </svg>
                    <span>Search</span>
                </button>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 pb-4 border-b border-gray-200">
            <!-- Categories Filter -->
            <div class="flex overflow-x-auto pb-4 md:pb-0 hide-scrollbar space-x-2">
                <button wire:click="$set('category', '')" class="{{ $category === '' ? 'bg-amber-100 text-amber-800' : 'bg-gray-100 text-gray-800 hover:bg-amber-50 hover:text-amber-700' }} px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition">
                    All Categories
                </button>
                @foreach($categories as $cat)
                <button wire:click="$set('category', '{{ $cat->slug }}')" class="{{ $category === $cat->slug ? 'bg-amber-100 text-amber-800' : 'bg-gray-100 text-gray-800 hover:bg-amber-50 hover:text-amber-700' }} px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition">
                    {{ $cat->name }}
                </button>
                @endforeach
            </div>

            <!-- Sorting -->
            <div class="mt-4 md:mt-0 ml-0 md:ml-4 self-start md:self-auto flex items-center">
                <label for="sort" class="sr-only">Sort by</label>
                <select wire:model.live="sort" id="sort" name="sort" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-amber-500 focus:border-amber-500 sm:text-sm rounded-md">
                    <option value="rating">Top Rated</option>
                    <option value="newest">Newest Additions</option>
                </select>
            </div>
        </div>

        <!-- Loading Indicator -->
        <div wire:loading class="w-full text-center py-12">
            <div class="inline-flex items-center">
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-amber-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Looking for deliciousness...
            </div>
        </div>

        <!-- Shop Grid -->
        <div wire:loading.remove>
            @if($shops->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($shops as $shop)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition">
                        <div class="h-48 bg-gray-200 relative">
                            @if($shop->banner_image)
                                <img src="{{ $shop->banner_image }}" alt="{{ $shop->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-amber-50 text-amber-300">
                                    <svg class="h-12 w-12" fill="currentColor" viewBox="0 0 24 24"><path d="M20 9.557V3h-2v2H6V3H4v6.557C2.81 10.25 2 11.525 2 13v4h20v-4c0-1.475-.81-2.75-2-3.443zM18 7H6v-2h12v2zm-6 8a2 2 0 110-4 2 2 0 010 4z"/></svg>
                                </div>
                            @endif
                            @if($shop->is_open)
                                <span class="absolute top-2 right-2 bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Open</span>
                            @else
                                <span class="absolute top-2 right-2 bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Closed</span>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="text-lg font-bold text-gray-900"><a href="{{ route('shop.show', $shop) }}" class="hover:text-amber-600">{{ $shop->name }}</a></h3>
                            <p class="text-sm text-gray-500 mt-1 line-clamp-2">{{ $shop->description }}</p>
                            <div class="mt-4 flex items-center justify-between text-sm">
                                <div class="flex items-center text-amber-500">
                                    <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <span class="ml-1 font-medium text-gray-700">{{ number_format($shop->average_rating, 1) }}</span>
                                    <span class="ml-1 text-gray-400">({{ $shop->rating_count }}+)</span>
                                </div>
                                <div class="text-gray-500 flex items-center">
                                    <svg class="h-4 w-4 mr-1 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    {{ $shop->delivery_time_estimate }} min
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $shops->links() }}
                </div>
            @else
                <div class="text-center py-12 bg-white rounded-lg border border-gray-200">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No shops found</h3>
                    <p class="mt-1 text-sm text-gray-500">We couldn't find any shops matching your search. Try adjusting your filters.</p>
                </div>
            @endif
        </div>
    </div>
</div>
