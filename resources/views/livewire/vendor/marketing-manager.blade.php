<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" wire:init="mount">
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 pb-4 border-b border-gray-200 gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900">Marketing & Reviews</h1>
            <p class="text-gray-500 mt-1 flex items-center gap-2">
                Generate promo codes to attract customers and manage your shop's public reviews.
            </p>
        </div>
        
        @if($activeTab === 'promos')
            <button wire:click="createPromo" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-amber-600 hover:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500">
                <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>
                New Promo Code
            </button>
        @endif
    </div>

    <!-- Feedback messages -->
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

    <!-- Tabs -->
    <div class="mb-6">
        <nav class="flex space-x-4 border-b border-gray-200" aria-label="Tabs">
            <button wire:click="switchTab('promos')" class="{{ $activeTab === 'promos' ? 'border-amber-500 text-amber-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Promo Codes
            </button>
            <button wire:click="switchTab('reviews')" class="{{ $activeTab === 'reviews' ? 'border-amber-500 text-amber-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Customer Reviews
            </button>
        </nav>
    </div>

    <!-- Promos Tab -->
    @if($activeTab === 'promos')
    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul role="list" class="divide-y divide-gray-200">
            @forelse($promos as $promo)
                <li>
                    <div class="px-4 py-4 flex items-center justify-between sm:px-6">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center space-x-3">
                                <span class="bg-gray-100 text-gray-800 text-xs font-bold px-2 py-1 rounded border border-gray-200 uppercase tracking-widest">
                                    {{ $promo->code }}
                                </span>
                                <p class="text-sm font-medium text-amber-600 truncate">
                                    {{ $promo->type === 'percent' ? $promo->value . '% off' : '₦' . number_format($promo->value, 2) . ' off' }}
                                </p>
                            </div>
                            <div class="mt-2 flex items-center text-sm text-gray-500 space-x-4">
                                <p>Used: {{ $promo->used_count ?? 0 }} / {{ $promo->max_uses ? $promo->max_uses : 'âˆž' }}</p>
                                <p>Expires: {{ $promo->valid_until ? $promo->valid_until->format('M d, Y') : 'Never' }}</p>
                            </div>
                        </div>
                        <div class="ml-5 flex-shrink-0 flex items-center space-x-4">
                            <!-- Toggle switch -->
                            <button 
                                wire:click="togglePromo('{{ $promo->id }}')"
                                type="button" 
                                class="{{ $promo->is_active ? 'bg-amber-600' : 'bg-gray-200' }} relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none" 
                                role="switch" 
                                aria-checked="{{ $promo->is_active ? 'true' : 'false' }}">
                                <span aria-hidden="true" class="{{ $promo->is_active ? 'translate-x-5' : 'translate-x-0' }} pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
                            </button>
                        </div>
                    </div>
                </li>
            @empty
                <li class="px-4 py-8 text-center text-gray-500 sm:px-6">
                    <svg class="mx-auto h-12 w-12 text-gray-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    No promotional codes assigned yet. Generate one to boost sales!
                </li>
            @endforelse
        </ul>
        <div class="px-4 py-3 border-t border-gray-200">
            {{ $promos->links() }}
        </div>
    </div>
    @endif

    <!-- Reviews Tab -->
    @if($activeTab === 'reviews')
    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul role="list" class="divide-y divide-gray-200">
            @forelse($reviews as $review)
                <li>
                    <div class="p-6">
                        <div class="flex space-x-3">
                            <div class="flex-shrink-0">
                                <div class="h-10 w-10 rounded-full bg-amber-100 flex items-center justify-center text-amber-600 font-bold uppercase">
                                    {{ substr($review->reviewer->full_name ?? 'User', 0, 1) }}
                                </div>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-gray-900">
                                    {{ $review->reviewer->full_name ?? 'Anonymous' }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ $review->created_at->diffForHumans() }}
                                </p>
                            </div>
                            <div class="flex items-center text-amber-400">
                                @for($i = 0; $i < $review->stars; $i++)
                                    <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                                @endfor
                                <!-- Optional empty stars for remainder can be added -->
                            </div>
                        </div>
                        <div class="mt-4">
                            <p class="text-sm text-gray-800">{{ $review->review_text ?? 'No written feedback provided.' }}</p>
                        </div>
                        
                        <!-- Vendor Response Block -->
                        @if($review->vendor_response)
                            <div class="mt-4 bg-gray-50 p-4 rounded-md border border-gray-200 text-sm text-gray-700">
                                <span class="font-bold text-gray-900 block mb-1">Your Response:</span>
                                {{ $review->vendor_response }}
                                <span class="text-xs text-gray-400 block mt-2">Posted {{ $review->vendor_responded_at->diffForHumans() }}</span>
                            </div>
                        @else
                            <div class="mt-4">
                                <button wire:click="respondToReview('{{ $review->id }}')" class="text-xs font-semibold text-amber-600 hover:text-amber-500 border border-amber-200 rounded px-3 py-1 hover:bg-amber-50 transition">
                                    Reply to Customer
                                </button>
                            </div>
                        @endif
                    </div>
                </li>
            @empty
                <li class="px-4 py-8 text-center text-gray-500 sm:px-6">
                    No reviews received out yet. Fulfilling orders successfully will bring them in!
                </li>
            @endforelse
        </ul>
        <div class="px-4 py-3 border-t border-gray-200">
            {{ $reviews->links() }}
        </div>
    </div>
    @endif

    <!-- Modal for Creating Promo Code -->
    @if($showPromoModal)
    <div class="fixed inset-0 z-10 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" wire:click="$set('showPromoModal', false)"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Generate Promo Code</h3>
                    <div class="mt-4 border-t border-gray-100 pt-4">
                        <form wire:submit.prevent="savePromo">
                            
                            <div class="grid grid-cols-1 gap-y-4 gap-x-4 sm:grid-cols-6">
                                <div class="col-span-6 flex gap-2">
                                    <div class="w-full">
                                        <label class="block text-sm font-medium text-gray-700">Code</label>
                                        <input type="text" wire:model="code" class="mt-1 shadow-sm focus:ring-amber-500 focus:border-amber-500 block w-full sm:text-sm border-gray-300 rounded-md uppercase" placeholder="e.g. SUYA10">
                                    </div>
                                    <div class="flex items-end">
                                        <button type="button" wire:click="generatePromoCode" class="mt-1 mb-px px-3 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none">
                                            Auto
                                        </button>
                                    </div>
                                </div>
                                <div class="col-span-6 text-red-500 text-xs">@error('code') {{ $message }} @enderror</div>

                                <div class="sm:col-span-3">
                                    <label class="block text-sm font-medium text-gray-700">Discount Type</label>
                                    <select wire:model="type" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-amber-500 focus:border-amber-500 sm:text-sm rounded-md">
                                        <option value="percent">Percentage (%)</option>
                                        <option value="fixed">Fixed Amount (₦)</option>
                                    </select>
                                </div>

                                <div class="sm:col-span-3">
                                    <label class="block text-sm font-medium text-gray-700">Value</label>
                                    <input type="number" step="1" wire:model="value" class="mt-1 shadow-sm focus:ring-amber-500 focus:border-amber-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                </div>
                                <div class="col-span-6 text-red-500 text-xs">@error('value') {{ $message }} @enderror</div>

                                <div class="sm:col-span-3">
                                    <label class="block text-sm font-medium text-gray-700">Min Order Request (₦)</label>
                                    <input type="number" step="0.01" wire:model="min_order_amount" class="mt-1 shadow-sm focus:ring-amber-500 focus:border-amber-500 block w-full sm:text-sm border-gray-300 rounded-md" placeholder="Optional">
                                </div>

                                <div class="sm:col-span-3">
                                    <label class="block text-sm font-medium text-gray-700">Max Usage Limit</label>
                                    <input type="number" step="1" wire:model="max_uses" class="mt-1 shadow-sm focus:ring-amber-500 focus:border-amber-500 block w-full sm:text-sm border-gray-300 rounded-md" placeholder="Unlimited">
                                </div>

                                <div class="sm:col-span-6">
                                    <label class="block text-sm font-medium text-gray-700">Expiration Date</label>
                                    <input type="date" wire:model="valid_until" class="mt-1 shadow-sm focus:ring-amber-500 focus:border-amber-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                    <p class="text-xs text-gray-500 mt-1">Leave empty to never expire automatically.</p>
                                </div>
                            </div>
                            
                            <div class="mt-5 sm:mt-6 sm:grid sm:grid-cols-2 sm:gap-3 sm:grid-flow-row-dense pt-4 border-t border-gray-100">
                                <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-amber-600 text-base font-medium text-white hover:bg-amber-700 focus:outline-none sm:col-start-2 sm:text-sm">
                                    Save Promo
                                </button>
                                <button type="button" wire:click="$set('showPromoModal', false)" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:col-start-1 sm:text-sm">
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Modal for Review Response -->
    @if($showReviewModal)
    <div class="fixed inset-0 z-10 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" wire:click="$set('showReviewModal', false)"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Reply to Customer Review</h3>
                    <div class="mt-4 border-t border-gray-100 pt-4">
                        <form wire:submit.prevent="saveReviewResponse">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Public Response</label>
                                <div class="mt-1">
                                    <textarea wire:model="vendorResponse" rows="4" class="shadow-sm focus:ring-amber-500 focus:border-amber-500 block w-full sm:text-sm border border-gray-300 rounded-md" placeholder="Thank you for the feedback..."></textarea>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">This reply will be visible to everyone on your shop page.</p>
                                @error('vendorResponse') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="mt-5 sm:mt-6 sm:grid sm:grid-cols-2 sm:gap-3 sm:grid-flow-row-dense pt-4">
                                <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-amber-600 text-base font-medium text-white hover:bg-amber-700 focus:outline-none sm:col-start-2 sm:text-sm">
                                    Publish Reply
                                </button>
                                <button type="button" wire:click="$set('showReviewModal', false)" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:col-start-1 sm:text-sm">
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>