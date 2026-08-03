@extends('layouts.app')

@section('title', 'Activity #'. $activity->id)

@section('content')
<div class="max-w-3xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-semibold text-gray-900 mb-6">Activity #{{ $activity->id }}</h1>

    <div class="bg-white shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Activity Details</h2>
        </div>
        <div class="px-6 py-4">
            <dl class="grid grid-cols-2 gap-x-4 gap-y-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Event</dt>
                    <dd class="text-sm text-gray-900">{{ $activity->event ?? 'log' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Log Name</dt>
                    <dd class="text-sm text-gray-900">{{ $activity->log_name ?? 'app' }}</dd>
                </div>
                <div class="col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Description</dt>
                    <dd class="text-sm text-gray-900">{{ $activity->description }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Causer</dt>
                    <dd class="text-sm text-gray-900">
                        {{ $activity->causer ? $activity->causer->name . ' (' . $activity->causer->email . ')' : 'System' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Date</dt>
                    <dd class="text-sm text-gray-900">{{ $activity->created_at->format('M d, Y H:i') }}</dd>
                </div>
                <div class="col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Properties</dt>
                    <dd class="text-sm text-gray-900">
                        <pre class="mt-1 text-xs bg-gray-50 p-3 rounded-md overflow-x-auto">{{ json_encode($activity->properties, JSON_PRETTY_PRINT) }}</pre>
                    </dd>
                </div>
            </dl>
        </div>
    </div>
</div>
@endsection
