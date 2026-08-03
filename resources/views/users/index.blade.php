@extends('layouts.app')

@section('title', 'Users')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold text-gray-900">Users</h1>
        <a href="{{ route('users.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
            Add New User
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-200 text-green-800 rounded-md">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 p-4 bg-red-100 border border-red-200 text-red-800 rounded-md">
            {{ session('error') }}
        </div>
    @endif

    <form method="GET" action="{{ route('users.index') }}" class="mb-4 flex gap-3">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search by name or email..."
            class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
        />
        <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200">
            Search
        </button>
    </form>

    <div class="overflow-x-auto bg-white shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($users as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $user->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-full flex items-center justify-center">
                                    <span class="text-sm font-medium text-blue-600">{{ substr($user->name, 0, 1) }}</span>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $user->email }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">{{ $user->created_at?->format('M d, Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                            <a href="{{ route('users.show', $user) }}" class="text-indigo-600 hover:text-indigo-900">View</a>
                            <a href="{{ route('users.edit', $user) }}" class="text-yellow-600 hover:text-yellow-900 ml-2">Edit</a>
                            <form method="POST" action="{{ route('users.destroy', $user) }}" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 ml-2">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $users->links() }}
    </div>
</div>

<div class="fixed bottom-4 right-4">
    <input
        type="text"
        id="live-search"
        placeholder="Live search users..."
        class="w-64 px-3 py-2 border border-gray-300 rounded-md shadow-lg focus:ring-blue-500 focus:border-blue-500"
    />
    <ul id="search-results" class="mt-1 bg-white border border-gray-200 rounded-md shadow-lg max-h-48 overflow-y-auto hidden">
    </ul>
</div>

<script>
document.getElementById('live-search').addEventListener('input', function () {
    const query = this.value.trim();
    const resultsBox = document.getElementById('search-results');

    if (!query) {
        resultsBox.innerHTML = '';
        resultsBox.classList.add('hidden');
        return;
    }

    fetch(`/users/search/ajax?q=${encodeURIComponent(query)}`)
        .then(r => r.json())
        .then(users => {
            if (users.length === 0) {
                resultsBox.innerHTML = '<li class="px-3 py-2 text-sm text-gray-500">No results found</li>';
            } else {
                resultsBox.innerHTML = users.map(u =>
                    `<li class="px-3 py-2 hover:bg-gray-100 cursor-pointer" onclick="window.location.href='/users/${u.id}'">
                        <div class="text-sm font-medium text-gray-900">${u.name}</div>
                        <div class="text-xs text-gray-500">${u.email}</div>
                    </li>`
                ).join('');
            }
            resultsBox.classList.remove('hidden');
        });
});

document.addEventListener('click', function (e) {
    if (!e.target.closest('#live-search') && !e.target.closest('#search-results')) {
        document.getElementById('search-results').classList.add('hidden');
    }
});
</script>
@endsection
