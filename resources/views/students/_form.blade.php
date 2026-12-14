@csrf

<div class="space-y-5">

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

        <x-form-input name="name" label="Full name" :value="$student->name ?? ''" />

        <x-form-input name="email" label="Email" type="email" :value="$student->email ?? ''" />

        <x-form-input name="phone" label="Phone" :value="$student->phone ?? ''" />

        <x-form-input name="date_of_birth" label="Date of birth" type="date"
            :value="isset($student) ? $student->date_of_birth->format('Y-m-d') : ''" />

    </div>

    <x-form-textarea name="address" label="Address" rows="2" :value="$student->address ?? ''" />

</div>

<div class="mt-6 flex flex-col-reverse gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:justify-end">

    <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-100 cursor-pointer">
        Cancel
    </a>

    <button type="submit" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300 cursor-pointer">
        Save
    </button>

</div>
