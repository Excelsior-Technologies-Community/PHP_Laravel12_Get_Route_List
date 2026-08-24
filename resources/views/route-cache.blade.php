@extends('layouts.app')

@section('title', 'Route Cache Manager')

@section('content')

<div class="space-y-6">

    {{-- ========================================================= --}}
    {{-- HEADER --}}
    {{-- ========================================================= --}}

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                ⚡ Route Cache Manager
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Manage Laravel route caching and inspect cached route information.
            </p>
        </div>

        <a
            href="{{ route('route-list') }}"
            class="inline-flex items-center justify-center rounded-lg bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-gray-700">
            ← Back to Routes
        </a>

    </div>


    {{-- ========================================================= --}}
    {{-- STATUS CARDS --}}
    {{-- ========================================================= --}}

    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

        {{-- Cache Status --}}
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Cache Status
                    </p>

                    <p class="mt-2 text-2xl font-bold {{ $cached ? 'text-green-600' : 'text-red-600' }}">
                        {{ $cached ? 'Cached' : 'Not Cached' }}
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-full {{ $cached ? 'bg-green-100' : 'bg-red-100' }} text-xl">
                    {{ $cached ? '✅' : '❌' }}
                </div>

            </div>

        </div>


        {{-- Cache Files --}}
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Cache Files
                    </p>

                    <p class="mt-2 text-2xl font-bold text-gray-900">
                        {{ count($cacheFiles) }}
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 text-xl">
                    📁
                </div>

            </div>

        </div>


        {{-- Cache Size --}}
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Cache Size
                    </p>

                    <p class="mt-2 text-2xl font-bold text-gray-900">
                        {{ $cacheSize }}
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-purple-100 text-xl">
                    💾
                </div>

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- ACTIONS --}}
    {{-- ========================================================= --}}

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

        <div class="mb-5">
            <h2 class="text-xl font-bold text-gray-900">
                Cache Actions
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Clear the existing route cache or generate a new route cache.
            </p>
        </div>


        <div class="flex flex-wrap gap-3">

            {{-- Clear Cache --}}
            <form
                method="POST"
                action="{{ route('route-cache.clear') }}"
                onsubmit="return confirm('Are you sure you want to clear the route cache?')">
                @csrf

                <button
                    type="submit"
                    class="inline-flex items-center rounded-lg bg-red-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700">
                    🗑️ Clear Route Cache
                </button>

            </form>


            {{-- Cache Routes --}}
            <form
                method="POST"
                action="{{ route('route-cache.create') }}"
                onsubmit="return confirm('Create the Laravel route cache?')">
                @csrf

                <button
                    type="submit"
                    class="inline-flex items-center rounded-lg bg-green-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700">
                    ⚡ Cache Routes
                </button>

            </form>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- SUCCESS / ERROR MESSAGES --}}
    {{-- ========================================================= --}}

    @if(session('success'))

    <div class="rounded-lg border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-800">
        ✅ {{ session('success') }}
    </div>

    @endif


    @if(session('error'))

    <div class="rounded-lg border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-800">
        ❌ {{ session('error') }}
    </div>

    @endif


    {{-- ========================================================= --}}
    {{-- CACHED ROUTES --}}
    {{-- ========================================================= --}}

    <div class="rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 px-6 py-5">

            <h2 class="text-xl font-bold text-gray-900">
                Cached Route Information
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Information detected from the Laravel route cache.
            </p>

        </div>


        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-gray-200">

                <thead class="bg-gray-50">

                    <tr>

                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            File
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Size
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Status
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-100 bg-white">

                    @forelse($cacheFiles as $file)

                    <tr class="transition hover:bg-gray-50">

                        <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-900">
                            {{ basename($file) }}
                        </td>

                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                            @if(is_file($file))
                            {{ number_format(filesize($file) / 1024, 2) }} KB
                            @else
                            —
                            @endif
                        </td>

                        <td class="whitespace-nowrap px-6 py-4">

                            <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                Available
                            </span>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td
                            colspan="3"
                            class="px-6 py-10 text-center text-sm text-gray-500">
                            No route cache files found.
                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- CLOSURE ROUTES --}}
    {{-- ========================================================= --}}

    <div class="rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 px-6 py-5">

            <h2 class="text-xl font-bold text-gray-900">
                ⚠️ Closure Routes
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Closure routes cannot be cached by Laravel.
            </p>

        </div>


        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-gray-200">

                <thead class="bg-gray-50">

                    <tr>

                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            URI
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Name
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Method
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-100 bg-white">

                    @forelse($closureRoutes as $route)

                    <tr class="transition hover:bg-gray-50">

                        <td class="px-6 py-4 text-sm font-medium text-gray-900">
                            {{ $route['uri'] ?? '—' }}
                        </td>

                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $route['name'] ?? '—' }}
                        </td>

                        <td class="px-6 py-4">

                            <span class="inline-flex rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-700">
                                {{ $route['method'] ?? '—' }}
                            </span>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td
                            colspan="3"
                            class="px-6 py-10 text-center text-sm text-gray-500">
                            🎉 No closure routes detected.
                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection