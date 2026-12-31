<x-layouts.app title="Edit Task">
    <x-page-header
        title="Edit Task"
        description="Update the details of your task">
        <a href="{{ route('tasks.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">Back to tasks</a>
    </x-page-header>
    <div class="max-w-3xl rounded-lg border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <form action="{{ route('tasks.update', $task) }}"
            method="POST">
            @csrf
            @method('PUT')
            <x-form.input
                label="Task Title"
                name="title"
                :value="$task->title" />
            <div class="mb-5">
                <label for="description" class="mb-2 block text-sm font-medium text-slate-700">Description</label>
                <textarea id="description" name="description" rows="4" class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">{{ old('description', $task->description) }}</textarea>
                @error('description')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-5">
                <label for="status" class="mb-2 block text-sm font-medium text-slate-700">Status</label>
                <select id="status" name="status" class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @foreach([
                    'pending' => 'Pending',
                    'in_progress' => 'In Progress',
                    'completed' => 'Completed'
                    ] as $value => $label)
                    <option value="{{ $value }}"
                        @selected(old('status', $task->status) === $value)>
                        {{ $label }}
                    </option>
                    @endforeach
                </select>
                @error('status')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <x-form.input
                label="Due Date"
                name="due_date"
                type="date"
                :value="$task->due_date?->format('Y-m-d') ?? ''" />
            <div class="flex items-center gap-3">
                <x-button type="submit">Update Task</x-button>
                <a href="{{ route('tasks.index') }}" class="rounded-md px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.app>