<aside class="flex w-full flex-col bg-slate-900 px-4 py-5 text-white sm:px-6 lg:min-h-screen lg:w-56 lg:flex-none lg:px-4">
    <a href="{{ route('tasks.index') }}" class="mb-5 flex items-center gap-3 px-2 lg:mb-10">
        <span class="flex size-9 items-center justify-center rounded-lg bg-blue-600 text-sm font-bold tracking-wide">TM</span>
        <span class="text-lg font-semibold">Task Manager</span>
    </a>
    <nav aria-label="Main navigation" class="flex gap-2 lg:flex-col">
        <a href="{{ route('tasks.index') }}"
            @class([
                'rounded-md px-3 py-2.5 text-sm font-medium transition-colors',
                'bg-slate-800 text-white' => request()->routeIs('tasks.index', 'tasks.show', 'tasks.edit'),
                'text-slate-300 hover:bg-slate-800 hover:text-white' => ! request()->routeIs('tasks.index', 'tasks.show', 'tasks.edit'),
            ])>
            Tasks
        </a>
        <a href="{{ route('tasks.create') }}"
            @class([
                'rounded-md px-3 py-2.5 text-sm font-medium transition-colors',
                'bg-slate-800 text-white' => request()->routeIs('tasks.create'),
                'text-slate-300 hover:bg-slate-800 hover:text-white' => ! request()->routeIs('tasks.create'),
            ])>
            Create Task
        </a>
    </nav>
    <div class="mt-6 hidden border-t border-slate-700 pt-4 text-xs text-slate-400 lg:mt-auto lg:block">
        Personal workspace
    </div>
</aside>