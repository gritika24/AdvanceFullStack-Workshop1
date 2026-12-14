@extends('layouts.app')

@section('title', $student->name)

@section('content')

    <div class="mx-auto w-full max-w-3xl">

        <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">

            <div>
                <p class="text-sm text-gray-500">Student details</p>
                <h1 class="text-2xl font-semibold text-gray-900">{{ $student->name }}</h1>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row">
                <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-100 cursor-pointer">
                    Back
                </a>

                <a href="{{ route('students.edit', $student) }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300 cursor-pointer">
                    Edit
                </a>
            </div>

        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">

            <dl class="grid grid-cols-1 gap-6 md:grid-cols-2">

                <div>
                    <dt class="text-sm font-medium text-gray-500">Email</dt>
                    <dd class="mt-1 break-all font-semibold text-gray-900">{{ $student->email }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Phone</dt>
                    <dd class="mt-1 font-semibold text-gray-900">{{ $student->phone }}</dd>
                </div>

                <div class="md:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Address</dt>
                    <dd class="mt-1 text-gray-900">{{ $student->address }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Date of birth</dt>
                    <dd class="mt-1 text-gray-900">{{ $student->date_of_birth->format('d M Y') }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Created</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $student->created_at }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Updated</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $student->updated_at }}</dd>
                </div>

            </dl>

        </div>

    </div>

@endsection
