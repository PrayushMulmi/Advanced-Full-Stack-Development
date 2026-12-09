
@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<div class="page-header">
    <div>
        <p class="eyebrow">LEARNING MANAGEMENT</p>

        <h1>Course Management</h1>

        <p class="page-description">
            Explore and manage the training courses available at your institute.
        </p>
    </div>

    <a href="{{ route('courses.create') }}" class="btn btn-primary">
        <span aria-hidden="true">+</span> Create New Course
    </a>
</div>

{{-- Success Message --}}
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif


{{-- Course Search --}}
<div class="form-group">

    <label for="course-search">
        Search Courses
    </label>

    <input
        type="search"
        id="course-search"
        placeholder="Search by course name..."
        autocomplete="off"
    >

</div>


{{-- Course Section Heading --}}
<div class="section-heading">

    <div>
        <h2>Available Courses</h2>

        <p>Manage your institute's course catalogue.</p>
    </div>

    <span class="count-badge" id="course-count">
        {{ $courses->count() }} Courses
    </span>

</div>


{{-- Course Cards --}}
<div class="course-grid" id="course-results">

    @forelse($courses as $course)

        <article class="course-card">

            <div class="course-card-top">

                <span class="course-category">
                    {{ $course->difficulty ?? 'General' }}
                </span>

                <span class="status-badge {{ $course->is_active ? 'status-active' : 'status-inactive' }}">
                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                </span>

            </div>


            <div class="course-card-content">

                <h3>{{ $course->name }}</h3>

                <p class="course-description">
                    {{ $course->description ?: 'No course description available.' }}
                </p>

            </div>


            <div class="course-meta">

                <div>
                    <span>Duration</span>

                    <strong>
                        {{ $course->duration }} weeks
                    </strong>
                </div>

                <div>
                    <span>Course Fee</span>

                    <strong>
                        {{ $course->fee !== null
                            ? number_format((float) $course->fee, 2)
                            : 'Not specified' }}
                    </strong>
                </div>

            </div>


            <div class="course-card-actions">

                <a
                    href="{{ route('courses.show', $course->id) }}"
                    class="btn btn-secondary"
                >
                    View Details
                </a>

                <a
                    href="{{ route('courses.edit', $course->id) }}"
                    class="btn btn-outline"
                >
                    Edit
                </a>

            </div>

        </article>

    @empty

        <div class="empty-state" id="initial-empty-state">

            <div class="empty-icon">+</div>

            <h3>No courses available yet</h3>

            <p>
                Start building your course catalogue by creating your first course.
            </p>

            <a href="{{ route('courses.create') }}" class="btn btn-primary">
                Create Your First Course
            </a>

        </div>

    @endforelse

</div>


{{-- Course Search JavaScript --}}
<script>

// Get HTML elements
const searchInput = document.querySelector('#course-search');

const courseResults = document.querySelector('#course-results');

const courseCount = document.querySelector('#course-count');


// Search state
let searchTimeout = null;

let courseController = null;


// Escape HTML to prevent HTML injection
function escapeHTML(value) {

    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[char]);

}


// Build a course card
function buildCourseCard(course) {

    const courseId = encodeURIComponent(course.id);

    const difficulty = escapeHTML(course.difficulty || 'General');

    const status = course.is_active ? 'Active' : 'Inactive';

    const statusClass = course.is_active
        ? 'status-active'
        : 'status-inactive';

    const description = escapeHTML(
        course.description || 'No course description available.'
    );

    const fee = course.fee !== null && course.fee !== undefined
        ? Number(course.fee).toFixed(2)
        : 'Not specified';

    return `

        <article class="course-card">

            <div class="course-card-top">

                <span class="course-category">
                    ${difficulty}
                </span>

                <span class="status-badge ${statusClass}">
                    ${status}
                </span>

            </div>


            <div class="course-card-content">

                <h3>${escapeHTML(course.name)}</h3>

                <p class="course-description">
                    ${description}
                </p>

            </div>


            <div class="course-meta">

                <div>
                    <span>Duration</span>

                    <strong>
                        ${escapeHTML(course.duration)} weeks
                    </strong>
                </div>

                <div>
                    <span>Course Fee</span>

                    <strong>
                        ${fee === 'Not specified' ? fee : fee}
                    </strong>
                </div>

            </div>


            <div class="course-card-actions">

                <a
                    href="/courses/${courseId}"
                    class="btn btn-secondary"
                >
                    View Details
                </a>

                <a
                    href="/courses/${courseId}/edit"
                    class="btn btn-outline"
                >
                    Edit
                </a>

            </div>

        </article>

    `;

}


// Search courses using Fetch API
async function searchCourses(search) {

    // Cancel previous request
    if (courseController) {
        courseController.abort();
    }

    // Create a new AbortController
    courseController = new AbortController();

    // Build URL parameters
    const params = new URLSearchParams({
        search: search
    });

    const url = `{{ route('courses.search') }}?${params}`;

    try {

        // Send Fetch request
        const response = await fetch(url, {

            headers: {
                'Accept': 'application/json'
            },

            signal: courseController.signal

        });


        // Check response status
        if (!response.ok) {

            throw new Error('Unable to search courses.');

        }


        // Convert response into JSON
        const courses = await response.json();


        // Update course count
        courseCount.textContent = `${courses.length} Courses`;


        // Display message if no courses are found
        if (courses.length === 0) {

            courseResults.innerHTML = `

                <div class="empty-state">

                    <div class="empty-icon">!</div>

                    <h3>No courses found</h3>

                    <p>
                        Try searching with a different course name.
                    </p>

                </div>

            `;

            return;

        }


        // Generate and display course cards
        courseResults.innerHTML = courses
            .map(course => buildCourseCard(course))
            .join('');


    } catch (error) {

        // Ignore cancelled requests
        if (error.name === 'AbortError') {
            return;
        }


        // Handle genuine errors
        console.error('Course search error:', error);

        courseCount.textContent = 'Error';

        courseResults.innerHTML = `

            <div class="empty-state">

                <h3>Something went wrong</h3>

                <p>
                    Unable to load courses. Please try again.
                </p>

            </div>

        `;

    }

}


// Debouncing
searchInput.addEventListener('input', function() {

    // Clear previous timeout
    clearTimeout(searchTimeout);


    // Start a new timeout
    searchTimeout = setTimeout(() => {

        searchCourses(this.value);

    }, 400);

});

</script>

@endsection
