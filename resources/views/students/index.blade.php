@extends('layouts.app')

@section('content')

<div class="space-y-6">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Students</h1>
            <p class="mt-1 text-sm text-gray-500">Manage student records.</p>
        </div>

        <a href="{{ route('students.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
            Create Student
        </a>
    </div>

    <div class="rounded-lg bg-white p-4 shadow-sm sm:p-6">
        <label for="student-search" class="mb-2 block text-sm font-medium text-gray-700">
            Search Students
        </label>

        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 sm:max-w-md"
        >
    </div>

    <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
        <table class="w-full min-w-[650px] border-collapse text-left text-sm">
            <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Phone</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>

            <tbody id="student-table-body" class="divide-y divide-gray-200">
            </tbody>
        </table>
    </div>

    <div id="student-pagination"
         class="flex flex-wrap items-center justify-between gap-3 rounded-lg bg-white p-4 shadow-sm">

        <button type="button" id="student-previous"
                class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-300"
                disabled>
            Previous
        </button>

        <span id="student-page" class="text-sm font-medium text-gray-700">
            Page 1
        </span>

        <button type="button" id="student-next"
                class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
            Next
        </button>

    </div>

</div>

<script>
let currentStudentPage = 1;
let lastStudentPage = 1;
let studentController = null;
let studentSearchTimeout;

function escapeHtml(value) {
    const div = document.createElement('div');
    div.textContent = value ?? '';
    return div.innerHTML;
}

async function loadStudents(page = 1) {
    const tableBody = document.querySelector('#student-table-body');
    const search = document.querySelector('#student-search').value.trim();

    if (studentController) {
        studentController.abort();
    }

    studentController = new AbortController();

    const params = new URLSearchParams({ page });

    if (search !== '') {
        params.set('search', search);
    }

    try {
        const response = await fetch(`/students/data?${params.toString()}`, {
            signal: studentController.signal,
            headers: { 'Accept': 'application/json' }
        });

        if (!response.ok) {
            throw new Error(`Server returned ${response.status}`);
        }

        const data = await response.json();

        tableBody.innerHTML = renderStudents(data);

        currentStudentPage = data.current_page;
        lastStudentPage = data.last_page;

        updateStudentPagination(currentStudentPage, lastStudentPage);

    } catch (error) {
        if (error.name === "AbortError") {
            return;
        }

        console.error(error);

        tableBody.innerHTML =
            '<tr><td colspan="5" class="px-4 py-6 text-center text-red-600">Something went wrong while loading students. Please try again.</td></tr>';
    }
}

function renderStudents(data) {
    if (data.students.length === 0) {
        return '<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td></tr>';
    }

    let studentTableRows = '';

    data.students.forEach(student => {
        studentTableRows += `
            <tr class="hover:bg-gray-50">
                <td class="whitespace-nowrap px-4 py-3">${student.id}</td>
                <td class="px-4 py-3 font-medium">${escapeHtml(student.name)}</td>
                <td class="px-4 py-3">${escapeHtml(student.email)}</td>
                <td class="px-4 py-3">${escapeHtml(student.phone)}</td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-3">
                        <a href="/students/${student.id}" class="font-medium text-blue-600 hover:underline">View</a>
                        <a href="/students/${student.id}/edit" class="font-medium text-green-600 hover:underline">Edit</a>
                    </div>
                </td>
            </tr>
        `;
    });

    return studentTableRows;
}

function updateStudentPagination(currentStudentPage, lastStudentPage) {
    const previousButton = document.querySelector("#student-previous");
    const nextButton = document.querySelector("#student-next");
    const pageLabel = document.querySelector("#student-page");

    previousButton.disabled = currentStudentPage === 1;
    nextButton.disabled = currentStudentPage === lastStudentPage;

    pageLabel.textContent = `Page ${currentStudentPage} of ${lastStudentPage}`;
}

document.addEventListener("DOMContentLoaded", function () {
    loadStudents(1);
});

document.querySelector("#student-next").addEventListener("click", function () {
    if (currentStudentPage < lastStudentPage) {
        loadStudents(currentStudentPage + 1);
    }
});

document.querySelector("#student-previous").addEventListener("click", function () {
    if (currentStudentPage > 1) {
        loadStudents(currentStudentPage - 1);
    }
});

document.querySelector("#student-search").addEventListener("input", function () {
    clearTimeout(studentSearchTimeout);

    studentSearchTimeout = setTimeout(() => {
        loadStudents(1);
    }, 300);
});
</script>

@endsection
