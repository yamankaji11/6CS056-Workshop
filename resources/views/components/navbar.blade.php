@php
    $link = 'rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 hover:text-white';
    $idle = 'text-gray-300';
    $active = 'bg-gray-700 text-white';
@endphp
<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-3 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a href="{{ url('/') }}" class="text-xl font-bold tracking-tight text-white">Training Institute</a>

        <div class="flex flex-wrap items-center gap-2">
            @auth
                <a href="{{ route('students.index') }}"
                   class="{{ $link }} {{ request()->routeIs('students.*') ? $active : $idle }}">Students</a>
                <a href="{{ route('courses.index') }}"
                   class="{{ $link }} {{ request()->routeIs('courses.*') ? $active : $idle }}">Courses</a>

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="{{ $link }} {{ $idle }} cursor-pointer">Log Out ({{ auth()->user()->name }})</button>
                </form>
            @endauth

            @guest
                <a href="{{ route('register') }}"
                   class="{{ $link }} {{ request()->routeIs('register') ? $active : $idle }}">Register</a>
                <a href="{{ route('login') }}"
                   class="{{ $link }} {{ request()->routeIs('login') ? $active : $idle }}">Login</a>
            @endguest
        </div>
    </div>
</nav>
