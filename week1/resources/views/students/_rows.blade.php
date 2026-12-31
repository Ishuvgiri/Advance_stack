@forelse ($students as $student)
    <tr class="transition-colors hover:bg-gray-50">
        <td class="whitespace-nowrap px-4 py-3 text-gray-500">{{ $student->id }}</td>
        <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">{{ $student->name }}</td>
        <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $student->email }}</td>
        <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $student->phone }}</td>
        <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $student->date_of_birth->format('d M Y') }}</td>
        <td class="whitespace-nowrap px-4 py-3 text-right">
            <div class="inline-flex items-center gap-2">
                <a href="{{ route('students.show', $student) }}" class="rounded px-2 py-1 text-sm font-medium text-blue-700 hover:bg-blue-50 hover:text-blue-800">View</a>
                <a href="{{ route('students.edit', $student) }}" class="rounded px-2 py-1 text-sm font-medium text-amber-700 hover:bg-amber-50 hover:text-amber-800">Edit</a>
                <form action="{{ route('students.destroy', $student) }}" method="POST"
                onsubmit="return confirm('Delete this student?');">
                @csrf
                @method('DELETE')
                    <button type="submit" class="rounded px-2 py-1 text-sm font-medium text-red-700 hover:bg-red-50 hover:text-red-800">Delete</button>
                </form>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">No students found.</td>
    </tr>
@endforelse
