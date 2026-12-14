@php
    $linkClass = 'block rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-gray-700 hover:text-white';
    $activeClass = 'block rounded-md px-3 py-2 text-sm font-medium bg-gray-700 text-white';
@endphp

<nav class="bg-gray-900 text-white">

    <div class="mx-auto flex flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:max-w-6xl lg:px-8">

        <a href="{{ route('students.index') }}" class="text-lg font-semibold tracking-tight text-white">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center gap-1 md:gap-2">

            @auth
                <span class="px-3 py-2 text-sm text-gray-400">
                    Welcome, {{ auth()->user()->name }}
                </span>

                <a href="{{ route('students.index') }}"
                   class="{{ request()->routeIs('students.*') ? $activeClass : $linkClass }}">
                    Students
                </a>

                <a href="{{ route('courses.index') }}"
                   class="{{ request()->routeIs('courses.*') ? $activeClass : $linkClass }}">
                    Courses
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="{{ $linkClass }} cursor-pointer">
                        Logout
                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}"
                   class="{{ request()->routeIs('login') ? $activeClass : $linkClass }}">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="{{ request()->routeIs('register') ? $activeClass : $linkClass }}">
                    Register
                </a>
            @endguest

        </div>

    </div>

</nav>
