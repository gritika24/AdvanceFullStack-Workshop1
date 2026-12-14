@csrf

<div class="space-y-5">

    <x-form-input name="name" label="Course name" :value="$course->name ?? ''" />

    <x-form-textarea name="description" label="Description" :value="$course->description ?? ''" />

    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

        <x-form-input name="duration" label="Duration (weeks)" type="number" min="1"
            :value="$course->duration ?? ''" />

        <x-form-input name="fee" label="Fee" type="number" step="0.01" min="0"
            :value="$course->fee ?? ''" />

        <x-form-select name="difficulty" label="Difficulty"
            :options="['Easy', 'Medium', 'Hard']"
            :value="$course->difficulty ?? ''" />

    </div>

    <div class="flex items-center gap-2">
        <input type="checkbox" id="is_active" name="is_active" value="1"
            class="h-4 w-4 rounded border-gray-300 accent-blue-600"
            @checked(old('is_active', $course->is_active ?? true))>

        <label for="is_active" class="text-sm text-gray-700">
            Currently offered (active)
        </label>
    </div>

</div>

<div class="mt-6 flex flex-col-reverse gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:justify-end">

    <a href="{{ route('courses.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-100 cursor-pointer">
        Cancel
    </a>

    <button type="submit" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300 cursor-pointer">
        Save
    </button>

</div>
