<div class="min-h-screen bg-gray-50 flex flex-col md:flex-row relative">

    <!-- Interactive Map (Placeholder for Google Maps / Leaflet) -->
    <div class="bg-gray-200 h-64 w-full md:h-screen md:w-2/3 relative flex items-center justify-center">
        <!-- Mock Map Background -->
        <svg class="absolute inset-0 h-full w-full text-gray-300" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none">
            <polyline points="0,0 100,0 100,100 0,100" stroke="currentColor" stroke-width="0.5" stroke-dasharray="2,2" fill="none" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="0.5" d="M10 20 L30 40 L50 20 L70 60 L90 80" stroke="indigo-300" fill="none" class="animate-pulse" />
        </svg>

        <div class="z-10 bg-white bg-opacity-90 px-4 py-2 rounded shadow text-sm font-medium text-gray-800">
            Live GPS Tracking Active
            <span class="block text-xs text-gray-500 font-normal">Updating every 5s</span>
        </div>
        
        <!-- Vendor Marker -->
        <div class="absolute top-1/4 left-1/3 w-8 h-8 -ml-4 -mt-4 bg-indigo-500 rounded-full border-4 border-white shadow flex items-center justify-center text-white font-bold text-xs pointer-events-none">V</div>

        <!-- Home Marker -->
        <div class="absolute bottom-1/4 right-1/4 w-8 h-8 -ml-4 -mt-4 bg-red-500 rounded-full border-4 border-white shadow flex items-center justify-center text-white font-bold text-xs pointer-events-none">H</div>

        <!-- Rider Marker -->
        <div class="absolute top-1/2 left-1/2 w-8 h-8 -ml-4 -mt-4 bg-green-500 rounded-full border-4 border-white shadow flex items-center justify-center text-white font-bold text-xs pointer-events-none transition-all duration-[3000ms]">R</div>
    </div>

    <!-- Active Progression Panel -->
    <div class="bg-white w-full md:w-1/3 md:h-screen shadow-xl z-20 overflow-y-auto">
        
        <!-- Order Header -->
        <div class="bg-indigo-600 text-white p-6">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <h2 class="text-2xl font-bold">SYG-{{ $order->id }}</h2>
                    <p class="text-indigo-200 text-sm">Delivery Fee: ₦{{ number_format($order->delivery_fee ?? 500, 2) }}</p>
                </div>
                <!-- Call Support Button -->
                <button wire:click="reportIssue" class="bg-white/20 hover:bg-white/30 text-white p-2 rounded-full transition-colors">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Contact Cards -->
        <div class="p-6 border-b border-gray-100">
            <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-4">Current Stop</h3>
            
            @if(in_array($currentStatus, ['assigned', 'at_vendor']))
                <!-- Vendor Info -->
                <div class="flex items-center gap-4 bg-gray-50 rounded-lg p-4">
                    <div class="bg-indigo-100 text-indigo-600 w-12 h-12 rounded-full flex items-center justify-center font-bold">
                        {{ substr($order->vendor->name ?? 'V', 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 truncate">{{ $order->vendor->name ?? 'Vendor' }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ $order->vendor->phone ?? 'Call to confirm' }}</p>
                    </div>
                    <!-- Telephone Action -->
                    <a href="tel:{{ $order->vendor->phone ?? '' }}" class="bg-green-100 text-green-700 p-2 rounded-full hover:bg-green-200">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                           <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" />
                        </svg>
                    </a>
                </div>
            @else
                <!-- Customer Info -->
                <div class="flex items-center gap-4 bg-gray-50 rounded-lg p-4">
                    <div class="bg-green-100 text-green-600 w-12 h-12 rounded-full flex items-center justify-center font-bold">
                        {{ substr($order->customer->name ?? 'C', 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 truncate">{{ $order->customer->name ?? 'Customer' }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ $order->delivery_address }}</p>
                    </div>
                     <!-- Telephone Action -->
                    <a href="tel:{{ $order->customer->phone ?? '' }}" class="bg-indigo-100 text-indigo-700 p-2 rounded-full hover:bg-indigo-200">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                           <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" />
                        </svg>
                    </a>
                </div>
            @endif

        </div>

        <!-- Action Stepper -->
        <div class="p-6">
            <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-6">Delivery Progress</h3>
            
            <div class="relative">
                <style>
                    /* Custom timeline line */
                    .timeline-line::after {
                        content: '';
                        position: absolute;
                        left: 1.25rem;
                        top: 2rem;
                        bottom: 0;
                        width: 2px;
                        background: #e5e7eb;
                        z-index: 0;
                    }
                </style>
                <div class="space-y-8 relative timeline-line">

                    @php
                        $flowStateMap = [
                            'assigned' => 'Awaiting Pickup at Vendor',
                            'at_vendor' => 'Arrived & Picking Up Order',
                            'picked_up' => 'On Route to Customer',
                            'delivered' => 'Completed Drop-off'
                        ];

                        $currentIndex = array_search($currentStatus, array_keys($flowStateMap));
                    @endphp

                    @foreach($flowStateMap as $statusKey => $statusLabel)
                        @php
                            $loopIndex = array_search($statusKey, array_keys($flowStateMap));
                            $isActive = $loopIndex === $currentIndex;
                            $isCompleted = $loopIndex < $currentIndex;
                            $isPending = $loopIndex > $currentIndex;
                        @endphp
                        
                        <div class="relative z-10 flex gap-4">
                            <!-- Dot -->
                            <div class="flex-shrink-0 flex items-center justify-center w-10 h-10 rounded-full border-4 {{ 
                                $isCompleted ? 'bg-indigo-600 border-indigo-200' : 
                                ($isActive ? 'bg-indigo-500 border-indigo-200 animate-pulse' : 'bg-gray-200 border-white') 
                            }}">
                                @if($isCompleted)
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                @endif
                                @if($isActive)
                                    <div class="bg-white w-2 h-2 rounded-full"></div>
                                @endif
                            </div>

                            <!-- Content -->
                            <div class="pt-2">
                                <h4 class="text-sm font-bold {{ $isPending ? 'text-gray-400' : 'text-gray-900' }}">{{ $statusLabel }}</h4>
                                
                                @if($isActive && $statusKey !== 'delivered')
                                    <!-- Contextual Action Button -->
                                    <button 
                                        wire:click="advanceStatus"
                                        wire:loading.attr="disabled"
                                        class="mt-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-6 rounded-lg text-sm shadow transition-colors active:scale-95">
                                        <span wire:loading.remove wire:target="advanceStatus">
                                            {{ $statusKey === 'assigned' ? 'Swipe to Arrive' : ($statusKey === 'at_vendor' ? 'Confirm Pickup' : 'Swipe to Complete') }}
                                        </span>
                                        <span wire:loading wire:target="advanceStatus">Processing...</span>
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
            
        </div>
        
    </div>

</div>