@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <section class="mx-auto w-full max-w-3xl">
        <h1 class="mb-5 text-2xl font-semibold tracking-tight text-gray-900">Edit Course</h1>
        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-5">
                @method('PUT')
                @include('courses._form')
            </form>
        </div>
    </section>
@endsection
