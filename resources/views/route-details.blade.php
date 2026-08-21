@extends('layouts.app')

@section('title', 'Route Details')

@section('content')

<div class="max-w-4xl mx-auto px-4 py-6">

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-6">

        <div>

            <h1 class="text-2xl font-semibold text-gray-900">
                Route Details
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Detailed information about this Laravel route.
            </p>

        </div>


        <a
            href="{{ route('route-list') }}"
            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200"
        >
            ← Back to Routes
        </a>

    </div>


    {{-- ROUTE HEALTH --}}
    <div class="mb-6 bg-white shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">

        <div class="px-6 py-4 border-b border-gray-200">

            <h2 class="text-lg font-medium text-gray-900">
                Route Health
            </h2>

        </div>


        <div class="px-6 py-5">

            @if($hasHealthIssue)

                <div class="flex items-start gap-3 p-4 bg-red-50 border border-red-200 rounded-lg">

                    <div>

                        <p class="text-sm font-semibold text-red-800">
                            Potential route conflict detected
                        </p>

                        <ul class="mt-2 text-sm text-red-700 space-y-1">

                            @if($duplicateNameCount > 1)

                                <li>
                                    • This route name is used
                                    {{ $duplicateNameCount }}
                                    times.
                                </li>

                            @endif


                            @if($duplicateUriCount > 1)

                                <li>
                                    • This URI and HTTP method combination
                                    appears
                                    {{ $duplicateUriCount }}
                                    times.
                                </li>

                            @endif

                        </ul>

                    </div>

                </div>

            @elseif(!$route['is_closure'] && empty($route['name']))

                <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg">

                    <p class="text-sm font-semibold text-yellow-800">
                        Route warning
                    </p>

                    <p class="mt-1 text-sm text-yellow-700">
                        This controller route does not have a route name.
                        Consider assigning a name if you need to generate
                        URLs using Laravel's route helper.
                    </p>

                </div>

            @elseif(empty($route['middleware']))

                <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">

                    <p class="text-sm font-semibold text-blue-800">
                        No middleware assigned
                    </p>

                    <p class="mt-1 text-sm text-blue-700">
                        This route does not currently have any middleware.
                    </p>

                </div>

            @else

                <div class="p-4 bg-green-50 border border-green-200 rounded-lg">

                    <p class="text-sm font-semibold text-green-800">
                        Route looks healthy
                    </p>

                    <p class="mt-1 text-sm text-green-700">
                        No duplicate route configuration was detected.
                    </p>

                </div>

            @endif

        </div>

    </div>


    {{-- ROUTE SUMMARY --}}
    <div class="bg-white shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">

        <div class="px-6 py-4 border-b border-gray-200">

            <div class="flex justify-between items-center">

                <h2 class="text-lg font-medium text-gray-900">
                    {{ $route['uri'] }}
                </h2>


                @if($route['is_closure'])

                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                        Closure
                    </span>

                @else

                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                        Controller
                    </span>

                @endif

            </div>

        </div>


        <div class="px-6 py-6">

            <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-6">


                {{-- URI --}}
                <div>

                    <dt class="text-sm font-medium text-gray-500">
                        URI
                    </dt>

                    <dd class="mt-1 text-sm font-mono text-gray-900">
                        {{ $route['uri'] }}
                    </dd>

                </div>


                {{-- Methods --}}
                <div>

                    <dt class="text-sm font-medium text-gray-500">
                        HTTP Methods
                    </dt>

                    <dd class="mt-1 flex flex-wrap gap-1">

                        @foreach($route['methods'] as $method)

                            <span class="px-2 py-1 text-xs font-semibold rounded bg-blue-100 text-blue-800">
                                {{ $method }}
                            </span>

                        @endforeach

                    </dd>

                </div>


                {{-- Route Name --}}
                <div>

                    <dt class="text-sm font-medium text-gray-500">
                        Route Name
                    </dt>

                    <dd class="mt-1 text-sm text-gray-900">

                        @if($route['name'])

                            {{ $route['name'] }}

                        @else

                            <span class="text-gray-400">
                                No route name
                            </span>

                        @endif

                    </dd>

                </div>


                {{-- Domain --}}
                <div>

                    <dt class="text-sm font-medium text-gray-500">
                        Domain
                    </dt>

                    <dd class="mt-1 text-sm text-gray-900">
                        {{ $route['domain'] ?: 'Any domain' }}
                    </dd>

                </div>


                {{-- Controller --}}
                <div class="md:col-span-2">

                    <dt class="text-sm font-medium text-gray-500">
                        Controller
                    </dt>

                    <dd class="mt-1 text-sm font-mono text-gray-900 break-all">
                        {{ $route['controller'] }}
                    </dd>

                </div>


                {{-- Action --}}
                <div class="md:col-span-2">

                    <dt class="text-sm font-medium text-gray-500">
                        Action
                    </dt>

                    <dd class="mt-1 text-sm font-mono text-gray-900 break-all">
                        {{ $route['action'] }}
                    </dd>

                </div>


                {{-- Middleware --}}
                <div class="md:col-span-2">

                    <dt class="text-sm font-medium text-gray-500">
                        Middleware
                    </dt>

                    <dd class="mt-2">

                        @if(count($route['middleware']))

                            <div class="flex flex-wrap gap-2">

                                @foreach($route['middleware'] as $middleware)

                                    <span class="px-3 py-1 text-xs font-medium rounded-full bg-indigo-100 text-indigo-800">
                                        {{ $middleware }}
                                    </span>

                                @endforeach

                            </div>

                        @else

                            <span class="text-sm text-gray-400">
                                No middleware
                            </span>

                        @endif

                    </dd>

                </div>


                {{-- Parameters --}}
                <div class="md:col-span-2">

                    <dt class="text-sm font-medium text-gray-500">
                        Route Parameters
                    </dt>

                    <dd class="mt-2">

                        @if(count($route['parameters']))

                            <div class="flex flex-wrap gap-2">

                                @foreach($route['parameters'] as $parameter)

                                    <span class="px-3 py-1 text-xs font-medium rounded-full bg-purple-100 text-purple-800">
                                        {{ $parameter }}
                                    </span>

                                @endforeach

                            </div>

                        @else

                            <span class="text-sm text-gray-400">
                                No parameters
                            </span>

                        @endif

                    </dd>

                </div>


                {{-- Duplicate Name --}}
                @if($duplicateNameCount > 1)

                    <div>

                        <dt class="text-sm font-medium text-gray-500">
                            Duplicate Name Count
                        </dt>

                        <dd class="mt-1 text-sm font-semibold text-red-600">
                            {{ $duplicateNameCount }}
                        </dd>

                    </div>

                @endif


                {{-- Duplicate URI --}}
                @if($duplicateUriCount > 1)

                    <div>

                        <dt class="text-sm font-medium text-gray-500">
                            Duplicate URI / Method Count
                        </dt>

                        <dd class="mt-1 text-sm font-semibold text-red-600">
                            {{ $duplicateUriCount }}
                        </dd>

                    </div>

                @endif

            </dl>

        </div>

    </div>


    {{-- ROUTE INFORMATION --}}
    <div class="mt-6 bg-gray-900 rounded-lg shadow p-6">

        <h2 class="text-lg font-medium text-white mb-3">
            Route Information
        </h2>

        <div class="text-sm text-gray-300 space-y-2">

            <p>

                <span class="text-gray-500">
                    URI:
                </span>

                <span class="font-mono text-white">
                    {{ $route['uri'] }}
                </span>

            </p>


            <p>

                <span class="text-gray-500">
                    Action:
                </span>

                <span class="font-mono text-white">
                    {{ $route['action'] }}
                </span>

            </p>


            <p>

                <span class="text-gray-500">
                    Middleware count:
                </span>

                <span class="text-white">
                    {{ count($route['middleware']) }}
                </span>

            </p>


            <p>

                <span class="text-gray-500">
                    Parameter count:
                </span>

                <span class="text-white">
                    {{ count($route['parameters']) }}
                </span>

            </p>


            <p>

                <span class="text-gray-500">
                    Route type:
                </span>

                <span class="text-white">
                    {{ $route['is_closure'] ? 'Closure' : 'Controller' }}
                </span>

            </p>


            <p>

                <span class="text-gray-500">
                    Health:
                </span>

                @if($hasHealthIssue)

                    <span class="text-red-400">
                        Issue detected
                    </span>

                @elseif(!$route['is_closure'] && empty($route['name']))

                    <span class="text-yellow-400">
                        Warning
                    </span>

                @else

                    <span class="text-green-400">
                        Healthy
                    </span>

                @endif

            </p>

        </div>

    </div>


    {{-- BACK BUTTON --}}
    <div class="mt-6">

        <a
            href="{{ route('route-list') }}"
            class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700"
        >
            ← Back to Route List
        </a>

    </div>

</div>

@endsection