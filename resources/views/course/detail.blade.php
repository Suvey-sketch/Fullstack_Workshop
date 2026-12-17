<x-layouts.app title="Course Details">
    <div class="w-full max-w-3xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
        <div class="border-b border-gray-200 pb-4 mb-6">
            <h1 class="text-2xl font-semibold text-gray-900">Course Details</h1>
        </div>

        <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <dt class="text-sm font-medium text-gray-500">ID</dt>
                <dd class="mt-1 text-sm font-medium text-gray-900">{{ $course->id }}</dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-gray-500">Name</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->name }}</dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-gray-500">Duration</dt>
                <dd class="mt-1 text-sm font-medium text-gray-900">{{ $course->duration }} weeks</dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-gray-500">Fee</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ number_format($course->fee, 2) }}</dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-gray-500">Difficulty</dt>
                <dd class="mt-1 text-sm font-medium text-gray-900">{{ $course->difficulty }}</dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-gray-500">Active</dt>
                <dd class="mt-1 text-sm font-medium text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</dd>
            </div>

            <div class="md:col-span-2">
                <dt class="text-sm font-medium text-gray-500">Description</dt>
                <dd class="mt-1 text-sm text-gray-900 leading-relaxed">{{ $course->description }}</dd>
            </div>
        </dl>

        <div class="mt-8 pt-6 border-t border-gray-200 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <a
                href="{{ route('courses.edit', $course) }}"
                class="inline-flex items-center justify-center px-4 py-2 rounded-md bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 transition-colors"
            >
                Edit Course
            </a>
            <a
                href="{{ route('courses.index') }}"
                class="inline-flex items-center justify-center px-4 py-2 rounded-md bg-white text-gray-700 text-sm font-medium border border-gray-300 hover:bg-gray-50 transition-colors"
            >
                Back to Courses
            </a>
        </div>
    </div>
</x-layouts.app>