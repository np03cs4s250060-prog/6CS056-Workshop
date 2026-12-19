@csrf

<div class="space-y-2">
    <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
    <input id="name" name="name" type="text"
        value="{{ old('name', $course->name ?? '') }}"
        required
        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
</div>

<div class="mt-5 space-y-2">
    <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
    <textarea id="description" name="description" rows="4"
        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">{{ old('description', $course->description ?? '') }}</textarea>
</div>

<div class="mt-5 space-y-2">
    <label for="duration" class="block text-sm font-medium text-gray-700">Duration</label>
    <input id="duration" name="duration" type="text"
        value="{{ old('duration', $course->duration ?? '') }}"
        placeholder="e.g. 3 months" required
        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
</div>

<div class="mt-5 space-y-2">
    <label for="fee" class="block text-sm font-medium text-gray-700">Fee (Rs.)</label>
    <input id="fee" type="number" step="0.01" min="0" name="fee"
        value="{{ old('fee', $course->fee ?? '') }}" required
        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
</div>

<div class="mt-5 space-y-2">
    <label for="difficulty" class="block text-sm font-medium text-gray-700">Difficulty</label>
    <select id="difficulty" name="difficulty"
        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
        @foreach(['Beginner', 'Intermediate', 'Advanced'] as $d)
            <option value="{{ $d }}" @selected(old('difficulty', $course->difficulty ?? '') === $d)>{{ $d }}</option>
        @endforeach
    </select>
</div>

<button type="submit"
    class="mt-6 rounded-lg bg-blue-600 px-6 py-2.5 font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
    Save Course
</button>
