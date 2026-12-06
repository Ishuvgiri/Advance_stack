@forelse ($courses as $course)
    <tr>
        <td>{{ $course->id }}</td>
        <td>{{ $course->name }}</td>
        <td>{{ $course->duration }} wks</td>
        <td>{{ number_format((float) $course->fee, 2) }}</td>
        <td>{{ $course->difficulty }}</td>
        <td>
            <span class="badge {{ $course->is_active ? 'bg-success' : 'bg-secondary' }}">
                {{ $course->is_active ? 'Active' : 'Inactive' }}
            </span>
        </td>
        <td class="text-end">
            <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-info">View</a>
            <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-warning">Edit</a>
            <form action="{{ route('courses.destroy', $course) }}" method="POST" class="d-inline"
                onsubmit="return confirm('Delete this course?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
            </form>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="7" class="text-center text-muted">No courses found.</td>
    </tr>
@endforelse
