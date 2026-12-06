@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Students</h1>
        <a href="{{ route('students.create') }}" class="btn btn-primary">+ Add Student</a>
    </div>

    <div class="mb-3">
        <label for="student-search" class="form-label">Search Students</label>
        <input type="search" id="student-search" class="form-control"
            placeholder="Search by name or email..." value="{{ request('search') }}" autocomplete="off">
    </div>
    <div id="student-search-error" class="alert alert-danger" role="alert" hidden></div>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Date of birth</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody id="student-results">
                @include('students._rows')
            </tbody>
        </table>
    </div>

    <div id="student-pagination">{{ $students->links() }}</div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const input = document.getElementById('student-search');
            const results = document.getElementById('student-results');
            const pagination = document.getElementById('student-pagination');
            const error = document.getElementById('student-search-error');
            const endpoint = @json(route('students.search'));
            let timer;
            let request;

            const loadStudents = async (page = 1) => {
                if (request) request.abort();
                request = new AbortController();
                const params = new URLSearchParams({ search: input.value, page });
                error.hidden = true;

                try {
                    const response = await fetch(`${endpoint}?${params}`, {
                        headers: { Accept: 'application/json' },
                        signal: request.signal,
                    });
                    if (!response.ok) throw new Error('Student search failed.');

                    const data = await response.json();
                    results.innerHTML = data.rows;
                    pagination.innerHTML = data.pagination;
                } catch (exception) {
                    if (exception.name !== 'AbortError') {
                        error.textContent = exception.message;
                        error.hidden = false;
                    }
                }
            };

            input.addEventListener('input', () => {
                clearTimeout(timer);
                timer = setTimeout(() => loadStudents(), 250);
            });

            pagination.addEventListener('click', (event) => {
                const link = event.target.closest('a');
                if (!link) return;

                event.preventDefault();
                loadStudents(new URL(link.href).searchParams.get('page') || 1);
            });
        });
    </script>
@endsection
