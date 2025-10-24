@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Activity Reports</h1>
    <p class="text-gray-600">Query activity histories based on custom durations</p>
</div>

<!-- Filter Form -->
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <form action="{{ route('reports') }}" method="GET" class="flex gap-4 items-end">
        <div class="flex-1">
            <label class="block text-gray-700 text-sm font-bold mb-2">Start Date</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}"
                   class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="flex-1">
            <label class="block text-gray-700 text-sm font-bold mb-2">End Date</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}"
                   class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
            <button type="submit" 
        class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600 transition duration-200">
    Filter
</button>
        </div>
    </form>
</div>

<!-- Results -->
@if($activities->count() > 0)
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b">
            <h2 class="text-xl font-semibold">
                Activity Report 
                @if(request('start_date') && request('end_date'))
                    ({{ request('start_date') }} to {{ request('end_date') }})
                @else
                    (Today)
                @endif
            </h2>
        </div>
        <div class="p-6">
            <div class="space-y-6">
                @foreach($activities->groupBy('activity_date') as $date => $dateActivities)
                <div class="mb-6">
                    <h3 class="text-lg font-semibold mb-3 text-gray-700 border-b pb-2">
                        {{ \Carbon\Carbon::parse($date)->format('F j, Y') }}
                    </h3>
                    <div class="space-y-4">
                        @foreach($dateActivities as $activity)
                        <div class="border rounded-lg p-4">
                            <div class="flex justify-between items-start mb-3">
                                <h4 class="font-semibold text-lg">{{ $activity->title }}</h4>
                                <span class="px-3 py-1 rounded-full text-xs font-medium 
                                    {{ $activity->status === 'done' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ ucfirst($activity->status) }}
                                </span>
                            </div>
                            <p class="text-gray-600 mb-3">{{ $activity->description }}</p>
                            
                            @if($activity->updates->count() > 0)
                                <div class="mt-3">
                                    <h5 class="font-semibold text-sm text-gray-700 mb-2">Update Timeline:</h5>
                                    <div class="space-y-2">
                                        @foreach($activity->updates->sortBy('updated_at') as $update)
                                        <div class="flex items-center text-sm bg-gray-50 p-3 rounded border">
                                            <div class="flex-1">
                                                <span class="font-medium">{{ $update->user->name }}</span>
                                                <span class="mx-2">•</span>
                                                <span class="{{ $update->status === 'done' ? 'text-green-600' : 'text-yellow-600' }}">
                                                    {{ ucfirst($update->status) }}
                                                </span>
                                                @if($update->remarks)
                                                    <span class="mx-2">•</span>
                                                    <span class="text-gray-600">"{{ $update->remarks }}"</span>
                                                @endif
                                            </div>
                                            <span class="text-gray-500 text-xs">
                                                {{ $update->updated_at->format('M j, H:i') }}
                                            </span>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
@else
    <div class="bg-white rounded-lg shadow p-8 text-center">
        <i class="fas fa-chart-bar text-4xl text-gray-400 mb-4"></i>
        <p class="text-gray-500">No activities found for the selected period.</p>
    </div>
@endif
@endsection