@extends('layouts.app')

@section('title', 'Route List')

@section('content')

<div class="px-4 py-6">

    {{-- PAGE HEADER --}}
    <div class="flex justify-between items-center mb-6">

        <div>

            <h1 class="text-2xl font-semibold text-gray-900">
                Application Routes
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Inspect, filter and analyze all registered Laravel routes.
            </p>

        </div>

    </div>


    {{-- ROUTE STATISTICS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        {{-- Total --}}
        <div class="bg-white rounded-lg shadow ring-1 ring-black ring-opacity-5 p-5">

            <p class="text-sm font-medium text-gray-500">
                Total Routes
            </p>

            <p class="mt-2 text-3xl font-bold text-gray-900">
                {{ $statistics['total'] }}
            </p>

        </div>


        {{-- GET --}}
        <div class="bg-white rounded-lg shadow ring-1 ring-black ring-opacity-5 p-5">

            <p class="text-sm font-medium text-gray-500">
                GET Routes
            </p>

            <p class="mt-2 text-3xl font-bold text-blue-600">
                {{ $statistics['get'] }}
            </p>

        </div>


        {{-- POST --}}
        <div class="bg-white rounded-lg shadow ring-1 ring-black ring-opacity-5 p-5">

            <p class="text-sm font-medium text-gray-500">
                POST Routes
            </p>

            <p class="mt-2 text-3xl font-bold text-green-600">
                {{ $statistics['post'] }}
            </p>

        </div>


        {{-- PUT/PATCH --}}
        <div class="bg-white rounded-lg shadow ring-1 ring-black ring-opacity-5 p-5">

            <p class="text-sm font-medium text-gray-500">
                PUT / PATCH
            </p>

            <p class="mt-2 text-3xl font-bold text-yellow-600">
                {{ $statistics['put_patch'] }}
            </p>

        </div>

    </div>


    {{-- SECONDARY STATISTICS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        {{-- DELETE --}}
        <div class="bg-white rounded-lg shadow ring-1 ring-black ring-opacity-5 p-5">

            <p class="text-sm font-medium text-gray-500">
                DELETE Routes
            </p>

            <p class="mt-2 text-2xl font-bold text-red-600">
                {{ $statistics['delete'] }}
            </p>

        </div>


        {{-- Middleware --}}
        <div class="bg-white rounded-lg shadow ring-1 ring-black ring-opacity-5 p-5">

            <p class="text-sm font-medium text-gray-500">
                With Middleware
            </p>

            <p class="mt-2 text-2xl font-bold text-indigo-600">
                {{ $statistics['middleware'] }}
            </p>

        </div>


        {{-- Named --}}
        <div class="bg-white rounded-lg shadow ring-1 ring-black ring-opacity-5 p-5">

            <p class="text-sm font-medium text-gray-500">
                Named Routes
            </p>

            <p class="mt-2 text-2xl font-bold text-purple-600">
                {{ $statistics['named'] }}
            </p>

        </div>


        {{-- Closure --}}
        <div class="bg-white rounded-lg shadow ring-1 ring-black ring-opacity-5 p-5">

            <p class="text-sm font-medium text-gray-500">
                Closure Routes
            </p>

            <p class="mt-2 text-2xl font-bold text-gray-600">
                {{ $statistics['closure'] }}
            </p>

        </div>

    </div>


    {{-- ROUTE HEALTH --}}
    <div class="bg-white rounded-lg shadow ring-1 ring-black ring-opacity-5 p-5 mb-6">

        <div class="flex justify-between items-center mb-4">

            <div>

                <h2 class="text-lg font-semibold text-gray-900">
                    Route Health
                </h2>

                <p class="text-sm text-gray-500">
                    Detect potential route configuration problems.
                </p>

            </div>

            @if($statistics['health_issues'] > 0)

                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">
                    {{ $statistics['health_issues'] }} issue(s)
                </span>

            @else

                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                    Healthy
                </span>

            @endif

        </div>


        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

            {{-- Duplicate Names --}}
            <a
                href="{{ route('route-list', ['health' => 'issues']) }}"
                class="border rounded-lg p-4 hover:bg-gray-50"
            >

                <p class="text-sm text-gray-500">
                    Duplicate Names
                </p>

                <p class="mt-1 text-2xl font-bold text-red-600">
                    {{ $statistics['duplicate_names'] }}
                </p>

            </a>


            {{-- Duplicate URIs --}}
            <a
                href="{{ route('route-list', ['health' => 'issues']) }}"
                class="border rounded-lg p-4 hover:bg-gray-50"
            >

                <p class="text-sm text-gray-500">
                    Duplicate URI / Method
                </p>

                <p class="mt-1 text-2xl font-bold text-orange-600">
                    {{ $statistics['duplicate_uris'] }}
                </p>

            </a>


            {{-- Unnamed --}}
            <a
                href="{{ route('route-list', ['health' => 'unnamed']) }}"
                class="border rounded-lg p-4 hover:bg-gray-50"
            >

                <p class="text-sm text-gray-500">
                    Unnamed Controller Routes
                </p>

                <p class="mt-1 text-2xl font-bold text-yellow-600">
                    {{ $statistics['unnamed_controller'] }}
                </p>

            </a>


            {{-- No Middleware --}}
            <a
                href="{{ route('route-list', ['health' => 'no-middleware']) }}"
                class="border rounded-lg p-4 hover:bg-gray-50"
            >

                <p class="text-sm text-gray-500">
                    Without Middleware
                </p>

                <p class="mt-1 text-2xl font-bold text-indigo-600">
                    {{ $statistics['without_middleware'] }}
                </p>

            </a>

        </div>

    </div>


    {{-- METHOD BREAKDOWN --}}
    <div class="bg-white rounded-lg shadow ring-1 ring-black ring-opacity-5 p-5 mb-6">

        <h2 class="text-lg font-semibold text-gray-900 mb-4">
            HTTP Method Breakdown
        </h2>

        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3">

            @foreach($methodStatistics as $httpMethod => $count)

                <div class="border rounded-lg p-3 text-center">

                    <p class="text-xs font-semibold text-gray-500">
                        {{ $httpMethod }}
                    </p>

                    <p class="mt-1 text-xl font-bold text-gray-900">
                        {{ $count }}
                    </p>

                </div>

            @endforeach

        </div>

    </div>


    {{-- FILTER SECTION --}}
    <div class="bg-white rounded-lg shadow ring-1 ring-black ring-opacity-5 p-5 mb-6">

        <div class="flex justify-between items-center mb-4">

            <div>

                <h2 class="text-lg font-semibold text-gray-900">
                    Filter Routes
                </h2>

                <p class="text-sm text-gray-500">
                    Search by URI, route name, controller or middleware.
                </p>

            </div>


            @if(request()->hasAny([
                'search',
                'method',
                'middleware',
                'controller',
                'health'
            ]))

                <a
                    href="{{ route('route-list') }}"
                    class="text-sm text-red-600 hover:text-red-800"
                >
                    Clear Filters
                </a>

            @endif

        </div>


        <form
            method="GET"
            action="{{ route('route-list') }}"
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4"
        >

            {{-- Search --}}
            <div>

                <label
                    for="search"
                    class="block text-sm font-medium text-gray-700 mb-1"
                >
                    Search
                </label>

                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="URI, name, controller..."
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                >

            </div>


            {{-- Method --}}
            <div>

                <label
                    for="method"
                    class="block text-sm font-medium text-gray-700 mb-1"
                >
                    HTTP Method
                </label>

                <select
                    id="method"
                    name="method"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                >

                    <option value="">
                        All Methods
                    </option>

                    @foreach([
                        'GET',
                        'POST',
                        'PUT',
                        'PATCH',
                        'DELETE',
                        'OPTIONS',
                        'HEAD'
                    ] as $httpMethod)

                        <option
                            value="{{ $httpMethod }}"
                            {{ request('method') === $httpMethod ? 'selected' : '' }}
                        >
                            {{ $httpMethod }}
                        </option>

                    @endforeach

                </select>

            </div>


            {{-- Middleware --}}
            <div>

                <label
                    for="middleware"
                    class="block text-sm font-medium text-gray-700 mb-1"
                >
                    Middleware
                </label>

                <select
                    id="middleware"
                    name="middleware"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                >

                    <option value="">
                        All Middleware
                    </option>

                    @foreach($middlewareOptions as $middleware)

                        <option
                            value="{{ $middleware }}"
                            {{ request('middleware') === $middleware ? 'selected' : '' }}
                        >
                            {{ $middleware }}
                        </option>

                    @endforeach

                </select>

            </div>


            {{-- Controller --}}
            <div>

                <label
                    for="controller"
                    class="block text-sm font-medium text-gray-700 mb-1"
                >
                    Controller
                </label>

                <select
                    id="controller"
                    name="controller"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                >

                    <option value="">
                        All Controllers
                    </option>

                    @foreach($controllerOptions as $controller)

                        <option
                            value="{{ $controller }}"
                            {{ request('controller') === $controller ? 'selected' : '' }}
                        >
                            {{ class_basename($controller) }}
                        </option>

                    @endforeach

                </select>

            </div>


            {{-- Health --}}
            <div>

                <label
                    for="health"
                    class="block text-sm font-medium text-gray-700 mb-1"
                >
                    Route Health
                </label>

                <select
                    id="health"
                    name="health"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                >

                    <option value="">
                        All Routes
                    </option>

                    <option
                        value="issues"
                        {{ request('health') === 'issues' ? 'selected' : '' }}
                    >
                        Routes With Issues
                    </option>

                    <option
                        value="unnamed"
                        {{ request('health') === 'unnamed' ? 'selected' : '' }}
                    >
                        Unnamed Controller Routes
                    </option>

                    <option
                        value="no-middleware"
                        {{ request('health') === 'no-middleware' ? 'selected' : '' }}
                    >
                        Routes Without Middleware
                    </option>

                </select>

            </div>


            <div class="md:col-span-2 lg:col-span-4 flex justify-end">

                <button
                    type="submit"
                    class="px-5 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-sm font-medium"
                >
                    Apply Filters
                </button>

            </div>

        </form>

    </div>


    {{-- RESULT SUMMARY --}}
    <div class="flex justify-between items-center mb-4">

        <div class="text-sm text-gray-600">

            Showing

            <span class="font-semibold text-gray-900">
                {{ count($routes) }}
            </span>

            matching route(s)

        </div>

    </div>


    {{-- ROUTES TABLE --}}
    <div class="overflow-x-auto bg-white shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">

        <table class="min-w-full divide-y divide-gray-200">

            <thead class="bg-gray-50">

                <tr>

                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Methods
                    </th>

                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        URI
                    </th>

                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Name
                    </th>

                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Action
                    </th>

                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Middleware
                    </th>

                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Health
                    </th>

                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Details
                    </th>

                </tr>

            </thead>


            <tbody class="bg-white divide-y divide-gray-200">

                @forelse ($routes as $index => $route)

                    @php

                        $duplicateName =
                            !empty($route['name'])
                            && isset(
                                $duplicateRouteNames[$route['name']]
                            );

                        $routeKey =
                            implode('|', $route['methods'])
                            . '|'
                            . $route['uri'];

                        $duplicateUri =
                            isset($duplicateRouteUris[$routeKey]);

                    @endphp


                    <tr class="hover:bg-gray-50">

                        {{-- Methods --}}
                        <td class="px-6 py-4 whitespace-nowrap">

                            <div class="flex flex-wrap gap-1">

                                @foreach($route['methods'] as $method)

                                    <span class="px-2 py-1 text-xs font-semibold rounded bg-gray-100 text-gray-700">
                                        {{ $method }}
                                    </span>

                                @endforeach

                            </div>

                        </td>


                        {{-- URI --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-900">

                            {{ $route['uri'] }}

                        </td>


                        {{-- Name --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm">

                            @if($route['name'])

                                <span class="text-gray-900">
                                    {{ $route['name'] }}
                                </span>

                            @else

                                <span class="text-gray-400">
                                    —
                                </span>

                            @endif

                        </td>


                        {{-- Action --}}
                        <td class="px-6 py-4 text-sm text-gray-500 max-w-xs">

                            <div class="truncate">
                                {{ $route['action'] }}
                            </div>

                        </td>


                        {{-- Middleware --}}
                        <td class="px-6 py-4 text-sm text-gray-500 max-w-xs">

                            @if(count($route['middleware']))

                                <div class="truncate">
                                    {{ implode(', ', $route['middleware']) }}
                                </div>

                            @else

                                <span class="text-gray-400">
                                    —
                                </span>

                            @endif

                        </td>


                        {{-- Health --}}
                        <td class="px-6 py-4 whitespace-nowrap text-center">

                            @if($duplicateName || $duplicateUri)

                                <span
                                    title="Duplicate route configuration detected"
                                    class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700"
                                >
                                    Issue
                                </span>

                            @elseif(!$route['is_closure'] && empty($route['name']))

                                <span
                                    title="Controller route has no name"
                                    class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700"
                                >
                                    Warning
                                </span>

                            @else

                                <span
                                    class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700"
                                >
                                    Healthy
                                </span>

                            @endif

                        </td>


                        {{-- Details --}}
                        <td class="px-6 py-4 whitespace-nowrap text-center">

                            <a
                                href="{{ route('route-list.show', $index) }}"
                                class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-white bg-indigo-600 rounded-md hover:bg-indigo-700"
                            >
                                Details
                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="7"
                            class="px-6 py-10 text-center"
                        >

                            <p class="text-sm font-medium text-gray-900">
                                No routes found.
                            </p>

                            <p class="mt-1 text-sm text-gray-500">
                                Try changing or clearing your filters.
                            </p>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection