@extends('layouts.app')

@section('title', $student->name)

@section('content')
    <section class="mx-auto w-full max-w-4xl">
        <h1 class="mb-5 text-2xl font-semibold tracking-tight text-gray-900">{{ $student->name }}</h1>
        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <dl class="grid grid-cols-1 gap-x-8 gap-y-6 md:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Email</dt>
                    <dd class="mt-1 font-medium text-gray-900">{{ $student->email }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Phone</dt>
                    <dd class="mt-1 font-medium text-gray-900">{{ $student->phone }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Address</dt>
                    <dd class="mt-1 whitespace-pre-line text-gray-900">{{ $student->address }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Date of birth</dt>
                    <dd class="mt-1 font-medium text-gray-900">{{ $student->date_of_birth->format('d M Y') }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Created</dt>
                    <dd class="mt-1 text-gray-900">{{ $student->created_at }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Updated</dt>
                    <dd class="mt-1 text-gray-900">{{ $student->updated_at }}</dd>
                </div>
            </dl>
            <div class="mt-8 flex flex-col gap-3 border-t border-gray-200 pt-5 sm:flex-row">
                <a href="{{ route('students.edit', $student) }}" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">Edit</a>
                <a href="{{ route('students.index') }}" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition-colors hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">Back</a>
            </div>
        </div>
    </section>
@endsection
