@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Courses</h1>
        <a href="{{ route('courses.create') }}" class="btn btn-primary">+ Add Course</a>
    </div>

    <div class="mb-3">
        <label for="course-search" class="form-label">Search Courses</label>
        <input type="search" id="course-search" class="form-control"
            placeholder="Search by course name..." autocomplete="off">
    </div>
    <div id="course-search-error" class="alert alert-danger" role="alert" hidden></div>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Duration</th>
                    <th>Fee</th>
                    <th>Difficulty</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody id="course-results">
                @include('courses._rows')
            </tbody>
        </table>
    </div>

    <div id="course-pagination">{{ $courses->links() }}</div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const input = document.getElementById('course-search');
            const results = document.getElementById('course-results');
            const pagination = document.getElementById('course-pagination');
            const error = document.getElementById('course-search-error');
            const endpoint = @json(route('courses.search'));
            let timer;
            let request;

            const loadCourses = async (page = 1) => {
                if (request) request.abort();
                request = new AbortController();
                const params = new URLSearchParams({ search: input.value, page });
                error.hidden = true;

                try {
                    const response = await fetch(`${endpoint}?${params}`, {
                        headers: { Accept: 'application/json' },
                        signal: request.signal,
                    });
                    if (!response.ok) throw new Error('Course search failed.');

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
                timer = setTimeout(() => loadCourses(), 250);
            });

            pagination.addEventListener('click', (event) => {
                const link = event.target.closest('a');
                if (!link) return;

                event.preventDefault();
                loadCourses(new URL(link.href).searchParams.get('page') || 1);
            });
        });
    </script>
@endsection
