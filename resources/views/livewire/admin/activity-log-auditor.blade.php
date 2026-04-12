<div class="px-4 py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">Deep Analytics & Audit Logs</h2>
            <p class="text-sm text-gray-500 mt-1">Review system activities, trace actions made by admins, and audit critical changes securely.</p>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="bg-white p-4 rounded-lg shadow sm:flex sm:items-center sm:justify-between border border-gray-200 mb-6 space-y-4 sm:space-y-0 sm:space-x-4">
        <!-- Search Input -->
        <div class="flex-1 min-w-0">
            <div class="relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input wire:model.live.debounce.300ms="search" type="text" class="focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md" placeholder="Search logs, actors, details, or payload..." />
            </div>
        </div>

        <!-- Event Filter -->
        <div class="w-full sm:w-48">
            <select wire:model.live="eventFilter" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md shadow-sm">
                <option value="">All Events</option>
                @foreach($events as $event)
                    <option value="{{ $event }}">{{ ucfirst($event) }}</option>
                @endforeach
            </select>
        </div>

        <!-- Log Name Filter -->
        <div class="w-full sm:w-48">
            <select wire:model.live="logNameFilter" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md shadow-sm">
                <option value="">All Log Categories</option>
                @foreach($logNames as $name)
                    <option value="{{ $name }}">{{ ucfirst(str_replace('_', ' ', $name)) }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Log Data Table -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg border border-gray-200">
        @if($logs->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 w-full table-fixed">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="w-1/6 px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date & Time</th>
                            <th scope="col" class="w-1/6 px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actor (Causer)</th>
                            <th scope="col" class="w-2/6 px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action & Subject</th>
                            <th scope="col" class="w-2/6 px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Properties & Changes</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($logs as $log)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <!-- Date & Block -->
                                <td class="px-6 py-4 whitespace-nowrap align-top">
                                    <div class="text-sm font-bold text-gray-900">{{ $log->created_at->format('M j, Y') }}</div>
                                    <div class="text-xs text-gray-500">{{ $log->created_at->format('g:i:s a') }}</div>
                                    <div class="mt-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800 border">
                                        {{ $log->log_name }}
                                    </div>
                                </td>

                                <!-- Actor / Causer -->
                                <td class="px-6 py-4 whitespace-nowrap align-top">
                                    @if($log->causer)
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-8 w-8">
                                                <img class="h-8 w-8 rounded-full shadow-sm bg-gray-100" src="https://ui-avatars.com/api/?name={{ urlencode($log->causer->name) }}&color=7F9CF5&background=EBF4FF" alt="{{ $log->causer->name }}">
                                            </div>
                                            <div class="ml-3">
                                                <div class="text-sm font-medium text-gray-900 truncate max-w-[120px]">{{ $log->causer->name }}</div>
                                                <div class="text-xs text-gray-500">ID: {{ $log->causer_id }}</div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-600">System / Anonymous</span>
                                    @endif
                                </td>

                                <!-- Action & Subject -->
                                <td class="px-6 py-4 align-top">
                                    <div class="text-sm text-gray-900 font-medium">
                                        @if($log->event === 'created')
                                            <span class="text-green-600 mr-1 text-xs">●</span>
                                        @elseif($log->event === 'updated')
                                            <span class="text-blue-600 mr-1 text-xs">●</span>
                                        @elseif($log->event === 'deleted')
                                            <span class="text-red-600 mr-1 text-xs">●</span>
                                        @endif
                                        {{ $log->description }}
                                    </div>
                                    @if($log->subject)
                                        <div class="mt-1 text-xs text-gray-500">
                                            <span class="font-semibold text-gray-700">Subject:</span> 
                                            {{ class_basename($log->subject_type) }} (ID: {{ $log->subject_id }})
                                        </div>
                                    @endif
                                </td>

                                <!-- Properties -->
                                <td class="px-6 py-4 align-top text-xs text-gray-500">
                                    @if($log->properties && count($log->properties) > 0)
                                        <div class="bg-gray-100 p-2 rounded relative max-h-32 overflow-y-auto whitespace-pre border border-gray-200 font-mono text-[10px] text-gray-800">
                                            @php
                                                $properties = $log->properties->toArray();
                                            @endphp
                                            {{ json_encode($properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}
                                        </div>
                                    @else
                                        <span class="text-gray-400 italic">No explicit attributes logged.</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-4 py-3 border-t border-gray-200">
                {{ $logs->links() }}
            </div>
        @else
            <div class="py-16 px-4 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No activity logs found</h3>
                <p class="mt-1 text-sm text-gray-500">Events matching your query or filters originated empty.</p>
                <button wire:click="$set('search', ''); $set('eventFilter', ''); $set('logNameFilter', '');" class="mt-4 inline-flex items-center px-4 py-2 border border-transparent rounded-md text-sm font-medium text-indigo-600 bg-indigo-100 hover:bg-indigo-200">
                    Clear Filters
                </button>
            </div>
        @endif
    </div>
</div>
