<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 pb-4 border-b border-gray-200 gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900">Menu & Inventory Manager</h1>
            <p class="text-gray-500 mt-1 flex items-center gap-2">
                Create, edit, and organize your shop's menu offerings.
            </p>
        </div>
        
        <button wire:click="$set('showModal', true)" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-amber-600 hover:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500">
            <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
            </svg>
            Add Menu Item
        </button>
    </div>

    @if(session('message'))
        <div class="mb-4 bg-green-50 border-l-4 border-green-500 p-4">
            <p class="text-sm border-green-700">{{ session('message') }}</p>
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 bg-red-50 border-l-4 border-red-500 p-4">
            <p class="text-sm border-red-700">{{ session('error') }}</p>
        </div>
    @endif

    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul role="list" class="divide-y divide-gray-200">
            @forelse($menuItems as $item)
                <li>
                    <div class="px-4 py-4 sm:px-6 flex items-center">
                        <div class="min-w-0 flex-1 sm:flex sm:items-center sm:justify-between">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    @if($item->image)
                                        <img class="h-16 w-16 rounded-md object-cover" src="{{ $item->image }}" alt="{{ $item->name }}">
                                    @else
                                        <div class="h-16 w-16 rounded-md bg-gray-200 flex items-center justify-center text-gray-500">
                                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-amber-600 truncate">{{ $item->name }}</p>
                                    <div class="mt-1 flex flex-col sm:flex-row sm:flex-wrap sm:mt-0 sm:space-x-6">
                                        <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                                            <span class="mr-2">₦{{ number_format($item->price) }}</span>
                                            •
                                            <span class="mx-2">{{ $item->category->name ?? 'Uncategorized' }}</span>
                                        </div>
                                    </div>
                                    <div class="text-xs text-gray-500 mt-1 max-w-sm truncate">{{ $item->description }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="ml-5 flex-shrink-0 flex items-center gap-4">
                            <!-- Toggle Stock Switch -->
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-gray-500 font-medium">In Stock</span>
                                <button 
                                    wire:click="toggleAvailability({{ $item->id }})"
                                    type="button" 
                                    class="{{ $item->is_available ? 'bg-amber-600' : 'bg-gray-200' }} relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none" 
                                    role="switch" 
                                    aria-checked="{{ $item->is_available ? 'true' : 'false' }}">
                                    <span aria-hidden="true" class="{{ $item->is_available ? 'translate-x-5' : 'translate-x-0' }} pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
                                </button>
                            </div>

                            <button wire:click="editItem({{ $item->id }})" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">Edit</button>
                            <button wire:click="deleteItem({{ $item->id }})" class="text-red-600 hover:text-red-900 text-sm font-medium" wire:confirm="Are you sure you want to delete this menu item?">Delete</button>
                        </div>
                    </div>
                </li>
            @empty
                <li class="px-4 py-12 sm:px-6 text-center text-gray-500">
                    <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    <h3 class="text-lg font-medium text-gray-900 mb-1">No Menu Items Found</h3>
                    <p class="text-sm">Get started by creating your first product.</p>
                </li>
            @endforelse
        </ul>
    </div>

    <!-- Modal for Create/Edit -->
    @if($showModal)
    <div class="fixed inset-0 z-10 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" wire:click="$set('showModal', false)"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                        {{ $itemId ? 'Edit Menu Item' : 'Add Menu Item' }}
                    </h3>
                    <div class="mt-4 border-t border-gray-100 pt-4">
                        
                        <form wire:submit.prevent="saveItem">
                            
                            <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                                <div class="sm:col-span-6">
                                    <label class="block text-sm font-medium text-gray-700">Name</label>
                                    <div class="mt-1">
                                        <input type="text" wire:model="name" class="shadow-sm focus:ring-amber-500 focus:border-amber-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                    </div>
                                    @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>

                                <div class="sm:col-span-3">
                                    <label class="block text-sm font-medium text-gray-700">Price (₦)</label>
                                    <div class="mt-1">
                                        <input type="number" step="0.01" wire:model="price" class="shadow-sm focus:ring-amber-500 focus:border-amber-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                    </div>
                                    @error('price') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>

                                <div class="sm:col-span-3">
                                    <label class="block text-sm font-medium text-gray-700">Category</label>
                                    <div class="mt-1">
                                        <select wire:model="category_id" class="shadow-sm focus:ring-amber-500 focus:border-amber-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                            <option value="">Select a category</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('category_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>

                                <div class="sm:col-span-6">
                                    <label class="block text-sm font-medium text-gray-700">Description</label>
                                    <div class="mt-1">
                                        <textarea wire:model="description" rows="3" class="shadow-sm focus:ring-amber-500 focus:border-amber-500 block w-full sm:text-sm border border-gray-300 rounded-md"></textarea>
                                    </div>
                                </div>
                                
                                <div class="sm:col-span-6">
                                    <label class="block text-sm font-medium text-gray-700">Item Image</label>
                                    <div class="mt-1 flex items-center gap-4">
                                        @if ($image)
                                            <img src="{{ $image->temporaryUrl() }}" class="h-16 w-16 object-cover rounded-md" alt="Preview">
                                        @elseif($existingImage)
                                            <img src="{{ $existingImage }}" class="h-16 w-16 object-cover rounded-md" alt="Current Image">
                                        @endif
                                        <input type="file" wire:model="image" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100">
                                    </div>
                                    @error('image') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                    <p class="text-xs text-gray-500 mt-1">Image will be optimized via Cloudinary.</p>
                                </div>
                                
                                <div class="sm:col-span-6 border-t border-gray-200 pt-4 flex gap-4 items-center">
                                    <div class="flex items-center h-5">
                                        <input wire:model="is_available" type="checkbox" class="focus:ring-amber-500 h-4 w-4 text-amber-600 border-gray-300 rounded">
                                    </div>
                                    <div class="text-sm">
                                        <label class="font-medium text-gray-700">Product is available for purchase</label>
                                        <p class="text-gray-500">Uncheck this to mark the item as out of stock instantly.</p>
                                    </div>
                                </div>

                            </div>
                            
                            <div class="mt-5 sm:mt-6 sm:grid sm:grid-cols-2 sm:gap-3 sm:grid-flow-row-dense">
                                <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-amber-600 text-base font-medium text-white hover:bg-amber-700 focus:outline-none sm:col-start-2 sm:text-sm">
                                    Save
                                </button>
                                <button type="button" wire:click="$set('showModal', false)" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:col-start-1 sm:text-sm">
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