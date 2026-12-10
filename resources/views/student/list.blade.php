<x-layouts.app title="Students">
<h1>Students</h1>

<div class="toolbar">
    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody id="student-table-body">
        {{-- Students will be loaded using Fetch API --}}
    </tbody>
</table>

<div id="student-pagination">
    <button type="button" id="student-previous" disabled>Previous</button>
    <span id="student-page">Page 1</span>
    <button type="button" id="student-next">Next</button>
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

function renderStudents(data) {
    if (!data.students || data.students.length === 0) {
        studentTableBody.innerHTML = `
            <tr>
                <td colspan="5">No students found.</td>
            </tr>
        `;
        return;
    }

    let studentTableRows = '';
    data.students.forEach(student => {
        studentTableRows += `
            <tr>
                <td>${student.id}</td>
                <td>${student.name}</td>
                <td>${student.email}</td>
                <td>${student.phone ?? ''}</td>
                <td>
                    <a href="/students/${student.id}">View</a>
                    <a href="/students/${student.id}/edit">Edit</a>
                </td>
            </tr>
        `;
    });

    studentTableBody.innerHTML = studentTableRows;
}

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
                <td colspan="5">Failed to load students. Please try again.</td>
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