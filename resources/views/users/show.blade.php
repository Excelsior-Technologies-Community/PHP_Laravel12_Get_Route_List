@extends('layouts.app')

@section('title', $user->name)

@section('content')
<div class="max-w-3xl mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold text-gray-900">{{ $user->name }}</h1>
        <div class="flex gap-3">
            <a href="{{ route('users.edit', $user) }}" class="px-4 py-2 text-sm text-white bg-yellow-600 rounded-md hover:bg-yellow-700">
                Edit
            </a>
            <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Are you sure you want to delete this user?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 text-sm text-white bg-red-600 rounded-md hover:bg-red-700">
                    Delete
                </button>
            </form>
        </div>
    </div>

    <div class="bg-white shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">User Details</h2>
        </div>
        <div class="px-6 py-4">
            <dl class="grid grid-cols-1 gap-x-4 gap-y-4 sm:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500">ID</dt>
                    <dd class="text-sm text-gray-900">{{ $user->id }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Name</dt>
                    <dd class="text-sm text-gray-900">{{ $user->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Email</dt>
                    <dd class="text-sm text-gray-900">{{ $user->email }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Created</dt>
                    <dd class="text-sm text-gray-900">{{ $user->created_at?->format('M d, Y H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Updated</dt>
                    <dd class="text-sm text-gray-900">{{ $user->updated_at?->format('M d, Y H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Deleted</dt>
                    <dd class="text-sm text-gray-900">
                        {{ $user->trashed() ? $user->deleted_at->format('M d, Y H:i') : '—' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Posts Count</dt>
                    <dd class="text-sm text-gray-900">{{ $user->posts_count ?? $user->posts?->count() ?? 0 }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Comments Count</dt>
                    <dd class="text-sm text-gray-900">{{ $user->comments_count ?? $user->comments?->count() ?? 0 }}</dd>
                </div>
            </dl>
        </div>
    </div>

    @if ($user->trashed())
        <div class="mt-6">
            <form method="POST" action="{{ route('users.restore', $user) }}">
                @csrf
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-md hover:bg-green-700">
                    Restore User
                </button>
            </form>
        </div>
    @endif
</div>
@endsection
