@extends('layouts.app')

@section('content')

<div class="space-y-6">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">Manage all available courses.</p>
        </div>

        <a href="{{ route('courses.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
            Create Course
        </a>
    </div>

    <div class="rounded-lg bg-white p-4 shadow-sm sm:p-6">
        <label for="course-search" class="mb-2 block text-sm font-medium text-gray-700">
            Search Courses
        </label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 sm:max-w-md"
        >
    </div>

    <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
        <table class="w-full min-w-[750px] border-collapse text-left text-sm">
            <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Duration</th>
                    <th class="px-4 py-3">Fee</th>
                    <th class="px-4 py-3">Difficulty</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>

            <tbody id="course-results" class="divide-y divide-gray-200">
                @forelse($courses as $course)
                    <tr class="hover:bg-gray-50">
                        <td class="whitespace-nowrap px-4 py-3">{{ $course->id }}</td>
                        <td class="px-4 py-3 font-medium">{{ $course->name }}</td>
                        <td class="px-4 py-3">{{ $course->duration }}</td>
                        <td class="whitespace-nowrap px-4 py-3">Rs. {{ number_format($course->fee, 2) }}</td>
                        <td class="px-4 py-3">{{ $course->difficulty }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('courses.show', $course->id) }}" class="font-medium text-blue-600 hover:underline">View</a>
                                <a href="{{ route('courses.edit', $course->id) }}" class="font-medium text-green-600 hover:underline">Edit</a>

                                <form action="{{ route('courses.destroy', $course->id) }}" method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this record?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded bg-red-600 px-3 py-1.5 text-white hover:bg-red-700">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                            No courses found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<script>
const searchInput = document.querySelector('#course-search');
const courseResults = document.querySelector('#course-results');

let searchTimeout;
let courseController = null;

function escapeHtml(value) {
    const div = document.createElement('div');
    div.textContent = value ?? '';
    return div.innerHTML;
}

async function searchCourses(search) {
    if (courseController) {
        courseController.abort();
    }

    courseController = new AbortController();

    const params = new URLSearchParams({ search });

    try {
        const response = await fetch(`/courses/search?${params.toString()}`, {
            signal: courseController.signal,
            headers: { 'Accept': 'application/json' }
        });

        if (!response.ok) {
            throw new Error(`Server returned ${response.status}`);
        }

        const courses = await response.json();

        courseResults.innerHTML = courses.length === 0
            ? '<tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>'
            : courses.map(buildTableRow).join('');

    } catch (error) {
        if (error.name === 'AbortError') {
            return;
        }

        console.error(error);

        courseResults.innerHTML =
            '<tr><td colspan="6" class="px-4 py-6 text-center text-red-600">Something went wrong while searching. Please try again.</td></tr>';
    }
}

searchInput.addEventListener('input', function () {
    clearTimeout(searchTimeout);

    searchTimeout = setTimeout(() => {
        searchCourses(this.value.trim());
    }, 300);
});

function buildTableRow(course) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    return `
        <tr class="hover:bg-gray-50">
            <td class="whitespace-nowrap px-4 py-3">${course.id}</td>
            <td class="px-4 py-3 font-medium">${escapeHtml(course.name)}</td>
            <td class="px-4 py-3">${escapeHtml(course.duration)}</td>
            <td class="whitespace-nowrap px-4 py-3">Rs. ${Number(course.fee).toFixed(2)}</td>
            <td class="px-4 py-3">${escapeHtml(course.difficulty)}</td>
            <td class="px-4 py-3">
                <div class="flex items-center gap-3">
                    <a href="/courses/${course.id}" class="font-medium text-blue-600 hover:underline">View</a>
                    <a href="/courses/${course.id}/edit" class="font-medium text-green-600 hover:underline">Edit</a>
                    <form action="/courses/${course.id}" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this record?')">
                        <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="rounded bg-red-600 px-3 py-1.5 text-white hover:bg-red-700">Delete</button>
                    </form>
                </div>
            </td>
        </tr>
    `;
}
</script>

@endsection
