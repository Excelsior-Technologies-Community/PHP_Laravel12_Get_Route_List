@extends('layouts.app')

@section('title', 'Route Manager')

@section('content')

<div class="min-h-screen bg-slate-50">

    {{-- ========================================================= --}}
    {{-- PAGE CONTAINER --}}
    {{-- ========================================================= --}}

    <div class="px-4 sm:px-6 lg:px-8 py-6 lg:py-8">

        {{-- ========================================================= --}}
        {{-- HEADER --}}
        {{-- ========================================================= --}}

        <div class="mb-8">

            <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-5">

                <div>

                    <div class="flex items-center gap-3">

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-600 shadow-lg shadow-indigo-200">

                            <svg
                                class="w-6 h-6 text-white"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />

                            </svg>

                        </div>

                        <div>

                            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                                Route Manager
                            </h1>

                            <p class="mt-1 text-sm text-slate-500">
                                Inspect, analyze, filter and manage your Laravel application routes.
                            </p>

                        </div>

                    </div>

                </div>


                {{-- Header Actions --}}

                <div class="flex flex-wrap items-center gap-2">

                    <a
                        href="{{ route('route-cache') }}"
                        class="inline-flex items-center gap-2 rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800">

                        <svg
                            class="w-4 h-4"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />

                        </svg>

                        Route Cache

                    </a>


                    <a
                        href="{{ route('route-list.export.csv', request()->query()) }}"
                        class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">

                        <svg
                            class="w-4 h-4"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2h-5l-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z" />

                        </svg>

                        CSV

                    </a>


                    <a
                        href="{{ route('route-list.export.json', request()->query()) }}"
                        class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">

                        <svg
                            class="w-4 h-4"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />

                        </svg>

                        JSON

                    </a>


                    <a
                        href="{{ route('route-list.print', request()->query()) }}"
                        target="_blank"
                        class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">

                        <svg
                            class="w-4 h-4"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6v-8z" />

                        </svg>

                        Print

                    </a>

                </div>

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- FLASH MESSAGES --}}
        {{-- ========================================================= --}}

        @if(session('success'))

        <div class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4">

            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-100">

                <svg
                    class="h-5 w-5 text-emerald-600"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24">

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M5 13l4 4L19 7" />

                </svg>

            </div>

            <div>

                <p class="font-semibold text-emerald-900">
                    Success
                </p>

                <p class="mt-1 text-sm text-emerald-700">
                    {{ session('success') }}
                </p>

            </div>

        </div>

        @endif


        @if(session('error'))

        <div class="mb-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4">

            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-red-100">

                <svg
                    class="h-5 w-5 text-red-600"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24">

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M6 18L18 6M6 6l12 12" />

                </svg>

            </div>

            <div>

                <p class="font-semibold text-red-900">
                    Error
                </p>

                <p class="mt-1 text-sm text-red-700">
                    {{ session('error') }}
                </p>

            </div>

        </div>

        @endif


        {{-- ========================================================= --}}
        {{-- PRIMARY STATISTICS --}}
        {{-- ========================================================= --}}

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">

            {{-- Total --}}

            <div class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-sm font-medium text-slate-500">
                            Total Routes
                        </p>

                        <p class="mt-2 text-3xl font-bold text-slate-900">
                            {{ $statistics['total'] }}
                        </p>

                        <p class="mt-2 text-xs text-slate-400">
                            Registered application routes
                        </p>

                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50">

                        <svg
                            class="h-6 w-6 text-indigo-600"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />

                        </svg>

                    </div>

                </div>

            </div>


            {{-- GET --}}

            <div class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-sm font-medium text-slate-500">
                            GET Routes
                        </p>

                        <p class="mt-2 text-3xl font-bold text-blue-600">
                            {{ $statistics['get'] }}
                        </p>

                        <p class="mt-2 text-xs text-slate-400">
                            Read / display endpoints
                        </p>

                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50">

                        <span class="text-sm font-bold text-blue-600">
                            GET
                        </span>

                    </div>

                </div>

            </div>


            {{-- POST --}}

            <div class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-sm font-medium text-slate-500">
                            POST Routes
                        </p>

                        <p class="mt-2 text-3xl font-bold text-emerald-600">
                            {{ $statistics['post'] }}
                        </p>

                        <p class="mt-2 text-xs text-slate-400">
                            Create / submit endpoints
                        </p>

                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50">

                        <span class="text-sm font-bold text-emerald-600">
                            POST
                        </span>

                    </div>

                </div>

            </div>


            {{-- DELETE --}}

            <div class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">

                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-sm font-medium text-slate-500">
                            DELETE Routes
                        </p>

                        <p class="mt-2 text-3xl font-bold text-red-600">
                            {{ $statistics['delete'] }}
                        </p>

                        <p class="mt-2 text-xs text-slate-400">
                            Delete endpoints
                        </p>

                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50">

                        <span class="text-sm font-bold text-red-600">
                            DEL
                        </span>

                    </div>

                </div>

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- SECONDARY STATISTICS --}}
        {{-- ========================================================= --}}

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

                <p class="text-sm font-medium text-slate-500">
                    PUT / PATCH
                </p>

                <div class="mt-2 flex items-end justify-between">

                    <p class="text-2xl font-bold text-amber-600">
                        {{ $statistics['put_patch'] }}
                    </p>

                    <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">
                        UPDATE
                    </span>

                </div>

            </div>


            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

                <p class="text-sm font-medium text-slate-500">
                    With Middleware
                </p>

                <div class="mt-2 flex items-end justify-between">

                    <p class="text-2xl font-bold text-indigo-600">
                        {{ $statistics['middleware'] }}
                    </p>

                    <span class="rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700">
                        PROTECTED
                    </span>

                </div>

            </div>


            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

                <p class="text-sm font-medium text-slate-500">
                    Named Routes
                </p>

                <div class="mt-2 flex items-end justify-between">

                    <p class="text-2xl font-bold text-purple-600">
                        {{ $statistics['named'] }}
                    </p>

                    <span class="rounded-full bg-purple-50 px-2.5 py-1 text-xs font-semibold text-purple-700">
                        NAMED
                    </span>

                </div>

            </div>


            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

                <p class="text-sm font-medium text-slate-500">
                    Closure Routes
                </p>

                <div class="mt-2 flex items-end justify-between">

                    <p class="text-2xl font-bold text-slate-700">
                        {{ $statistics['closure'] }}
                    </p>

                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">
                        CLOSURE
                    </span>

                </div>

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- ROUTE HEALTH --}}
        {{-- ========================================================= --}}

        <div class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-5 py-5 sm:px-6">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                    <div>

                        <div class="flex items-center gap-2">

                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100">

                                <svg
                                    class="h-5 w-5 text-slate-600"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />

                                </svg>

                            </div>

                            <h2 class="text-lg font-bold text-slate-900">
                                Route Health
                            </h2>

                        </div>

                        <p class="mt-1 text-sm text-slate-500">
                            Monitor possible configuration issues in your application routes.
                        </p>

                    </div>


                    @if($statistics['health_issues'] > 0)

                    <span class="inline-flex w-fit items-center gap-2 rounded-full bg-red-50 px-3 py-1.5 text-xs font-bold text-red-700">

                        <span class="h-2 w-2 rounded-full bg-red-500"></span>

                        {{ $statistics['health_issues'] }} issue(s) detected

                    </span>

                    @else

                    <span class="inline-flex w-fit items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">

                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>

                        All routes healthy

                    </span>

                    @endif

                </div>

            </div>


            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-px bg-slate-100">

                {{-- Duplicate Names --}}

                <a
                    href="{{ route('route-list', ['health' => 'issues']) }}"
                    class="bg-white p-5 transition hover:bg-red-50">

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-sm font-medium text-slate-500">
                                Duplicate Names
                            </p>

                            <p class="mt-2 text-2xl font-bold text-red-600">
                                {{ $statistics['duplicate_names'] }}
                            </p>

                        </div>

                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-red-50">

                            <svg
                                class="h-5 w-5 text-red-600"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 9v2m0 4h.01M5.07 19h13.86a2 2 0 001.73-3L13.73 4a2 2 0 00-3.46 0L3.34 16a2 2 0 001.73 3z" />

                            </svg>

                        </div>

                    </div>

                </a>


                {{-- Duplicate URI --}}

                <a
                    href="{{ route('route-list', ['health' => 'issues']) }}"
                    class="bg-white p-5 transition hover:bg-orange-50">

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-sm font-medium text-slate-500">
                                Duplicate URI / Method
                            </p>

                            <p class="mt-2 text-2xl font-bold text-orange-600">
                                {{ $statistics['duplicate_uris'] }}
                            </p>

                        </div>

                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-orange-50">

                            <span class="text-xs font-bold text-orange-600">
                                URI
                            </span>

                        </div>

                    </div>

                </a>


                {{-- Unnamed --}}

                <a
                    href="{{ route('route-list', ['health' => 'unnamed']) }}"
                    class="bg-white p-5 transition hover:bg-amber-50">

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-sm font-medium text-slate-500">
                                Unnamed Controllers
                            </p>

                            <p class="mt-2 text-2xl font-bold text-amber-600">
                                {{ $statistics['unnamed_controller'] }}
                            </p>

                        </div>

                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-amber-50">

                            <span class="text-lg text-amber-600">
                                ?
                            </span>

                        </div>

                    </div>

                </a>


                {{-- No Middleware --}}

                <a
                    href="{{ route('route-list', ['health' => 'no-middleware']) }}"
                    class="bg-white p-5 transition hover:bg-indigo-50">

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-sm font-medium text-slate-500">
                                Without Middleware
                            </p>

                            <p class="mt-2 text-2xl font-bold text-indigo-600">
                                {{ $statistics['without_middleware'] }}
                            </p>

                        </div>

                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-50">

                            <svg
                                class="h-5 w-5 text-indigo-600"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2h-1V7a5 5 0 00-10 0v4H6a2 2 0 00-2 2v6a2 2 0 002 2z" />

                            </svg>

                        </div>

                    </div>

                </a>

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- FILTER PANEL --}}
        {{-- ========================================================= --}}

        <div class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-5 py-5 sm:px-6">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                    <div>

                        <div class="flex items-center gap-2">

                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-50">

                                <svg
                                    class="h-5 w-5 text-indigo-600"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414A1 1 0 0014 14.414V19l-4 2v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />

                                </svg>

                            </div>

                            <h2 class="text-lg font-bold text-slate-900">
                                Filter & Sort
                            </h2>

                        </div>

                        <p class="mt-1 text-sm text-slate-500">
                            Narrow down routes and organize results.
                        </p>

                    </div>


                    @if(request()->hasAny([
                    'search',
                    'method',
                    'middleware',
                    'controller',
                    'health',
                    'per_page',
                    'sort',
                    'direction'
                    ]))

                    <a
                        href="{{ route('route-list') }}"
                        class="inline-flex items-center gap-1.5 text-sm font-semibold text-red-600 hover:text-red-700">

                        <svg
                            class="h-4 w-4"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />

                        </svg>

                        Clear Filters

                    </a>

                    @endif

                </div>

            </div>


            <form
                method="GET"
                action="{{ route('route-list') }}"
                class="p-5 sm:p-6">

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">


                    {{-- Search --}}

                    <div class="xl:col-span-2">

                        <label
                            for="search"
                            class="mb-1.5 block text-sm font-semibold text-slate-700">

                            Search Routes

                        </label>

                        <div class="relative">

                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">

                                <svg
                                    class="h-5 w-5 text-slate-400"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M21 21l-4.35-4.35m1.35-5.65a7 7 0 11-14 0 7 7 0 0114 0z" />

                                </svg>

                            </div>

                            <input
                                type="text"
                                id="search"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Search URI, route name, controller or middleware..."
                                class="w-full rounded-lg border border-slate-300 bg-white py-2.5 pl-10 pr-4 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        </div>

                    </div>


                    {{-- Method --}}

                    <div>

                        <label
                            for="method"
                            class="mb-1.5 block text-sm font-semibold text-slate-700">

                            HTTP Method

                        </label>

                        <select
                            id="method"
                            name="method"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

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
                                {{ request('method') === $httpMethod ? 'selected' : '' }}>

                                {{ $httpMethod }}

                            </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- Health --}}

                    <div>

                        <label
                            for="health"
                            class="mb-1.5 block text-sm font-semibold text-slate-700">

                            Route Health

                        </label>

                        <select
                            id="health"
                            name="health"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                            <option value="">
                                All Routes
                            </option>

                            <option
                                value="issues"
                                {{ request('health') === 'issues' ? 'selected' : '' }}>

                                Routes With Issues

                            </option>

                            <option
                                value="unnamed"
                                {{ request('health') === 'unnamed' ? 'selected' : '' }}>

                                Unnamed Controllers

                            </option>

                            <option
                                value="no-middleware"
                                {{ request('health') === 'no-middleware' ? 'selected' : '' }}>

                                Without Middleware

                            </option>

                        </select>

                    </div>


                    {{-- Middleware --}}

                    <div>

                        <label
                            for="middleware"
                            class="mb-1.5 block text-sm font-semibold text-slate-700">

                            Middleware

                        </label>

                        <select
                            id="middleware"
                            name="middleware"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                            <option value="">
                                All Middleware
                            </option>

                            @foreach($middlewareOptions as $middleware)

                            <option
                                value="{{ $middleware }}"
                                {{ request('middleware') === $middleware ? 'selected' : '' }}>

                                {{ $middleware }}

                            </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- Controller --}}

                    <div>

                        <label
                            for="controller"
                            class="mb-1.5 block text-sm font-semibold text-slate-700">

                            Controller

                        </label>

                        <select
                            id="controller"
                            name="controller"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                            <option value="">
                                All Controllers
                            </option>

                            @foreach($controllerOptions as $controller)

                            <option
                                value="{{ $controller }}"
                                {{ request('controller') === $controller ? 'selected' : '' }}>

                                {{ class_basename($controller) }}

                            </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- Per Page --}}

                    <div>

                        <label
                            for="per_page"
                            class="mb-1.5 block text-sm font-semibold text-slate-700">

                            Routes Per Page

                        </label>

                        <select
                            id="per_page"
                            name="per_page"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                            @foreach([5, 10, 25, 50, 100] as $size)

                            <option
                                value="{{ $size }}"
                                {{ $perPage == $size ? 'selected' : '' }}>

                                {{ $size }} routes

                            </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- Sort --}}

                    <div>

                        <label
                            for="sort"
                            class="mb-1.5 block text-sm font-semibold text-slate-700">

                            Sort By

                        </label>

                        <select
                            id="sort"
                            name="sort"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                            <option
                                value="uri"
                                {{ $sort === 'uri' ? 'selected' : '' }}>

                                URI

                            </option>

                            <option
                                value="name"
                                {{ $sort === 'name' ? 'selected' : '' }}>

                                Name

                            </option>

                            <option
                                value="method"
                                {{ $sort === 'method' ? 'selected' : '' }}>

                                Method

                            </option>

                            <option
                                value="controller"
                                {{ $sort === 'controller' ? 'selected' : '' }}>

                                Controller

                            </option>

                        </select>

                    </div>


                    {{-- Direction --}}

                    <div>

                        <label
                            for="direction"
                            class="mb-1.5 block text-sm font-semibold text-slate-700">

                            Direction

                        </label>

                        <select
                            id="direction"
                            name="direction"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                            <option
                                value="asc"
                                {{ $direction === 'asc' ? 'selected' : '' }}>

                                ↑ Ascending

                            </option>

                            <option
                                value="desc"
                                {{ $direction === 'desc' ? 'selected' : '' }}>

                                ↓ Descending

                            </option>

                        </select>

                    </div>

                </div>


                {{-- Form Actions --}}

                <div class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-2">

                    <a
                        href="{{ route('route-list') }}"
                        class="inline-flex justify-center items-center rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">

                        Reset

                    </a>

                    <button
                        type="submit"
                        class="inline-flex justify-center items-center gap-2 rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">

                        <svg
                            class="h-4 w-4"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414A1 1 0 0014 14.414V19l-4 2v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />

                        </svg>

                        Apply Filters

                    </button>

                </div>

            </form>

        </div>


        {{-- ========================================================= --}}
        {{-- RESULT HEADER --}}
        {{-- ========================================================= --}}

        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <h2 class="text-lg font-bold text-slate-900">
                    Application Routes
                </h2>

                <p class="mt-0.5 text-sm text-slate-500">

                    Showing

                    <span class="font-semibold text-slate-700">
                        {{ $routes->firstItem() ?? 0 }}
                    </span>

                    –

                    <span class="font-semibold text-slate-700">
                        {{ $routes->lastItem() ?? 0 }}
                    </span>

                    of

                    <span class="font-semibold text-slate-700">
                        {{ $routes->total() }}
                    </span>

                    routes

                </p>

            </div>


            <div class="flex items-center gap-2 text-xs text-slate-500">

                <span>
                    Sorted by
                </span>

                <span class="rounded-md bg-slate-100 px-2.5 py-1 font-semibold text-slate-700">

                    {{ ucfirst($sort) }}

                </span>

                <span class="rounded-md bg-indigo-50 px-2.5 py-1 font-semibold text-indigo-700">

                    {{ strtoupper($direction) }}

                </span>

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- ROUTE TABLE --}}
        {{-- ========================================================= --}}

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="overflow-x-auto">

                <table class="min-w-full divide-y divide-slate-200">

                    <thead class="bg-slate-50">

                        <tr>

                            <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Method
                            </th>

                            <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                URI
                            </th>

                            <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Route Name
                            </th>

                            <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Action
                            </th>

                            <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Middleware
                            </th>

                            <th class="px-5 py-4 text-center text-xs font-bold uppercase tracking-wider text-slate-500">
                                Health
                            </th>

                            <th class="px-5 py-4 text-center text-xs font-bold uppercase tracking-wider text-slate-500">
                                Details
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-slate-100">

                        @forelse($routes as $route)

                        @php

                        $duplicateName =
                        !empty($route['name'])
                        &&
                        isset(
                        $duplicateRouteNames[$route['name']]
                        );

                        $routeKey =
                        implode('|', $route['methods'])
                        . '|'
                        . $route['uri'];

                        $duplicateUri =
                        isset(
                        $duplicateRouteUris[$routeKey]
                        );

                        @endphp


                        <tr class="group transition hover:bg-slate-50">


                            {{-- Method --}}

                            <td class="px-5 py-4 whitespace-nowrap">

                                <div class="flex flex-wrap gap-1.5">

                                    @foreach($route['methods'] as $httpMethod)

                                    @php

                                    $methodClasses = match($httpMethod) {

                                    'GET' =>
                                    'bg-blue-50 text-blue-700 ring-blue-600/10',

                                    'POST' =>
                                    'bg-emerald-50 text-emerald-700 ring-emerald-600/10',

                                    'PUT', 'PATCH' =>
                                    'bg-amber-50 text-amber-700 ring-amber-600/10',

                                    'DELETE' =>
                                    'bg-red-50 text-red-700 ring-red-600/10',

                                    default =>
                                    'bg-slate-100 text-slate-700 ring-slate-600/10',

                                    };

                                    @endphp

                                    <span
                                        class="inline-flex items-center rounded-md px-2 py-1 text-[11px] font-bold ring-1 ring-inset {{ $methodClasses }}">

                                        {{ $httpMethod }}

                                    </span>

                                    @endforeach

                                </div>

                            </td>


                            {{-- URI --}}

                            <td class="px-5 py-4 whitespace-nowrap">

                                <div class="flex items-center gap-2">

                                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-slate-500">

                                        <svg
                                            class="h-4 w-4"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24">

                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M13 7h6m0 0v6m0-6l-8 8-4-4-6 6" />

                                        </svg>

                                    </span>

                                    <span class="font-mono text-sm font-medium text-slate-800">

                                        {{ $route['uri'] }}

                                    </span>

                                </div>

                            </td>


                            {{-- Name --}}

                            <td class="px-5 py-4 whitespace-nowrap">

                                @if($route['name'])

                                <span class="inline-flex rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700">

                                    {{ $route['name'] }}

                                </span>

                                @else

                                <span class="text-sm text-slate-400">
                                    —
                                </span>

                                @endif

                            </td>


                            {{-- Action --}}

                            <td class="px-5 py-4">

                                <div
                                    class="max-w-xs truncate font-mono text-xs text-slate-500"
                                    title="{{ $route['action'] }}">

                                    {{ $route['action'] }}

                                </div>

                            </td>


                            {{-- Middleware --}}

                            <td class="px-5 py-4">

                                @if(count($route['middleware']))

                                <div class="max-w-xs">

                                    <div class="flex flex-wrap gap-1">

                                        @foreach(array_slice($route['middleware'], 0, 3) as $middleware)

                                        <span class="rounded bg-slate-100 px-2 py-1 text-[11px] font-medium text-slate-600">

                                            {{ $middleware }}

                                        </span>

                                        @endforeach

                                        @if(count($route['middleware']) > 3)

                                        <span class="rounded bg-indigo-50 px-2 py-1 text-[11px] font-bold text-indigo-600">

                                            +{{ count($route['middleware']) - 3 }}

                                        </span>

                                        @endif

                                    </div>

                                </div>

                                @else

                                <span class="text-sm text-slate-400">
                                    —
                                </span>

                                @endif

                            </td>


                            {{-- Health --}}

                            <td class="px-5 py-4 text-center whitespace-nowrap">

                                @if($duplicateName || $duplicateUri)

                                <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-2.5 py-1 text-xs font-bold text-red-700">

                                    <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>

                                    Issue

                                </span>

                                @elseif(
                                !$route['is_closure']
                                && empty($route['name'])
                                )

                                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-bold text-amber-700">

                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>

                                    Warning

                                </span>

                                @else

                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700">

                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>

                                    Healthy

                                </span>

                                @endif

                            </td>


                            {{-- Details --}}

                            <td class="px-5 py-4 text-center whitespace-nowrap">

                                <a
                                    href="{{ route('route-list.show', $route['route_index']) }}"
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-50 px-3 py-2 text-xs font-bold text-indigo-700 transition hover:bg-indigo-100">

                                    View

                                    <svg
                                        class="h-3.5 w-3.5"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24">

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 5l7 7-7 7" />

                                    </svg>

                                </a>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td
                                colspan="7"
                                class="px-6 py-16 text-center">

                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-slate-100">

                                    <svg
                                        class="h-8 w-8 text-slate-400"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24">

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />

                                    </svg>

                                </div>

                                <h3 class="mt-4 text-sm font-bold text-slate-900">
                                    No routes found
                                </h3>

                                <p class="mt-1 text-sm text-slate-500">
                                    Try changing your filters or search criteria.
                                </p>

                                <a
                                    href="{{ route('route-list') }}"
                                    class="mt-4 inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">

                                    Clear Filters

                                </a>

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- ===================================================== --}}
            {{-- PAGINATION --}}
            {{-- ===================================================== --}}

            @if($routes->hasPages())

            <div class="border-t border-slate-100 bg-white px-5 py-4">

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                    <p class="text-sm text-slate-500">

                        Page

                        <span class="font-semibold text-slate-700">
                            {{ $routes->currentPage() }}
                        </span>

                        of

                        <span class="font-semibold text-slate-700">
                            {{ $routes->lastPage() }}
                        </span>

                    </p>

                    <div>
                        {{ $routes->onEachSide(2)->links() }}
                    </div>

                </div>

            </div>

            @endif

        </div>


        {{-- ========================================================= --}}
        {{-- FOOTER SUMMARY --}}
        {{-- ========================================================= --}}

        <div class="mt-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs text-slate-400">

            <p>
                Laravel Route Management Dashboard
            </p>

            <p>
                Total {{ $statistics['total'] }} routes registered
            </p>

        </div>

    </div>

</div>

@endsection