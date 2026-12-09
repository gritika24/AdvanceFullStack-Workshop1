
@extends('layouts.app')

@section('title', 'Students')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h1 class="h3 mb-0">Students</h1>

        <a href="{{ route('students.create') }}" class="btn btn-primary">
            + Add Student
        </a>

    </div>

    {{-- Student Search --}}
    <div class="mb-3">
        <input
            type="text"
            id="student-search"
            class="form-control"
            placeholder="Search students by name or email..."
        >
    </div>

    <div class="table-responsive">

        <table class="table table-striped align-middle">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Date of birth</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>

            <tbody id="student-results">

                <tr>
                    <td colspan="6" class="text-center text-muted">
                        Loading students...
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-between align-items-center mt-3">

        <button id="previous-page" class="btn btn-secondary" disabled>
            Previous
        </button>

        <span id="page-info">Page 1 of 1</span>

        <button id="next-page" class="btn btn-secondary" disabled>
            Next
        </button>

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
                        <td colspan="6" class="text-center text-muted">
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
                    <tr>

                        <td>${id}</td>

                        <td>${name}</td>

                        <td>${email}</td>

                        <td>${phone}</td>

                        <td>${dateOfBirth}</td>

                        <td class="text-end">

                            <a href="${studentBaseUrl}/${encodeURIComponent(student.id)}"
                               class="btn btn-sm btn-info">
                                View
                            </a>

                            <a href="${studentBaseUrl}/${encodeURIComponent(student.id)}/edit"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="${studentBaseUrl}/${encodeURIComponent(student.id)}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Delete this student?');">

                                <input type="hidden"
                                       name="_token"
                                       value="{{ csrf_token() }}">

                                <input type="hidden"
                                       name="_method"
                                       value="DELETE">

                                <button class="btn btn-sm btn-danger">
                                    Delete
                                </button>

                            </form>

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
                        <td colspan="6" class="text-center text-danger">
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
