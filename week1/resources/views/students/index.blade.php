@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-600">View and manage student records for the institute.</p>
        </div>
        <a href="{{ route('students.create') }}" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">+ Add Student</a>
    </div>

    <section class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4 sm:p-6">
            <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>
            <input type="search" id="student-search"
                class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 sm:max-w-md"
                placeholder="Search by name or email..." value="{{ request('search') }}" autocomplete="off">
        </div>
        <div id="student-search-error" class="mx-4 mt-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 sm:mx-6" role="alert" hidden></div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[48rem] border-collapse text-left text-sm">
                <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wide text-gray-600">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Phone</th>
                        <th class="px-4 py-3">Date of birth</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-results" class="divide-y divide-gray-200">
                    @include('students._rows')
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="border-t border-gray-200 px-4 py-4 sm:px-6">{{ $students->links() }}</div>
    </div>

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
