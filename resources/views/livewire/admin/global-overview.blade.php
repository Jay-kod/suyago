<div class="px-4 py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="mb-8 md:flex md:items-center md:justify-between">
        <div class="flex-1 min-w-0">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">System Overview</h2>
            <p class="text-sm text-gray-500 mt-1">Real-time alerts and high-level health indicators.</p>
        </div>
        <div class="mt-4 flex md:mt-0 md:ml-4 gap-2">
            <button wire:click="setTimeRange('today')" class="inline-flex items-center px-4 py-2 border rounded-md shadow-sm text-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 {{ $timeRange == 'today' ? 'bg-indigo-600 text-white border-transparent' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' }}">Today</button>
            <button wire:click="setTimeRange('week')" class="inline-flex items-center px-4 py-2 border rounded-md shadow-sm text-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 {{ $timeRange == 'week' ? 'bg-indigo-600 text-white border-transparent' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' }}">7D</button>
            <button wire:click="setTimeRange('month')" class="inline-flex items-center px-4 py-2 border rounded-md shadow-sm text-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 {{ $timeRange == 'month' ? 'bg-indigo-600 text-white border-transparent' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' }}">30D</button>
        </div>
    </div>

    <!-- Alert Banner Center -->
    @if(count($recentAlerts) > 0)
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-8 rounded shadow-sm">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">System Alerts ({{ count($recentAlerts) }})</h3>
                    <div class="mt-2 text-sm text-red-700">
                        <ul role="list" class="list-disc pl-5 space-y-1">
                            @foreach($recentAlerts as $alert)
                                <li>
                                    <span class="font-semibold capitalize text-{{ $alert['type'] == 'critical' ? 'red' : ($alert['type'] == 'warning' ? 'yellow' : 'blue') }}-700">{{ $alert['type'] }}:</span>
                                    {{ $alert['message'] }} 
                                    <span class="text-xs text-gray-500 ml-2">({{ $alert['time'] }})</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- KPI Grid -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 animate-fade-in-up">
        
        <!-- Revenue Card -->
        <div class="bg-white overflow-hidden shadow rounded-lg hover:shadow-md transition">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-green-500 rounded-md p-3 text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Est. Platform Revenue</dt>
                            <dd class="flex items-baseline">
                                <div class="text-2xl font-bold text-gray-900">₦{{ number_format($kpis['revenue_generated'], 2) }}</div>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Orders Card -->
        <div class="bg-white overflow-hidden shadow rounded-lg hover:shadow-md transition">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-indigo-500 rounded-md p-3 text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Orders</dt>
                            <dd class="flex items-baseline">
                                <div class="text-2xl font-bold text-gray-900">{{ number_format($kpis['total_orders']) }}</div>
                                <div class="ml-2 text-sm text-gray-500">({{ $kpis['completion_rate'] }}% comp)</div>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- KYC Approvals Card -->
        <div class="bg-white overflow-hidden shadow rounded-lg hover:shadow-md transition hover:border-yellow-400 border-2 border-transparent">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3 text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Pending KYC</dt>
                            <dd class="flex justify-between items-baseline mt-1">
                                <div class="text-2xl font-bold {{ $kpis['pending_kyc'] > 0 ? 'text-yellow-600' : 'text-gray-900' }}">{{ current($kpis['pending_kyc'] ?? [0]) }} Entities</div>
                                <a href="#" class="text-xs text-indigo-600 hover:text-indigo-900 font-semibold uppercase">Review &rarr;</a>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Live Disputes Card -->
        <div class="bg-white overflow-hidden shadow rounded-lg hover:shadow-md transition {{ $kpis['active_disputes'] > 0 ? 'border-2 border-red-500' : 'border border-transparent' }}">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-red-600 rounded-md p-3 text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Active Disputes</dt>
                            <dd class="flex justify-between items-baseline mt-1">
                                <div class="text-2xl font-bold {{ $kpis['active_disputes'] > 0 ? 'text-red-700 animate-pulse' : 'text-gray-900' }}">{{ current($kpis['active_disputes'] ?? [0]) }} Tickets</div>
                                <a href="#" class="text-xs text-red-600 hover:text-red-900 font-semibold uppercase">Resolve &rarr;</a>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

    </div>
    
    <!-- Secondary System Metrics -->
    <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Live System Map Mock -->
        <div class="bg-white rounded-lg shadow h-96 relative flex items-center justify-center border border-gray-200 overflow-hidden">
            <svg class="absolute inset-0 h-full w-full text-indigo-50 opacity-20" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none">
                <polyline points="0,50 100,20 100,100 0,100" fill="#e0e7ff" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="0.5" d="M20 50 L40 70 L60 30 L80 80" stroke="indigo-300" fill="none"/>
            </svg>
            <div class="z-10 text-center">
               <svg class="mx-auto h-12 w-12 text-indigo-500 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7l5.447-2.724A1 1 0 0116 5.618v10.764a1 1 0 01-1.447.894L9 20z"></path></svg>
               <h3 class="mt-2 text-sm font-medium text-gray-900">Map Server Integration Pending</h3>
               <p class="mt-1 text-sm text-gray-500">Live order plotting will automatically start when fully hooked.</p>
            </div>
        </div>

        <!-- Recent Activity Feed -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Live Audit Log</h3>
                <a href="#" class="text-sm text-indigo-600 hover:text-indigo-900">View All</a>
            </div>
            <ul role="list" class="divide-y divide-gray-200 px-6 h-80 overflow-y-auto">
                <li class="py-4">
                    <div class="flex space-x-3 text-sm text-gray-500">
                        <span class="w-2 h-2 rounded-full bg-green-500 mt-1.5 flex-shrink-0"></span>
                        <p><span class="font-medium text-gray-900">System Core</span> executed <span class="font-medium text-indigo-600">Daily Commission Payouts</span> pipeline successfully. <span class="block mt-1 text-xs">2 mins ago</span></p>
                    </div>
                </li>
                <li class="py-4">
                    <div class="flex space-x-3 text-sm text-gray-500">
                        <span class="w-2 h-2 rounded-full bg-blue-500 mt-1.5 flex-shrink-0"></span>
                        <p><span class="font-medium text-gray-900">Customer #1042</span> created dispute <span class="font-medium text-indigo-600">DIS-0994</span> regarding missing item. <span class="block mt-1 text-xs">15 mins ago</span></p>
                    </div>
                </li>
                <li class="py-4">
                    <div class="flex space-x-3 text-sm text-gray-500">
                        <span class="w-2 h-2 rounded-full bg-yellow-500 mt-1.5 flex-shrink-0"></span>
                        <p><span class="font-medium text-gray-900">Rider John Doe</span> updated payout details and requires verification. <span class="block mt-1 text-xs">45 mins ago</span></p>
                    </div>
                </li>
                 <li class="py-4">
                    <div class="flex space-x-3 text-sm text-gray-500">
                        <span class="w-2 h-2 rounded-full bg-gray-400 mt-1.5 flex-shrink-0"></span>
                        <p><span class="font-medium text-gray-900">Vendor Suyago Grill</span> disabled active status (Went Offline). <span class="block mt-1 text-xs">1 hour ago</span></p>
                    </div>
                </li>
            </ul>
        </div>
        
    </div>
</div>