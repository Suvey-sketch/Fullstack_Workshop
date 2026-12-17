<x-layouts.app title="Edit Student">
    <div class="w-full max-w-2xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
        <h1 class="text-2xl font-semibold text-gray-900 mb-6">Edit Student</h1>

        <form action="{{ route('students.update', $student) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            @include('student.form', ['student' => $student])

            <div class="pt-2 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center px-4 py-2 rounded-md bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 cursor-pointer transition-colors"
                >
                    Update Student
                </button>
                <a
                    href="{{ route('students.show', $student) }}"
                    class="inline-flex items-center justify-center px-4 py-2 rounded-md bg-white text-gray-700 text-sm font-medium border border-gray-300 hover:bg-gray-50 transition-colors"
                >
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>