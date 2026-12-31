<x-layouts.app title="Task Details">
    <x-page-header
        title="Task Details"
        description="View information about this task">
        <a href="{{ route('tasks.edit', $task) }}" class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700">
            Edit Task
        </a>
    </x-page-header>
    <div class="max-w-3xl rounded-lg border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <h2 class="mb-6 text-xl font-semibold text-slate-900">{{ $task->title }}</h2>
        <dl class="grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Description</dt>
                <dd class="mt-1 whitespace-pre-line text-sm text-slate-800">{{ $task->description ?: 'No description provided.' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Status</dt>
                <dd class="mt-2">
                    <span @class([
                        'inline-flex rounded-full px-2.5 py-1 text-xs font-medium',
                        'bg-amber-100 text-amber-800' => $task->status === 'pending',
                        'bg-blue-100 text-blue-800' => $task->status === 'in_progress',
                        'bg-green-100 text-green-800' => $task->status === 'completed',
                    ])>
                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                    </span>
                </dd>
            </div>
            <div>
                <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Due Date</dt>
                <dd class="mt-1 text-sm text-slate-800">{{ $task->due_date?->format('M d, Y') ?? 'Not set' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Created At</dt>
                <dd class="mt-1 text-sm text-slate-800">{{ $task->created_at->format('M d, Y H:i') }}</dd>
            </div>
        </dl>
        <div class="mt-7 border-t border-slate-100 pt-4">
            <a href="{{ route('tasks.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">← Back to tasks</a>
        </div>
    </div>
</x-layouts.app>