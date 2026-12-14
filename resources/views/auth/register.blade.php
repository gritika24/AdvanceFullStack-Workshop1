@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="flex items-center justify-center py-4 md:py-12">

        <div class="w-full max-w-md rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            <h1 class="text-2xl font-semibold text-gray-900">Register</h1>
            <p class="mt-1 mb-6 text-sm text-gray-500">Create an account to get started.</p>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <x-form-input name="name" label="Name" required />

                <x-form-input name="email" label="Email" type="email" required />

                <x-form-input name="password" label="Password" type="password" required />

                <x-form-input name="password_confirmation" label="Confirm Password" type="password" required />

                <button type="submit" class="w-full inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300 cursor-pointer">
                    Register
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-gray-600">
                Already have an account?
                <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-700 hover:underline">Login</a>
            </p>

        </div>

    </div>
@endsection
