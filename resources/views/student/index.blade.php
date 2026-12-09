
@extends('layouts.app')

@section('title', 'Students')

@section('content')

<h1>Student Management</h1>

<div class="form-group">
    <label for="student-search">Search Students</label>

    <input
        type="search"
        id="student-search"
        placeholder="Search by student name..."
        autocomplete="off"
    >
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
        </tr>
    </thead>

    <tbody id="student-table-body">
        <tr>
            <td colspan="4">Loading students...</td>
        </tr>
    </tbody>
</table>

<div id="student-pagination">
    <button type="button" id="student-previous" disabled>
        Previous
    </button>

    <span id="student-page">Page 1 of 1</span>

    <button type="button" id="student-next" disabled>
        Next
    </button>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    console.log("Student page JavaScript is running!");

    // HTML elements
    const searchInput = document.getElementById('student-search');
    const tableBody = document.getElementById('student-table-body');
    const previousButton = document.getElementById('student-previous');
    const nextButton = document.getElementById('student-next');
    const pageDisplay = document.getElementById('student-page');

    // Laravel endpoint
    const dataUrl = @json(route('students.data'));

    // Pagination and request variables
    let currentPage = 1;
    let lastPage = 1;
    let searchTimer = null;
    let controller = null;

    // Load student records
    async function loadStudents() {

        // Cancel the previous request if it is still running.
        if (controller) {
            controller.abort();
        }

        controller = new AbortController();

        const search = searchInput.value.trim();

        const params = new URLSearchParams({
            search: search,
            page: currentPage
        });

        tableBody.innerHTML = `
            <tr>
                <td colspan="4">Loading students...</td>
            </tr>
        `;

        try {

            const response = await fetch(
                `${dataUrl}?${params.toString()}`,
                {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: controller.signal
                }
            );

            if (!response.ok) {
                throw new Error(`Server error: ${response.status}`);
            }

            const data = await response.json();

            // Update pagination information.
            currentPage = data.current_page;
            lastPage = data.last_page;

            // Clear previous records.
            tableBody.innerHTML = '';

            if (data.students.length === 0) {

                tableBody.innerHTML = `
                    <tr>
                        <td colspan="4">No students found.</td>
                    </tr>
                `;

            } else {

                data.students.forEach(student => {

                    const row = document.createElement('tr');

                    // Use textContent to safely display database values.
                    [
                        student.id,
                        student.name,
                        student.email,
                        student.phone
                    ].forEach(value => {
                        const cell = document.createElement('td');
                        cell.textContent = value ?? '';
                        row.appendChild(cell);
                    });

                    tableBody.appendChild(row);
                });

            }

            // Update pagination controls.
            pageDisplay.textContent =
                `Page ${currentPage} of ${lastPage} (${data.total} students)`;

            previousButton.disabled = currentPage <= 1;
            nextButton.disabled = currentPage >= lastPage;

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }

            console.error('Error loading students:', error);

            tableBody.innerHTML = `
                <tr>
                    <td colspan="4">
                        Unable to load students. Please try again.
                    </td>
                </tr>
            `;
        }
    }

    // Search with 400ms debounce.
    searchInput.addEventListener('input', function () {

        clearTimeout(searchTimer);

        currentPage = 1;

        searchTimer = setTimeout(function () {
            loadStudents();
        }, 400);

    });

    // Previous page.
    previousButton.addEventListener('click', function () {

        if (currentPage > 1) {
            currentPage--;
            loadStudents();
        }

    });

    // Next page.
    nextButton.addEventListener('click', function () {

        if (currentPage < lastPage) {
            currentPage++;
            loadStudents();
        }

    });

    // Load students when the page first opens.
    loadStudents();

});
</script>
@endpush
