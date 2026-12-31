<nav class="bg-gray-900 text-white shadow-sm">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-4 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a class="text-xl font-semibold tracking-tight text-white" href="{{ route('courses.index') }}">Training Institute</a>
        <div class="flex flex-col gap-1 sm:flex-row sm:flex-wrap sm:items-center sm:gap-2">
            @auth
                <a class="{{ request()->routeIs('courses.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium transition-colors" href="{{ route('courses.index') }}">Courses</a>
                <a class="{{ request()->routeIs('students.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium transition-colors" href="{{ route('students.index') }}">Students</a>
                <form action="{{ route('logout') }}" method="POST" class="sm:ml-1">
                    @csrf
                    <button type="submit" class="w-full rounded-md px-3 py-2 text-left text-sm font-medium text-gray-300 transition-colors hover:bg-gray-800 hover:text-white sm:w-auto">Log Out</button>
                </form>
            @else
                <a class="{{ request()->routeIs('register*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium transition-colors" href="{{ route('register') }}">Register</a>
                <a class="{{ request()->routeIs('login*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium transition-colors" href="{{ route('login') }}">Login</a>
            @endauth
        </div>
    </div>
</nav>
