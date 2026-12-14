@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

    <div class="mx-auto w-full max-w-2xl">

        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-gray-900">Edit Course</h1>
            <p class="mt-1 text-sm text-gray-500">Update the details for {{ $course->name }}.</p>
        </div>

        <form action="{{ route('courses.update', $course) }}" method="POST"
              class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">

            @method('PUT')

            @include('courses._form')

        </form>

    </div>

@endsection
