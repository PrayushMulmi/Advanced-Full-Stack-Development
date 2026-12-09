@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<h1>Courses</h1>
<a href="{{ route('courses.create') }}" class="btn">Create Course</a>

<h1>Courses</h1>

<a href="{{ route('courses.create') }}" class="btn">Create Course</a>

1 / 19

<div class="form-group">
<label for="course-search">Search Courses</label>

<input
type="search"
id="course-search"
placeholder="Search by course name..."
>
</div>

<table>
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Duration</th>
<th>Fee</th>
<th>Difficulty</th>
<th>Active</th>
<th>Actions</th>
</tr>
</thead>
<tbody id="course-results">

    @forelse($courses as $course)

        <tr>
            <td>{{ $course->id }}</td>
            <td>{{ $course->name }}</td>
            <td>{{ $course->duration }}</td>
            <td>Rs. {{ number_format($course->fee, 2) }}</td>
            <td>{{ $course->difficulty }}</td>

            <td>
                <a href="{{ route('courses.show', $course->id) }}">
                    View
                </a>

                <a href="{{ route('courses.edit', $course->id) }}">
                    Edit
                </a>
            </td>
        </tr>

    @empty

        <tr>
            <td colspan="6">No courses found.</td>
        </tr>

    @endforelse

</tbody>
</table>

<div id="student-pagination">

    <button
        type="button"
        id="student-previous"
        disabled
    >
        Previous
    </button>

    <span id="student-page">
        Page 1
    </span>

    <button
        type="button"
        id="student-next"
        disabled
    >
        Next
    </button>

</div>
@endsection