@extends('layouts.app')

@section('title', $course->name)

@section('content')

    <div class="mx-auto w-full max-w-3xl">

        <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">

            <div>
                <p class="text-sm text-gray-500">Course details</p>
                <h1 class="text-2xl font-semibold text-gray-900">{{ $course->name }}</h1>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row">
                <a href="{{ route('courses.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-100 cursor-pointer">
                    Back
                </a>

                <a href="{{ route('courses.edit', $course) }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300 cursor-pointer">
                    Edit
                </a>
            </div>

        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">

            <dl class="grid grid-cols-1 gap-6 md:grid-cols-2">

                <div class="md:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Description</dt>
                    <dd class="mt-1 text-gray-900">{{ $course->description }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Duration</dt>
                    <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $course->duration }} weeks</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Fee</dt>
                    <dd class="mt-1 text-lg font-semibold text-gray-900">{{ number_format($course->fee, 2) }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Difficulty</dt>
                    <dd class="mt-1 text-gray-900">{{ $course->difficulty }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Status</dt>
                    <dd class="mt-1">
                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-700' }}">
                            {{ $course->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Created</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $course->created_at }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Updated</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $course->updated_at }}</dd>
                </div>

            </dl>

        </div>

    </div>

@endsection
