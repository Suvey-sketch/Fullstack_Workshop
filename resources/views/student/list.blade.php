<x-layouts.app title="Students">
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Students</h1>
                <p class="mt-1 text-sm text-gray-600">View, search, and manage enrolled students.</p>
            </div>
            <a
                href="{{ route('students.create') }}"
                class="inline-flex items-center justify-center px-4 py-2 rounded-md bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 whitespace-nowrap transition-colors"
            >
                Create Student
            </a>
        </div>

        <div class="mb-6 max-w-md">
            <label for="student-search" class="block mb-1.5 text-sm font-medium text-gray-700">
                Search Students
            </label>
            <input
                type="search"
                id="student-search"
                placeholder="Search students..."
                class="block w-full px-3 py-2 rounded-md border border-gray-300 bg-white text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
            >
        </div>

        <div class="overflow-x-auto border border-gray-200 rounded-lg">
            <table class="w-full min-w-[600px] border-collapse text-left text-sm">
                <thead class="bg-gray-50 border-b border-gray-200 text-gray-700 font-semibold">
                    <tr>
                        <th class="px-4 py-3 whitespace-nowrap">ID</th>
                        <th class="px-4 py-3 whitespace-nowrap">Name</th>
                        <th class="px-4 py-3 whitespace-nowrap">Email</th>
                        <th class="px-4 py-3 whitespace-nowrap">Phone</th>
                        <th class="px-4 py-3 whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-gray-200 text-gray-700">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="mt-6 flex flex-wrap items-center justify-between gap-4">
            <button
                type="button"
                id="student-previous"
                disabled
                class="inline-flex items-center justify-center px-4 py-2 rounded-md bg-white text-gray-700 text-sm font-medium border border-gray-300 hover:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none cursor-pointer transition-colors"
            >
                Previous
            </button>
            <span id="student-page" class="text-sm font-medium text-gray-700">Page 1</span>
            <button
                type="button"
                id="student-next"
                class="inline-flex items-center justify-center px-4 py-2 rounded-md bg-white text-gray-700 text-sm font-medium border border-gray-300 hover:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none cursor-pointer transition-colors"
            >
                Next
            </button>
        </div>
    </div>

    <!-- On-screen Delete Confirmation Modal -->
    <div
        id="delete-student-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-900/50 p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="delete-student-modal-title"
    >
        <div class="w-full max-w-md bg-white border border-gray-200 rounded-lg shadow-lg p-6">
            <h2 id="delete-student-modal-title" class="text-lg font-semibold text-gray-900">
                Confirm Deletion
            </h2>
            <p id="delete-student-modal-message" class="mt-2 text-sm text-gray-600">
                Are you sure you want to delete this student?
            </p>

            <form id="delete-student-form" method="POST" action="" class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
                @csrf
                @method('DELETE')
                <button
                    type="button"
                    id="cancel-delete-student"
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
    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let studentSearchTimeout = null;

    const studentSearchInput = document.querySelector('#student-search');
    const studentTableBody = document.querySelector('#student-table-body');
    const previousButton = document.querySelector('#student-previous');
    const nextButton = document.querySelector('#student-next');
    const pageLabel = document.querySelector('#student-page');

    const deleteModal = document.querySelector('#delete-student-modal');
    const deleteForm = document.querySelector('#delete-student-form');
    const deleteModalMessage = document.querySelector('#delete-student-modal-message');
    const cancelDeleteButton = document.querySelector('#cancel-delete-student');

    function openDeleteModal(studentId, studentName) {
        deleteForm.action = `/students/${studentId}`;
        deleteModalMessage.textContent = studentName
            ? `Are you sure you want to delete this student (${studentName})?`
            : 'Are you sure you want to delete this student?';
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

    function renderStudents(data) {
        if (!data.students || data.students.length === 0) {
            studentTableBody.innerHTML = `
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td>
                </tr>
            `;
            return;
        }

        let studentTableRows = '';
        data.students.forEach(student => {
            const safeName = escapeHtml(student.name);
            const attrName = safeName.replace(/"/g, '&quot;');

            studentTableRows += `
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3 whitespace-nowrap text-gray-500">${student.id}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">${safeName}</td>
                    <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(student.email)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(student.phone ?? '')}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="inline-flex items-center gap-2">
                            <a
                                href="/students/${student.id}"
                                class="inline-flex items-center justify-center px-3 py-1.5 rounded-md bg-white text-gray-700 text-xs font-medium border border-gray-300 hover:bg-gray-50 whitespace-nowrap transition-colors"
                            >
                                View
                            </a>
                            <a
                                href="/students/${student.id}/edit"
                                class="inline-flex items-center justify-center px-3 py-1.5 rounded-md bg-white text-gray-700 text-xs font-medium border border-gray-300 hover:bg-gray-50 whitespace-nowrap transition-colors"
                            >
                                Edit
                            </a>
                            <button
                                type="button"
                                data-student-id="${student.id}"
                                data-student-name="${attrName}"
                                class="delete-student-btn inline-flex items-center justify-center px-3 py-1.5 rounded-md bg-red-600 text-white text-xs font-medium hover:bg-red-700 whitespace-nowrap cursor-pointer transition-colors"
                            >
                                Delete
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        });

        studentTableBody.innerHTML = studentTableRows;
    }

    studentTableBody.addEventListener('click', function (event) {
        const trigger = event.target.closest('.delete-student-btn');
        if (!trigger) {
            return;
        }
        const studentId = trigger.getAttribute('data-student-id');
        const studentName = trigger.getAttribute('data-student-name');
        openDeleteModal(studentId, studentName);
    });

    function updateStudentPagination(currentPage, lastPage) {
        previousButton.disabled = currentPage <= 1;
        nextButton.disabled = currentPage >= lastPage;
        pageLabel.textContent = `Page ${currentPage}`;
    }

    async function loadStudents(page = 1) {
        if (studentController) {
            studentController.abort();
        }
        studentController = new AbortController();

        const search = studentSearchInput ? studentSearchInput.value.trim() : '';
        const params = new URLSearchParams({
            page: page,
            search: search,
        });

        try {
            const response = await fetch(`/students/data?${params.toString()}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                signal: studentController.signal,
            });

            if (!response.ok) {
                throw new Error(`Server returned status ${response.status}`);
            }

            const data = await response.json();

            renderStudents(data);

            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;
            updateStudentPagination(currentStudentPage, lastStudentPage);
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }
            console.error('Failed to load students:', error);
            studentTableBody.innerHTML = `
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-red-600">Failed to load students. Please try again.</td>
                </tr>
            `;
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        loadStudents(1);
    });

    nextButton.addEventListener('click', function () {
        if (currentStudentPage < lastStudentPage) {
            loadStudents(currentStudentPage + 1);
        }
    });

    previousButton.addEventListener('click', function () {
        if (currentStudentPage > 1) {
            loadStudents(currentStudentPage - 1);
        }
    });

    studentSearchInput.addEventListener('input', function () {
        clearTimeout(studentSearchTimeout);
        studentSearchTimeout = setTimeout(() => {
            loadStudents(1);
        }, 300);
    });
    </script>
</x-layouts.app>