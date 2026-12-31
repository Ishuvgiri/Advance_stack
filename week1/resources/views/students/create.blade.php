@extends('layouts.app')

@section('title', 'Add Student')

@section('content')
    <section class="mx-auto w-full max-w-3xl">
        <h1 class="mb-5 text-2xl font-semibold tracking-tight text-gray-900">Add Student</h1>
        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <form action="{{ route('students.store') }}" method="POST" class="space-y-5">
                @include('students._form')
            </form>
        </div>
    </section>
@endsection
