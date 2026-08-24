<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        {{ config('app.name', 'Laravel') }}
        — @yield('title', 'Dashboard')
    </title>

    {{-- Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Optional Font Awesome --}}
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    @stack('styles')
</head>

<body class="bg-gray-50 text-gray-900 antialiased min-h-screen">

    {{-- ========================================================= --}}
    {{-- NAVBAR --}}
    {{-- ========================================================= --}}

    <nav class="bg-white shadow-sm border-b border-gray-200">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex justify-between items-center h-16">

                {{-- ================================================= --}}
                {{-- LOGO --}}
                {{-- ================================================= --}}

                <div class="flex items-center">

                    <a
                        href="{{ route('users.index') }}"
                        class="flex items-center gap-2 text-xl font-bold text-gray-900 hover:text-indigo-600 transition">
                        <span class="flex items-center justify-center w-9 h-9 rounded-lg bg-indigo-600 text-white">
                            <i class="fa-solid fa-code"></i>
                        </span>

                        <span>
                            Laravel 12 Demo
                        </span>
                    </a>

                </div>


                {{-- ================================================= --}}
                {{-- DESKTOP NAVIGATION --}}
                {{-- ================================================= --}}

                <div class="hidden sm:flex items-center gap-2">

                    {{-- Users --}}
                    <a
                        href="{{ route('users.index') }}"
                        class="
                            inline-flex items-center gap-2
                            px-4 py-2
                            rounded-lg
                            text-sm font-medium
                            transition
                            {{ request()->routeIs('users.*')
                                ? 'bg-indigo-50 text-indigo-700'
                                : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}
                        ">
                        <i class="fa-solid fa-users"></i>
                        <span>Users</span>
                    </a>


                    {{-- Route List --}}
                    <a
                        href="{{ route('route-list') }}"
                        class="
                            inline-flex items-center gap-2
                            px-4 py-2
                            rounded-lg
                            text-sm font-medium
                            transition
                            {{ request()->routeIs('route-list')
                                ? 'bg-indigo-50 text-indigo-700'
                                : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}
                        ">
                        <i class="fa-solid fa-route"></i>
                        <span>Route List</span>
                    </a>


                    {{-- Activity Log --}}
                    <a
                        href="{{ route('activity.log') }}"
                        class="
                            inline-flex items-center gap-2
                            px-4 py-2
                            rounded-lg
                            text-sm font-medium
                            transition
                            {{ request()->routeIs('activity.log')
                                ? 'bg-indigo-50 text-indigo-700'
                                : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}
                        ">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        <span>Activity Log</span>
                    </a>

                </div>


                {{-- ================================================= --}}
                {{-- MOBILE MENU BUTTON --}}
                {{-- ================================================= --}}

                <button
                    type="button"
                    id="mobile-menu-button"
                    class="sm:hidden inline-flex items-center justify-center p-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-900 focus:outline-none"
                    aria-label="Open menu">
                    <i class="fa-solid fa-bars text-lg"></i>
                </button>

            </div>


            {{-- ================================================= --}}
            {{-- MOBILE NAVIGATION --}}
            {{-- ================================================= --}}

            <div
                id="mobile-menu"
                class="hidden sm:hidden pb-4">

                <div class="space-y-1 pt-2">

                    {{-- Users --}}
                    <a
                        href="{{ route('users.index') }}"
                        class="
                            flex items-center gap-3
                            px-4 py-3
                            rounded-lg
                            text-sm font-medium
                            transition
                            {{ request()->routeIs('users.*')
                                ? 'bg-indigo-50 text-indigo-700'
                                : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}
                        ">
                        <i class="fa-solid fa-users w-5"></i>
                        Users
                    </a>


                    {{-- Route List --}}
                    <a
                        href="{{ route('route-list') }}"
                        class="
                            flex items-center gap-3
                            px-4 py-3
                            rounded-lg
                            text-sm font-medium
                            transition
                            {{ request()->routeIs('route-list')
                                ? 'bg-indigo-50 text-indigo-700'
                                : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}
                        ">
                        <i class="fa-solid fa-route w-5"></i>
                        Route List
                    </a>


                    {{-- Activity Log --}}
                    <a
                        href="{{ route('activity.log') }}"
                        class="
                            flex items-center gap-3
                            px-4 py-3
                            rounded-lg
                            text-sm font-medium
                            transition
                            {{ request()->routeIs('activity.log')
                                ? 'bg-indigo-50 text-indigo-700'
                                : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}
                        ">
                        <i class="fa-solid fa-clock-rotate-left w-5"></i>
                        Activity Log
                    </a>

                </div>

            </div>

        </div>

    </nav>


    {{-- ========================================================= --}}
    {{-- FLASH MESSAGES --}}
    {{-- ========================================================= --}}

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">

        {{-- Success Message --}}
        @if(session('success'))

        <div
            class="mb-4 flex items-center gap-3 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-800">
            <i class="fa-solid fa-circle-check"></i>

            <span class="text-sm font-medium">
                {{ session('success') }}
            </span>
        </div>

        @endif


        {{-- Error Message --}}
        @if(session('error'))

        <div
            class="mb-4 flex items-center gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-800">
            <i class="fa-solid fa-circle-exclamation"></i>

            <span class="text-sm font-medium">
                {{ session('error') }}
            </span>
        </div>

        @endif


        {{-- Validation Errors --}}
        @if($errors->any())

        <div
            class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-800">

            <div class="flex items-center gap-2 font-semibold mb-2">
                <i class="fa-solid fa-triangle-exclamation"></i>
                Please fix the following errors:
            </div>

            <ul class="list-disc list-inside text-sm space-y-1">

                @foreach($errors->all() as $error)

                <li>
                    {{ $error }}
                </li>

                @endforeach

            </ul>

        </div>

        @endif

    </div>


    {{-- ========================================================= --}}
    {{-- MAIN CONTENT --}}
    {{-- ========================================================= --}}

    <main class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">

        @yield('content')

    </main>


    {{-- ========================================================= --}}
    {{-- FOOTER --}}
    {{-- ========================================================= --}}

    <footer class="border-t border-gray-200 bg-white mt-10">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col sm:flex-row justify-between items-center gap-3 py-5">

                <p class="text-sm text-gray-500">
                    © {{ date('Y') }}
                    {{ config('app.name', 'Laravel') }}.
                    All rights reserved.
                </p>

                <p class="text-sm text-gray-400">
                    Laravel {{ Illuminate\Foundation\Application::VERSION }}
                </p>

            </div>

        </div>

    </footer>


    {{-- ========================================================= --}}
    {{-- MOBILE MENU SCRIPT --}}
    {{-- ========================================================= --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const menuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');

            if (menuButton && mobileMenu) {

                menuButton.addEventListener('click', function() {

                    mobileMenu.classList.toggle('hidden');

                    const icon = menuButton.querySelector('i');

                    if (mobileMenu.classList.contains('hidden')) {

                        icon.classList.remove('fa-xmark');
                        icon.classList.add('fa-bars');

                    } else {

                        icon.classList.remove('fa-bars');
                        icon.classList.add('fa-xmark');

                    }

                });

            }

        });
    </script>


    @stack('scripts')

</body>

</html>