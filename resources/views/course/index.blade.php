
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

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="section-heading">
    <div>
        <h2>Available Courses</h2>
        <p>Manage your institute's course catalogue.</p>
    </div>

    <span class="count-badge">
        {{ $courses->count() }} Courses
    </span>
</div>

@if($courses->isNotEmpty())

    <div class="course-grid">

        @foreach($courses as $course)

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
                        <strong>{{ $course->duration }} weeks</strong>
                    </div>

                    <div>
                        <span>Course Fee</span>
                        <strong>
                            {{ $course->fee !== null ? number_format((float) $course->fee, 2) : 'Not specified' }}
                        </strong>
                    </div>
                </div>

                <div class="course-card-actions">
                    <a href="{{ route('courses.show', $course->id) }}"
                       class="btn btn-secondary">
                        View Details
                    </a>

                    <a href="{{ route('courses.edit', $course->id) }}"
                       class="btn btn-outline">
                        Edit
                    </a>
                </div>

            </article>

        @endforeach

    </div>

@else

    <div class="empty-state">
        <div class="empty-icon">+</div>
        <h3>No courses available yet</h3>
        <p>Start building your course catalogue by creating your first course.</p>

        <a href="{{ route('courses.create') }}" class="btn btn-primary">
            Create Your First Course
        </a>
    </div>

@endif

@endsection
