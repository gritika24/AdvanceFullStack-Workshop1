@extends('layouts.app')

@section('title', 'Add Student')

@section('content')

    <div class="mx-auto w-full max-w-2xl">

        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-gray-900">Add Student</h1>
            <p class="mt-1 text-sm text-gray-500">Enter the student's details below.</p>
        </div>

        <form action="{{ route('students.store') }}" method="POST"
              class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">

            @include('students._form')

        </form>

    </div>

@endsection
