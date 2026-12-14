@extends('layouts.app')

@section('title', 'Add Course')

@section('content')

    <div class="mx-auto w-full max-w-2xl">

        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-gray-900">Add Course</h1>
            <p class="mt-1 text-sm text-gray-500">Fill in the details below to add a new course.</p>
        </div>

        <form action="{{ route('courses.store') }}" method="POST"
              class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">

            @include('courses._form')

        </form>

    </div>

@endsection
