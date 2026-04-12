<div class="px-4 py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">CMS & Document Manager</h2>
            <p class="text-sm text-gray-500 mt-1">Manage static pages (T&Cs, Privacy) and transactional email templates.</p>
        </div>
        <div class="mt-4 sm:mt-0 flex gap-3">
            @if($activeTab === 'pages')
                <button wire:click="openPageModal()" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    + New Page
                </button>
            @else
                <button wire:click="openEmailModal()" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    + New Email Template
                </button>
            @endif
        </div>
    </div>

    <!-- Alert Messages -->
    @if (session()->has('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded shadow-sm">
            <div class="flex items-center">
                <div class="ml-3"><p class="text-sm font-medium text-green-800">{{ session('success') }}</p></div>
            </div>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded shadow-sm">
            <div class="flex items-center">
                <div class="ml-3"><p class="text-sm font-medium text-red-800">{{ session('error') }}</p></div>
            </div>
        </div>
    @endif

    <!-- Tabs -->
    <div class="mb-6 border-b border-gray-200">
        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <button wire:click="setTab('pages')" class="{{ $activeTab === 'pages' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors flex items-center">
                <svg class="mr-2 h-5 w-5 {{ $activeTab === 'pages' ? 'text-indigo-500' : 'text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                Static Pages
            </button>
            <button wire:click="setTab('emails')" class="{{ $activeTab === 'emails' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors flex items-center">
                <svg class="mr-2 h-5 w-5 {{ $activeTab === 'emails' ? 'text-indigo-500' : 'text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                Email Templates
            </button>
        </nav>
    </div>

    <!-- Data Table -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg border border-gray-200">
        @if($activeTab === 'pages')
            @if($pages->count() > 0)
                <ul class="divide-y divide-gray-200">
                    @foreach($pages as $page)
                        <li class="p-6 hover:bg-gray-50 flex items-center justify-between transition-colors">
                            <div class="flex flex-col">
                                <div class="flex items-center gap-3">
                                    <span class="text-sm font-bold text-gray-900">{{ $page->title }}</span>
                                    @if($page->is_published)
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Published</span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Draft</span>
                                    @endif
                                </div>
                                <div class="mt-1 text-xs text-gray-500 font-mono bg-gray-100 px-2 py-0.5 rounded w-max">/pages/{{ $page->slug }}</div>
                                <div class="mt-2 text-xs text-gray-400">
                                    Last edited by <span class="font-medium text-gray-600">{{ $page->lastEditedBy->name ?? 'System' }}</span> on {{ $page->updated_at->format('M j, Y g:i A') }}
                                </div>
                            </div>
                            <div class="flex flex-col items-end gap-2">
                                <button wire:click="openPageModal({{ $page->id }})" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">Edit Document</button>
                                <button wire:click="deletePage({{ $page->id }})" wire:confirm="Delete this page? This might break hardcoded links." class="text-red-600 hover:text-red-800 text-xs mt-1">Delete</button>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="py-16 px-4 text-center">
                    <p class="text-sm text-gray-500">No static pages created yet.</p>
                </div>
            @endif
        @else
            @if($emails->count() > 0)
                <ul class="divide-y divide-gray-200">
                    @foreach($emails as $email)
                        <li class="p-6 hover:bg-gray-50 flex items-center justify-between transition-colors">
                            <div class="flex flex-col">
                                <div class="flex items-center gap-3">
                                    <span class="text-sm font-bold text-gray-900">{{ $email->subject }}</span>
                                    @if($email->is_active)
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Disabled</span>
                                    @endif
                                </div>
                                <div class="mt-1 text-xs font-mono text-indigo-600 bg-indigo-50 border border-indigo-100 px-2 py-0.5 rounded w-max">Slug: {{ $email->slug }}</div>
                                @if($email->variables)
                                    <div class="mt-2 text-xs text-gray-500 flex gap-1">
                                        Vars: 
                                        @foreach($email->variables as $var)
                                            <span class="bg-gray-100 px-1 rounded text-[10px]">{{ $var }}</span>
                                        @endforeach
                                    </div>
                                @endif
                                <div class="mt-2 text-[11px] text-gray-400">
                                    Last edited by <span class="font-medium text-gray-600">{{ $email->lastEditedBy->name ?? 'System' }}</span> on {{ $email->updated_at->format('M j, Y g:i A') }}
                                </div>
                            </div>
                            <div class="flex flex-col items-end gap-2">
                                <button wire:click="openEmailModal({{ $email->id }})" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">Edit Template</button>
                                <button wire:click="deleteEmail({{ $email->id }})" wire:confirm="Delete this email template?" class="text-red-600 hover:text-red-800 text-xs mt-1">Delete</button>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="py-16 px-4 text-center">
                    <p class="text-sm text-gray-500">No email templates created yet.</p>
                </div>
            @endif
        @endif
    </div>

    <!-- CMS Page Modal -->
    @if($showPageModal)
    <div class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" wire:click="$set('showPageModal', false)"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                <form wire:submit.prevent="savePage">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modal-title">{{ $pageId ? 'Edit Page' : 'New Page' }}</h3>
                        <div class="grid grid-cols-1 gap-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Display Title</label>
                                <input type="text" wire:model="pageTitle" class="mt-1 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                @error('pageTitle') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">URL Slug (e.g. terms-and-conditions)</label>
                                <input type="text" wire:model="pageSlug" class="mt-1 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md font-mono">
                                @error('pageSlug') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Markdown / HTML Content</label>
                                <textarea wire:model="pageContent" rows="12" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border border-gray-300 rounded-md font-mono text-sm p-3"></textarea>
                                @error('pageContent') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div class="flex items-center mt-2">
                                <input id="pageIsPublished" wire:model="pageIsPublished" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                <label for="pageIsPublished" class="ml-2 block text-sm text-gray-900 font-medium">Publish instantly to front-end</label>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 sm:ml-3 sm:w-auto sm:text-sm">Save Document</button>
                        <button type="button" wire:click="$set('showPageModal', false)" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    <!-- Email Template Modal -->
    @if($showEmailModal)
    <div class="fixed z-50 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" wire:click="$set('showEmailModal', false)"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                <form wire:submit.prevent="saveEmail">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modal-title">{{ $emailId ? 'Edit Email Template' : 'New Email Template' }}</h3>
                        <div class="grid grid-cols-1 gap-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Internal Slug Key (e.g. order-confirmation)</label>
                                <input type="text" wire:model="emailSlug" class="mt-1 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md font-mono">
                                @error('emailSlug') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Email Subject</label>
                                <input type="text" wire:model="emailSubject" class="mt-1 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                @error('emailSubject') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Expected Variables (comma separated)</label>
                                <input type="text" wire:model="emailVariables" placeholder="CustomerName, OrderId, TotalAmount" class="mt-1 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                <p class="text-xs text-gray-400 mt-1">These will be parsed as <code>{variable}</code> in the template body.</p>
                                @error('emailVariables') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Raw HTML Layout / Body</label>
                                <textarea wire:model="emailHtmlBody" rows="12" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border border-gray-300 rounded-md font-mono text-sm p-3"></textarea>
                                @error('emailHtmlBody') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div class="flex items-center mt-2">
                                <input id="emailIsActive" wire:model="emailIsActive" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                <label for="emailIsActive" class="ml-2 block text-sm text-gray-900 font-medium">Template is Active</label>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 sm:ml-3 sm:w-auto sm:text-sm">Save Template</button>
                        <button type="button" wire:click="$set('showEmailModal', false)" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>