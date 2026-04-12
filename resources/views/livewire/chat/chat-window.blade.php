<div class="flex flex-col h-[600px] max-h-screen bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden" wire:poll.3s>
    <!-- Header -->
    <div class="px-6 py-4 bg-orange-600 text-white flex justify-between items-center shadow-md z-10">
        <div>
            <h3 class="font-bold text-lg leading-tight">
                @if($conversation->type === 'delivery')
                    Order #{{ $conversation->reference_id }} Chat
                @else
                    Dispute #{{ $conversation->reference_id }} Resolution
                @endif
            </h3>
            <p class="text-xs text-orange-200 opacity-90">
                @if($conversation->status === 'open')
                    <span class="inline-block w-2 h-2 rounded-full bg-green-400 mr-1 animate-pulse"></span> Active
                @else
                    <span class="inline-block w-2 h-2 rounded-full bg-red-400 mr-1"></span> Closed
                @endif
            </p>
        </div>
        <div class="text-sm font-semibold bg-white/20 px-3 py-1 rounded-full">
            {{ ucfirst($conversation->type) }}
        </div>
    </div>

    <!-- Messages Area -->
    <div class="flex-1 p-6 overflow-y-auto bg-gray-50 flex flex-col gap-4 relative" id="chatMessages" x-data x-init="$refs.chatMessages.scrollTop = $refs.chatMessages.scrollHeight">
        @forelse($messages as $message)
            @php
                $isOwn = $message->sender_id === auth()->id();
            @endphp
            <div class="flex {{ $isOwn ? 'justify-end' : 'justify-start' }} w-full animate-fade-in-up">
                <div class="max-w-[75%] rounded-2xl p-4 {{ $isOwn ? 'bg-orange-500 text-white rounded-tr-sm shadow-orange-500/20' : 'bg-white text-gray-800 rounded-tl-sm border border-gray-100 shadow-sm' }} shadow-md hover:shadow-lg transition-shadow duration-200">
                    <!-- Sender Name -->
                    @if(!$isOwn)
                        <div class="text-xs font-bold {{ $isOwn ? 'text-orange-100' : 'text-orange-600' }} mb-1">
                            {{ $message->sender->name }}
                            @if($message->sender->hasRole('admin') || $message->sender->hasRole('super-admin'))
                                <span class="bg-red-100 text-red-700 px-1.5 py-0.5 rounded text-[10px] ml-1">Admin</span>
                            @endif
                        </div>
                    @endif

                    <!-- Message Body -->
                    <p class="text-sm leading-relaxed whitespace-pre-wrap break-words">{{ $message->message_text }}</p>

                    <!-- Attachment -->
                    @if($message->file_path)
                        <div class="mt-3 overflow-hidden rounded-lg border {{ $isOwn ? 'border-orange-400/50' : 'border-gray-200' }}">
                            @if(str_starts_with($message->file_type, 'image/'))
                                <a href="{{ Storage::url($message->file_path) }}" target="_blank" class="block group relative">
                                    <img src="{{ Storage::url($message->file_path) }}" alt="Attachment" class="max-w-full h-auto max-h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-colors flex items-center justify-center">
                                        <svg class="w-6 h-6 text-white opacity-0 group-hover:opacity-100 transition-opacity drop-shadow-md" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                                    </div>
                                </a>
                            @else
                                <a href="{{ Storage::url($message->file_path) }}" target="_blank" class="flex items-center gap-2 p-3 hover:bg-black/5 transition-colors {{ $isOwn ? 'text-white hover:bg-orange-600' : 'text-orange-600 hover:bg-orange-50' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20 5"></path></svg>
                                    <span class="text-xs font-medium truncate flex-1 underline underline-offset-2">Download File</span>
                                </a>
                            @endif
                        </div>
                    @endif

                    <!-- Meta (Time & Status) -->
                    <div class="text-[10px] {{ $isOwn ? 'text-orange-200' : 'text-gray-400' }} mt-2 flex items-center justify-end gap-1 font-medium">
                        {{ $message->created_at->format('H:i') }}
                        @if($isOwn)
                            <span class="ml-1">
                                @if($message->is_read)
                                    <svg class="w-3.5 h-3.5 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7M5 13l4 4L19 7"></path></svg>
                                @else
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                @endif
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="flex-1 flex flex-col items-center justify-center text-gray-400 h-full pt-10">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-3">
                    <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                </div>
                <p class="font-medium text-sm">No messages yet.</p>
                <p class="text-xs mt-1 text-center max-w-xs">Start the conversation by sending a message below.</p>
            </div>
        @endforelse
    </div>

    <!-- Input Area -->
    @if($conversation->status === 'open')
        <div class="bg-white px-6 py-4 border-t border-gray-200 z-10 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
            <form wire:submit.prevent="sendMessage" class="flex flex-col gap-3">
                
                @if($attachment)
                    <div class="flex items-center gap-2 p-2 bg-orange-50 text-orange-700 text-sm rounded-lg border border-orange-100 animate-fade-in">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20 5"></path></svg>
                        <span class="truncate max-w-[200px] font-medium">{{ $attachment->getClientOriginalName() }}</span>
                        <button type="button" wire:click="$set('attachment', null)" class="ml-auto text-orange-400 hover:text-red-500 bg-white rounded-full p-0.5 shadow-sm hover:shadow transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                @endif
                
                <div class="flex items-center gap-3">
                    <label class="cursor-pointer text-gray-400 hover:text-orange-500 transition-colors p-2 bg-gray-50 rounded-full border border-transparent hover:border-orange-200 hover:bg-orange-50">
                        <input type="file" wire:model="attachment" class="hidden">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20 5"></path>
                        </svg>
                    </label>
                    <input 
                        wire:model.defer="messageText" 
                        type="text" 
                        class="flex-1 rounded-full border-gray-300 focus:border-orange-500 focus:ring focus:ring-orange-200 focus:ring-opacity-50 shadow-sm text-sm px-5 py-2.5 transition-shadow bg-gray-50 focus:bg-white" 
                        placeholder="Type your message..."
                    >
                    <button type="submit" 
                            class="bg-orange-600 hover:bg-orange-700 text-white rounded-full p-3 transition-transform hover:scale-105 active:scale-95 shadow-md flex items-center justify-center focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 disabled:opacity-50 disabled:cursor-not-allowed"
                            wire:loading.attr="disabled">
                        <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                        <span class="sr-only">Send</span>
                    </button>
                </div>
                @error('messageText') <span class="text-red-500 text-xs ml-12 font-medium">{{ $message }}</span> @enderror
                @error('attachment') <span class="text-red-500 text-xs ml-12 font-medium">{{ $message }}</span> @enderror
            </form>
        </div>
    @else
        <div class="p-5 text-center text-gray-500 bg-gray-50 border-t border-gray-200">
            <p class="text-sm font-medium flex items-center justify-center gap-2">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                This conversation is closed.
            </p>
        </div>
    @endif
    
    <style>
        .animate-fade-in-up { animation: fadeInUp 0.3s ease-out forwards; }
        .animate-fade-in { animation: fadeIn 0.2s ease-out forwards; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        
        /* Custom scrollbar for messages area */
        #chatMessages::-webkit-scrollbar { width: 6px; }
        #chatMessages::-webkit-scrollbar-track { background: transparent; }
        #chatMessages::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 20px; }
        #chatMessages::-webkit-scrollbar-thumb:hover { background-color: #94a3b8; }
    </style>
</div>
