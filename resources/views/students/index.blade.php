@extends('layouts.app')

@section('title', 'Students')

@section('content')

    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-500">View, search and manage student records.</p>
        </div>

        <a href="{{ route('students.create') }}"
           class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300 cursor-pointer">
            + Add Student
        </a>

    </div>

    <div class="rounded-lg border border-gray-200 bg-white shadow-sm">

        {{-- Student Search --}}
        <div class="border-b border-gray-200 p-4">
            <input
                type="text"
                id="student-search"
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 md:max-w-sm"
                placeholder="Search students by name or email..."
            >
        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[700px] text-left text-sm">

                <thead class="bg-gray-100 text-xs uppercase tracking-wide text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold">#</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Email</th>
                        <th class="px-4 py-3 font-semibold">Phone</th>
                        <th class="px-4 py-3 font-semibold">Date of birth</th>
                        <th class="px-4 py-3 text-right font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-results" class="divide-y divide-gray-200">

                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                            Loading students...
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div class="flex items-center justify-between gap-3 border-t border-gray-200 px-4 py-3">

            <button id="previous-page"
                    class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-100 cursor-pointer disabled:cursor-not-allowed disabled:opacity-50"
                    disabled>
                Previous
            </button>

            <span id="page-info" class="text-sm text-gray-600">Page 1 of 1</span>

            <button id="next-page"
                    class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-100 cursor-pointer disabled:cursor-not-allowed disabled:opacity-50"
                    disabled>
                Next
            </button>

        </div>

    </div>

    <script>

        const searchInput = document.getElementById('student-search');
        const studentResults = document.getElementById('student-results');

        const previousButton = document.getElementById('previous-page');
        const nextButton = document.getElementById('next-page');
        const pageInfo = document.getElementById('page-info');

        const dataUrl = @json(route('students.data'));
        const studentBaseUrl = @json(url('/students'));

        let currentPage = 1;
        let lastPage = 1;

        let debounceTimer;
        let controller;

        // Prevent HTML from being inserted directly.
        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (character) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[character];
            });
        }

        // Display the students in the table.
        function displayStudents(students) {

            if (students.length === 0) {

                studentResults.innerHTML = `
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                            No students found.
                        </td>
                    </tr>
                `;

                return;
            }

            studentResults.innerHTML = students.map(student => {

                const id = escapeHtml(student.id);
                const name = escapeHtml(student.name);
                const email = escapeHtml(student.email);
                const phone = escapeHtml(student.phone);

                // Format date from YYYY-MM-DD to DD/MM/YYYY.
                const dateOfBirth = student.date_of_birth
                    ? (() => {
                        const [year, month, day] = String(student.date_of_birth)
                            .substring(0, 10)
                            .split('-');

                        return `${day}/${month}/${year}`;
                    })()
                    : '';

                return `
                    <tr class="hover:bg-gray-50">

                        <td class="px-4 py-3 text-gray-500">${id}</td>

                        <td class="px-4 py-3 font-medium text-gray-900">${name}</td>

                        <td class="px-4 py-3">${email}</td>

                        <td class="whitespace-nowrap px-4 py-3">${phone}</td>

                        <td class="whitespace-nowrap px-4 py-3">${dateOfBirth}</td>

                        <td class="px-4 py-3">

                            <div class="flex justify-end gap-2 whitespace-nowrap">

                                <a href="${studentBaseUrl}/${encodeURIComponent(student.id)}"
                                   class="inline-flex items-center rounded-md border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-100">
                                    View
                                </a>

                                <a href="${studentBaseUrl}/${encodeURIComponent(student.id)}/edit"
                                   class="inline-flex items-center rounded-md border border-amber-300 bg-amber-50 px-2.5 py-1.5 text-xs font-medium text-amber-800 hover:bg-amber-100">
                                    Edit
                                </a>

                                <form action="${studentBaseUrl}/${encodeURIComponent(student.id)}"
                                      method="POST"
                                      class="inline"
                                      onsubmit="return confirm('Delete this student?');">

                                    <input type="hidden"
                                           name="_token"
                                           value="{{ csrf_token() }}">

                                    <input type="hidden"
                                           name="_method"
                                           value="DELETE">

                                    <button class="inline-flex items-center rounded-md border border-red-300 bg-red-50 px-2.5 py-1.5 text-xs font-medium text-red-700 hover:bg-red-100 cursor-pointer">
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>
                `;

            }).join('');
        }

        // Update the pagination buttons.
        function updatePagination() {

            pageInfo.textContent = `Page ${currentPage} of ${lastPage}`;

            previousButton.disabled = currentPage <= 1;
            nextButton.disabled = currentPage >= lastPage;

        }

        // Fetch student data from Laravel.
        async function loadStudents(page = 1) {

            if (controller) {
                controller.abort();
            }

            controller = new AbortController();

            const search = searchInput.value.trim();

            try {

                const response = await fetch(
                    `${dataUrl}?search=${encodeURIComponent(search)}&page=${page}`,
                    {
                        headers: {
                            'Accept': 'application/json'
                        },
                        signal: controller.signal
                    }
                );

                if (!response.ok) {
                    throw new Error('Unable to load students.');
                }

                const data = await response.json();

                currentPage = data.current_page;
                lastPage = data.last_page;

                displayStudents(data.students);
                updatePagination();

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                studentResults.innerHTML = `
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-red-600">
                            Something went wrong. Please try again.
                        </td>
                    </tr>
                `;

                console.error(error);

            }
        }

        // Search students with a 300ms delay.
        searchInput.addEventListener('input', function () {

            clearTimeout(debounceTimer);

            debounceTimer = setTimeout(function () {
                loadStudents(1);
            }, 300);

        });

        // Go to the previous page.
        previousButton.addEventListener('click', function () {

            if (currentPage > 1) {
                loadStudents(currentPage - 1);
            }

        });

        // Go to the next page.
        nextButton.addEventListener('click', function () {

            if (currentPage < lastPage) {
                loadStudents(currentPage + 1);
            }

        });

        // Load the first page when the page opens.
        loadStudents();

    </script>

@endsection
