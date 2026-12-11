<x-layouts.app title="Students">
    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

    <input type="search" id="student-search" placeholder="Search students...">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Date of Birth</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body"></tbody>
    </table>
<div id="student-pagination">
    <button type="button" id="student-previous" disabled>Previous</button>
    <span id="student-page">Page 1</span>
    <button type="button" id="student-next" disabled>Next</button>
</div>
<script>
let currentStudentPage = 1;
let lastStudentPage = 1;
let studentController = null;
let studentSearchTimeout;

async function loadStudents(page = 1) {
    studentController?.abort();
    studentController = new AbortController();
    const params = new URLSearchParams({ search: document.querySelector('#student-search').value, page });
    try {
        const response = await fetch("{{ route('students.data') }}?" + params, { signal: studentController.signal });
        if (!response.ok) throw new Error('Load failed');
        const data = await response.json();
        document.querySelector('#student-table-body').innerHTML = renderStudents(data);
        currentStudentPage = data.current_page;
        lastStudentPage = data.last_page;
        updateStudentPagination(currentStudentPage, lastStudentPage);
    } catch (error) {
        if (error.name === 'AbortError') return;
        document.querySelector('#student-table-body').innerHTML = '<tr><td colspan="6">Unable to load students.</td></tr>';
    }
}

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, character => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;',
    })[character]);
}

function renderStudents(data) {
    if (!data.students.length) return '<tr><td colspan="6">No students found.</td></tr>';
    return data.students.map(student => '<tr><td>' + escapeHtml(student.id) + '</td><td>' +
        escapeHtml(student.name) + '</td><td>' + escapeHtml(student.email) + '</td><td>' +
        escapeHtml(student.phone) + '</td><td>' + escapeHtml(student.date_of_birth) + '</td><td>' +
        '<a href="/students/' + encodeURIComponent(student.id) + '">View</a> ' +
        '<a href="/students/' + encodeURIComponent(student.id) + '/edit">Edit</a></td></tr>').join('');
}

function updateStudentPagination(currentPage, lastPage) {
    document.querySelector('#student-previous').disabled = currentPage === 1;
    document.querySelector('#student-next').disabled = currentPage === lastPage;
    document.querySelector('#student-page').textContent = 'Page ' + currentPage;
}

document.addEventListener('DOMContentLoaded', () => loadStudents(1));
document.querySelector('#student-next').addEventListener('click', () => {
    if (currentStudentPage < lastStudentPage) loadStudents(currentStudentPage + 1);
});
document.querySelector('#student-previous').addEventListener('click', () => {
    if (currentStudentPage > 1) loadStudents(currentStudentPage - 1);
});
document.querySelector('#student-search').addEventListener('input', function() {
    clearTimeout(studentSearchTimeout);
    studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
});
</script>
</x-layouts.app>