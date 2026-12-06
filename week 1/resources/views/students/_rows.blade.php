@forelse ($students as $student)
    <tr>
        <td>{{ $student->id }}</td>
        <td>{{ $student->name }}</td>
        <td>{{ $student->email }}</td>
        <td>{{ $student->phone }}</td>
        <td>{{ $student->date_of_birth->format('d M Y') }}</td>
        <td class="text-end">
            <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-info">View</a>
            <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-warning">Edit</a>
            <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline"
                onsubmit="return confirm('Delete this student?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
            </form>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="6" class="text-center text-muted">No students found.</td>
    </tr>
@endforelse
