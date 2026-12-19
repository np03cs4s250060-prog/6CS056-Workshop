@csrf

<div class="space-y-2">
    <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
    <input id="name" name="name" type="text"
        value="{{ old('name', $student->name ?? '') }}" required
        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
</div>

<div class="mt-5 space-y-2">
    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
    <input id="email" type="email" name="email"
        value="{{ old('email', $student->email ?? '') }}" required
        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
</div>

<div class="mt-5 space-y-2">
    <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
    <input id="phone" name="phone" type="text"
        value="{{ old('phone', $student->phone ?? '') }}" required
        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
</div>

<div class="mt-5 space-y-2">
    <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
    <input id="address" name="address" type="text"
        value="{{ old('address', $student->address ?? '') }}"
        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
</div>

<div class="mt-5 space-y-2">
    <label for="date_of_birth" class="block text-sm font-medium text-gray-700">Date of birth</label>
    <input id="date_of_birth" type="date" name="date_of_birth"
        value="{{ old('date_of_birth', $student->date_of_birth ?? '') }}"
        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
</div>

<button type="submit"
    class="mt-6 rounded-lg bg-blue-600 px-6 py-2.5 font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
    Save Student
</button>
