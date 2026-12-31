<x-layouts.app title="Create Task">
    <x-page-header
        title="Create Task"
        description="Add a new task to your task manager">
        <a href="{{ route('tasks.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">Back to tasks</a>
    </x-page-header>
    <div class="max-w-3xl rounded-lg border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf
            <x-form.input
                label="Task Title"
                name="title" />
            <div class="mb-5">
                <label for="description" class="mb-2 block text-sm font-medium text-slate-700">Description</label>
                <textarea id="description" name="description" rows="4" class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-5">
                <label for="status" class="mb-2 block text-sm font-medium text-slate-700">Status</label>
                <select id="status" name="status" class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    <option value="pending">Pending</option>
                    <option value="in_progress">In Progress</option>
                    <option value="completed">Completed</option>
                </select>
                @error('status')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <x-form.input
                label="Due Date"
                name="due_date"
                type="date" />
            <div class="flex items-center gap-3">
                <x-button type="submit">Save Task</x-button>
                <a href="{{ route('tasks.index') }}" class="rounded-md px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.app>