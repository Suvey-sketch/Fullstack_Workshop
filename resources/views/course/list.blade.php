<x-layouts.app title="Courses">
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Courses</h1>
                <p class="mt-1 text-sm text-gray-600">Browse, search, and manage available training courses.</p>
            </div>
            <a
                href="{{ route('courses.create') }}"
                class="inline-flex items-center justify-center px-4 py-2 rounded-md bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 whitespace-nowrap transition-colors"
            >
                Create Course
            </a>
        </div>

        <div class="mb-6 max-w-md">
            <label for="course-search" class="block mb-1.5 text-sm font-medium text-gray-700">
                Search Courses
            </label>
            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="block w-full px-3 py-2 rounded-md border border-gray-300 bg-white text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
            >
        </div>

        <div class="overflow-x-auto border border-gray-200 rounded-lg">
            <table class="w-full min-w-[640px] border-collapse text-left text-sm">
                <thead class="bg-gray-50 border-b border-gray-200 text-gray-700 font-semibold">
                    <tr>
                        <th class="px-4 py-3 whitespace-nowrap">ID</th>
                        <th class="px-4 py-3 whitespace-nowrap">Name</th>
                        <th class="px-4 py-3 whitespace-nowrap">Duration</th>
                        <th class="px-4 py-3 whitespace-nowrap">Fee</th>
                        <th class="px-4 py-3 whitespace-nowrap">Difficulty</th>
                        <th class="px-4 py-3 whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-200 text-gray-700">
                    @forelse($courses as $course)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3 whitespace-nowrap text-gray-500">{{ $course->id }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $course->duration }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">Rs. {{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a
                                        href="{{ route('courses.show', $course) }}"
                                        class="inline-flex items-center justify-center px-3 py-1.5 rounded-md bg-white text-gray-700 text-xs font-medium border border-gray-300 hover:bg-gray-50 whitespace-nowrap transition-colors"
                                    >
                                        View
                                    </a>
                                    <a
                                        href="{{ route('courses.edit', $course) }}"
                                        class="inline-flex items-center justify-center px-3 py-1.5 rounded-md bg-white text-gray-700 text-xs font-medium border border-gray-300 hover:bg-gray-50 whitespace-nowrap transition-colors"
                                    >
                                        Edit
                                    </a>
                                    <button
                                        type="button"
                                        data-course-id="{{ $course->id }}"
                                        data-course-name="{{ $course->name }}"
                                        class="delete-course-btn inline-flex items-center justify-center px-3 py-1.5 rounded-md bg-red-600 text-white text-xs font-medium hover:bg-red-700 whitespace-nowrap cursor-pointer transition-colors"
                                    >
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- On-screen Delete Confirmation Modal -->
    <div
        id="delete-course-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-900/50 p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="delete-course-modal-title"
    >
        <div class="w-full max-w-md bg-white border border-gray-200 rounded-lg shadow-lg p-6">
            <h2 id="delete-course-modal-title" class="text-lg font-semibold text-gray-900">
                Confirm Deletion
            </h2>
            <p id="delete-course-modal-message" class="mt-2 text-sm text-gray-600">
                Are you sure you want to delete this course?
            </p>

            <form id="delete-course-form" method="POST" action="" class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
                @csrf
                @method('DELETE')
                <button
                    type="button"
                    id="cancel-delete-course"
                    class="inline-flex items-center justify-center px-4 py-2 rounded-md bg-white text-gray-700 text-sm font-medium border border-gray-300 hover:bg-gray-50 cursor-pointer transition-colors"
                >
                    Cancel
                </button>
                <button
                    type="submit"
                    class="inline-flex items-center justify-center px-4 py-2 rounded-md bg-red-600 text-white text-sm font-medium hover:bg-red-700 cursor-pointer transition-colors"
                >
                    Delete
                </button>
            </form>
        </div>
    </div>

    <script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');

    const deleteModal = document.querySelector('#delete-course-modal');
    const deleteForm = document.querySelector('#delete-course-form');
    const deleteModalMessage = document.querySelector('#delete-course-modal-message');
    const cancelDeleteButton = document.querySelector('#cancel-delete-course');

    let searchTimeout = null;
    let courseAbortController = null;

    function openDeleteModal(courseId, courseName) {
        deleteForm.action = `/courses/${courseId}`;
        deleteModalMessage.textContent = courseName
            ? `Are you sure you want to delete this course (${courseName})?`
            : 'Are you sure you want to delete this course?';
        deleteModal.classList.remove('hidden');
        deleteModal.classList.add('flex');
    }

    function closeDeleteModal() {
        deleteModal.classList.add('hidden');
        deleteModal.classList.remove('flex');
        deleteForm.action = '';
    }

    cancelDeleteButton.addEventListener('click', closeDeleteModal);

    deleteModal.addEventListener('click', function (event) {
        if (event.target === deleteModal) {
            closeDeleteModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !deleteModal.classList.contains('hidden')) {
            closeDeleteModal();
        }
    });

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function buildTableRow(course) {
        const safeName = escapeHtml(course.name);
        const attrName = safeName.replace(/"/g, '&quot;');

        return `
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-4 py-3 whitespace-nowrap text-gray-500">${course.id}</td>
                <td class="px-4 py-3 font-medium text-gray-900">${safeName}</td>
                <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(course.duration)}</td>
                <td class="px-4 py-3 whitespace-nowrap">Rs. ${Number(course.fee).toFixed(2)}</td>
                <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(course.difficulty)}</td>
                <td class="px-4 py-3 whitespace-nowrap">
                    <div class="inline-flex items-center gap-2">
                        <a
                            href="/courses/${course.id}"
                            class="inline-flex items-center justify-center px-3 py-1.5 rounded-md bg-white text-gray-700 text-xs font-medium border border-gray-300 hover:bg-gray-50 whitespace-nowrap transition-colors"
                        >
                            View
                        </a>
                        <a
                            href="/courses/${course.id}/edit"
                            class="inline-flex items-center justify-center px-3 py-1.5 rounded-md bg-white text-gray-700 text-xs font-medium border border-gray-300 hover:bg-gray-50 whitespace-nowrap transition-colors"
                        >
                            Edit
                        </a>
                        <button
                            type="button"
                            data-course-id="${course.id}"
                            data-course-name="${attrName}"
                            class="delete-course-btn inline-flex items-center justify-center px-3 py-1.5 rounded-md bg-red-600 text-white text-xs font-medium hover:bg-red-700 whitespace-nowrap cursor-pointer transition-colors"
                        >
                            Delete
                        </button>
                    </div>
                </td>
            </tr>
        `;
    }

    courseResults.addEventListener('click', function (event) {
        const trigger = event.target.closest('.delete-course-btn');
        if (!trigger) {
            return;
        }
        const courseId = trigger.getAttribute('data-course-id');
        const courseName = trigger.getAttribute('data-course-name');
        openDeleteModal(courseId, courseName);
    });

    async function searchCourses(search) {
        if (courseAbortController) {
            courseAbortController.abort();
        }
        courseAbortController = new AbortController();

        const params = new URLSearchParams({ search });

        try {
            const response = await fetch(`/courses/search?${params.toString()}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                signal: courseAbortController.signal,
            });

            if (!response.ok) {
                throw new Error(`Server returned status ${response.status}`);
            }

            const courses = await response.json();

            if (!Array.isArray(courses) || courses.length === 0) {
                courseResults.innerHTML = `
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
                    </tr>
                `;
                return;
            }

            courseResults.innerHTML = courses.map(buildTableRow).join('');
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }
            console.error('Course search failed:', error);
            courseResults.innerHTML = `
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-red-600">Unable to load courses. Please try again.</td>
                </tr>
            `;
        }
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);
        const value = this.value;
        searchTimeout = setTimeout(() => {
            searchCourses(value);
        }, 300);
    });
    </script>
</x-layouts.app>