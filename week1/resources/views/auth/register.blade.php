@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <section class="flex min-h-[60vh] items-center justify-center">
        <div class="w-full max-w-md rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <h1 class="mb-6 text-2xl font-semibold tracking-tight text-gray-900">Register</h1>

            <form action="{{ route('register.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700" for="name">Name</label>
                    <input id="name" name="name" type="text"
                        class="@error('name') border-red-500 @else border-gray-300 @enderror w-full rounded-md border bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30"
                        value="{{ old('name') }}" required autofocus>
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700" for="email">Email</label>
                    <input id="email" name="email" type="email"
                        class="@error('email') border-red-500 @else border-gray-300 @enderror w-full rounded-md border bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30"
                        value="{{ old('email') }}" required>
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700" for="password">Password</label>
                    <input id="password" name="password" type="password"
                        class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30" required>
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700" for="password_confirmation">Password confirmation</label>
                    <input id="password_confirmation" name="password_confirmation" type="password"
                        class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30" required>
                </div>

                <div class="flex flex-col gap-3 pt-1 sm:flex-row">
                    <button type="submit" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">Register</button>
                    <a href="{{ route('login') }}" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition-colors hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">Login</a>
                </div>
            </form>
        </div>
    </section>
@endsection
