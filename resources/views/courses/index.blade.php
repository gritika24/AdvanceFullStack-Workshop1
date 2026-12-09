@extends('layouts.app')

@section('title', 'Courses')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h1 class="h3 mb-0">Courses</h1>

        <a href="{{ route('courses.create') }}" class="btn btn-primary">
            + Add Course
        </a>

    </div>

    {{-- Course Search --}}
    <div class="mb-3">
        <input
            type="text"
            id="course-search"
            class="form-control"
            placeholder="Search courses by name..."
        >
    </div>

    <div class="table-responsive">

        <table class="table table-striped align-middle">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Duration</th>
                    <th>Fee</th>
                    <th>Difficulty</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>

            <tbody id="course-results">

                @forelse ($courses as $course)

                    <tr>

                        <td>{{ $course->id }}</td>

                        <td>{{ $course->name }}</td>

                        <td>{{ $course->duration }} wks</td>

                        <td>{{ number_format($course->fee, 2) }}</td>

                        <td>{{ $course->difficulty }}</td>

                        <td>
                            <span class="badge {{ $course->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $course->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>

                        <td class="text-end">

                            <a href="{{ route('courses.show', $course) }}"
                               class="btn btn-sm btn-info">
                                View
                            </a>

                            <a href="{{ route('courses.edit', $course) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('courses.destroy', $course) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Delete this course?');">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-danger">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            No courses yet.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div id="course-pagination">
        {{ $courses->links() }}
    </div>

    <script>
        const searchInput = document.getElementById('course-search');
        const courseResults = document.getElementById('course-results');
        const coursePagination = document.getElementById('course-pagination');

        const searchUrl = @json(route('courses.search'));
        const courseBaseUrl = @json(url('/courses'));
        const csrfToken = @json(csrf_token());

        let debounceTimer;
        let controller;

        // Prevent HTML from being inserted directly into the page.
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

        // Display the matching courses.
        function displayCourses(courses) {

            if (courses.length === 0) {
                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            No matching courses found.
                        </td>
                    </tr>
                `;
                return;
            }

            courseResults.innerHTML = courses.map(course => {

                const id = escapeHtml(course.id);
                const name = escapeHtml(course.name);
                const duration = escapeHtml(course.duration);
                const difficulty = escapeHtml(course.difficulty);
                const fee = Number(course.fee).toFixed(2);

                const isActive = course.is_active == 1;

                const statusBadge = isActive
                    ? '<span class="badge bg-success">Active</span>'
                    : '<span class="badge bg-secondary">Inactive</span>';

                return `
                    <tr>
                        <td>${id}</td>

                        <td>${name}</td>

                        <td>${duration} wks</td>

                        <td>${fee}</td>

                        <td>${difficulty}</td>

                        <td>${statusBadge}</td>

                        <td class="text-end">

                            <a href="${courseBaseUrl}/${encodeURIComponent(course.id)}"
                               class="btn btn-sm btn-info">
                                View
                            </a>

                            <a href="${courseBaseUrl}/${encodeURIComponent(course.id)}/edit"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="${courseBaseUrl}/${encodeURIComponent(course.id)}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Delete this course?');">

                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="_method" value="DELETE">

                                <button class="btn btn-sm btn-danger">
                                    Delete
                                </button>

                            </form>

                        </td>
                    </tr>
                `;

            }).join('');
        }

        // Search courses using Fetch API.
        async function searchCourses(search) {

            // Cancel the previous request if it is still running.
            if (controller) {
                controller.abort();
            }

            controller = new AbortController();

            try {

                const response = await fetch(
                    `${searchUrl}?search=${encodeURIComponent(search)}`,
                    {
                        headers: {
                            'Accept': 'application/json'
                        },
                        signal: controller.signal
                    }
                );

                if (!response.ok) {
                    throw new Error('Unable to search courses.');
                }

                const courses = await response.json();

                displayCourses(courses);

            } catch (error) {

                // Ignore errors caused by cancelling an old request.
                if (error.name === 'AbortError') {
                    return;
                }

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="text-center text-danger">
                            Something went wrong. Please try again.
                        </td>
                    </tr>
                `;

                console.error(error);
            }
        }

        // Wait briefly after typing before sending the search request.
        searchInput.addEventListener('input', function () {

            clearTimeout(debounceTimer);

            const search = searchInput.value.trim();

            // Restore the original page and pagination when search is cleared.
            if (search === '') {
                if (controller) {
                    controller.abort();
                }

                window.location.reload();
                return;
            }

            // Hide pagination while displaying search results.
            coursePagination.style.display = 'none';

            debounceTimer = setTimeout(function () {
                searchCourses(search);
            }, 300);

        });
    </script>

@endsection