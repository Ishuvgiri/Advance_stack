<x-layouts.app title="All Tasks">
    <x-page-header
        title="All Tasks"
        description="Manage and track your tasks">
        <a href="{{ route('tasks.create') }}" class="inline-flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
            + Create Task
        </a>
    </x-page-header>
    @if (session('success'))
        <x-alert>{{ session('success') }}</x-alert>
    @endif
    <div class="mb-4">
        <label for="task-search" class="sr-only">Search tasks</label>
        <input
            id="task-search"
            type="search"
            data-task-search
            placeholder="Search..."
            class="block w-full rounded-md border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
    </div>
    @if ($tasks->isEmpty())
        <div class="rounded-lg border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
            <h2 class="text-base font-semibold text-slate-900">No tasks found</h2>
            <p class="mt-1 text-sm text-slate-500">Create your first task to get started.</p>
        </div>
    @else
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($tasks as $task)
                <article
                    data-task-card
                    data-search="{{ mb_strtolower($task->title.' '.$task->description.' '.$task->status) }}"
                    class="flex min-w-0 flex-col rounded-lg border border-slate-200 bg-white p-4 shadow-sm transition hover:shadow-md">
                    <h2 class="truncate text-sm font-semibold text-slate-800" title="{{ $task->title }}">
                        {{ $task->title }}
                    </h2>
                    <p class="mt-2 min-h-5 truncate text-xs text-slate-500">
                        {{ $task->description ?: 'No description provided.' }}
                    </p>
                    <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
                        <span @class([
                            'inline-flex rounded-full px-2.5 py-1 text-xs font-medium',
                            'bg-amber-100 text-amber-800' => $task->status === 'pending',
                            'bg-blue-100 text-blue-800' => $task->status === 'in_progress',
                            'bg-green-100 text-green-800' => $task->status === 'completed',
                        ])>
                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                        </span>
                        <span class="text-xs text-slate-500">
                            Due: {{ $task->due_date?->format('M d, Y') ?? 'Not set' }}
                        </span>
                    </div>
                    <div class="mt-4 flex items-center gap-2 border-t border-slate-100 pt-3">
                        <a href="{{ route('tasks.show', $task) }}" class="rounded border border-slate-200 px-2.5 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500">View</a>
                        <a href="{{ route('tasks.edit', $task) }}" class="rounded bg-blue-600 px-2.5 py-1.5 text-xs font-medium text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">Edit</a>
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="ml-auto" onsubmit="return confirm('Delete this task?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded bg-red-50 px-2.5 py-1.5 text-xs font-medium text-red-700 transition hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500">Delete</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
        <p data-search-empty class="mt-8 hidden text-center text-sm text-slate-500" role="status">
            No tasks match your search.
        </p>
    @endif
</x-layouts.app>