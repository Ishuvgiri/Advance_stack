@forelse ($courses as $course)
    <tr class="transition-colors hover:bg-gray-50">
        <td class="whitespace-nowrap px-4 py-3 text-gray-500">{{ $course->id }}</td>
        <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
        <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $course->duration }} wks</td>
        <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ number_format((float) $course->fee, 2) }}</td>
        <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $course->difficulty }}</td>
        <td class="whitespace-nowrap px-4 py-3">
            <span class="{{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' }} inline-flex rounded-full px-2.5 py-1 text-xs font-medium">
                {{ $course->is_active ? 'Active' : 'Inactive' }}
            </span>
        </td>
        <td class="whitespace-nowrap px-4 py-3 text-right">
            <div class="inline-flex items-center gap-2">
                <a href="{{ route('courses.show', $course) }}" class="rounded px-2 py-1 text-sm font-medium text-blue-700 hover:bg-blue-50 hover:text-blue-800">View</a>
                <a href="{{ route('courses.edit', $course) }}" class="rounded px-2 py-1 text-sm font-medium text-amber-700 hover:bg-amber-50 hover:text-amber-800">Edit</a>
                <form action="{{ route('courses.destroy', $course) }}" method="POST"
                onsubmit="return confirm('Delete this course?');">
                @csrf
                @method('DELETE')
                    <button type="submit" class="rounded px-2 py-1 text-sm font-medium text-red-700 hover:bg-red-50 hover:text-red-800">Delete</button>
                </form>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500">No courses found.</td>
    </tr>
@endforelse
