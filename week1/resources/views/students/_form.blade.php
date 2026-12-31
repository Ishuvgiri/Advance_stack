@csrf

<div>
    <label for="name" class="mb-1 block text-sm font-medium text-gray-700">Full name</label>
    <input type="text" id="name" name="name"
        class="@error('name') border-red-500 @else border-gray-300 @enderror w-full rounded-md border bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30"
        value="{{ old('name', $student->name ?? '') }}" required>
    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="email" class="mb-1 block text-sm font-medium text-gray-700">Email</label>
    <input type="email" id="email" name="email"
        class="@error('email') border-red-500 @else border-gray-300 @enderror w-full rounded-md border bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30"
        value="{{ old('email', $student->email ?? '') }}" required>
    @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="phone" class="mb-1 block text-sm font-medium text-gray-700">Phone</label>
    <input type="text" id="phone" name="phone"
        class="@error('phone') border-red-500 @else border-gray-300 @enderror w-full rounded-md border bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30"
        value="{{ old('phone', $student->phone ?? '') }}" required>
    @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="address" class="mb-1 block text-sm font-medium text-gray-700">Address</label>
    <textarea id="address" name="address" rows="2"
        class="@error('address') border-red-500 @else border-gray-300 @enderror w-full rounded-md border bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30" required>{{ old('address', $student->address ?? '') }}</textarea>
    @error('address') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="date_of_birth" class="mb-1 block text-sm font-medium text-gray-700">Date of birth</label>
    <input type="date" id="date_of_birth" name="date_of_birth"
        class="@error('date_of_birth') border-red-500 @else border-gray-300 @enderror w-full rounded-md border bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30"
        value="{{ old('date_of_birth', isset($student) ? $student->date_of_birth->format('Y-m-d') : '') }}" required>
    @error('date_of_birth') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div class="flex flex-col gap-3 pt-1 sm:flex-row">
    <button type="submit" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">Save</button>
    <a href="{{ route('students.index') }}" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition-colors hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">Cancel</a>
</div>
