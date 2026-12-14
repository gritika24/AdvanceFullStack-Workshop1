@extends('layouts.app')

@section('title', 'Courses')

@section('content')

    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">Browse, search and manage the courses offered by the institute.</p>
        </div>

        <a href="{{ route('courses.create') }}"
           class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300 cursor-pointer">
            + Add Course
        </a>

    </div>

    <div class="rounded-lg border border-gray-200 bg-white shadow-sm">

        {{-- Course Search --}}
        <div class="border-b border-gray-200 p-4">
            <input
                type="text"
                id="course-search"
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 md:max-w-sm"
                placeholder="Search courses by name..."
            >
        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[700px] text-left text-sm">

                <thead class="bg-gray-100 text-xs uppercase tracking-wide text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold">#</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Duration</th>
                        <th class="px-4 py-3 font-semibold">Fee</th>
                        <th class="px-4 py-3 font-semibold">Difficulty</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 text-right font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results" class="divide-y divide-gray-200">

                    @forelse ($courses as $course)

                        <tr class="hover:bg-gray-50">

                            <td class="px-4 py-3 text-gray-500">{{ $course->id }}</td>

                            <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>

                            <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }} wks</td>

                            <td class="whitespace-nowrap px-4 py-3">{{ number_format($course->fee, 2) }}</td>

                            <td class="px-4 py-3">{{ $course->difficulty }}</td>

                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-700' }}">
                                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            <td class="px-4 py-3">

                                <div class="flex justify-end gap-2 whitespace-nowrap">

                                    <a href="{{ route('courses.show', $course) }}"
                                       class="inline-flex items-center rounded-md border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-100">
                                        View
                                    </a>

                                    <a href="{{ route('courses.edit', $course) }}"
                                       class="inline-flex items-center rounded-md border border-amber-300 bg-amber-50 px-2.5 py-1.5 text-xs font-medium text-amber-800 hover:bg-amber-100">
                                        Edit
                                    </a>

                                    <form action="{{ route('courses.destroy', $course) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Delete this course?');">

                                        @csrf
                                        @method('DELETE')

                                        <button class="inline-flex items-center rounded-md border border-red-300 bg-red-50 px-2.5 py-1.5 text-xs font-medium text-red-700 hover:bg-red-100 cursor-pointer">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                No courses yet.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div id="course-pagination" class="mt-4">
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
                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">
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
                const fee = Number(course.fee).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

                const isActive = course.is_active == 1;

                const statusBadge = isActive
                    ? '<span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium bg-green-100 text-green-800">Active</span>'
                    : '<span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium bg-gray-200 text-gray-700">Inactive</span>';

                return `
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-500">${id}</td>

                        <td class="px-4 py-3 font-medium text-gray-900">${name}</td>

                        <td class="whitespace-nowrap px-4 py-3">${duration} wks</td>

                        <td class="whitespace-nowrap px-4 py-3">${fee}</td>

                        <td class="px-4 py-3">${difficulty}</td>

                        <td class="px-4 py-3">${statusBadge}</td>

                        <td class="px-4 py-3">

                            <div class="flex justify-end gap-2 whitespace-nowrap">

                                <a href="${courseBaseUrl}/${encodeURIComponent(course.id)}"
                                   class="inline-flex items-center rounded-md border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-100">
                                    View
                                </a>

                                <a href="${courseBaseUrl}/${encodeURIComponent(course.id)}/edit"
                                   class="inline-flex items-center rounded-md border border-amber-300 bg-amber-50 px-2.5 py-1.5 text-xs font-medium text-amber-800 hover:bg-amber-100">
                                    Edit
                                </a>

                                <form action="${courseBaseUrl}/${encodeURIComponent(course.id)}"
                                      method="POST"
                                      class="inline"
                                      onsubmit="return confirm('Delete this course?');">

                                    <input type="hidden" name="_token" value="${csrfToken}">
                                    <input type="hidden" name="_method" value="DELETE">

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
                        <td colspan="7" class="px-4 py-8 text-center text-red-600">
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
