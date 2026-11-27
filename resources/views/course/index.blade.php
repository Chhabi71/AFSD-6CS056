
@extends('layouts.app')

@section('title', 'Courses')

@section('content')

    <h1>Course Management</h1>

    <a href="{{ route('courses.create') }}">
        Create New Course
    </a>

    <hr>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @forelse($courses as $course)

        <div>
            <h3>{{ $course->name }}</h3>

            <p>{{ $course->description }}</p>

            <a href="{{ route('courses.show', $course->id) }}">
                View
            </a>

            <a href="{{ route('courses.edit', $course->id) }}">
                Edit
            </a>
        </div>

        <hr>

    @empty

        <p>No courses available.</p>

    @endforelse

@endsection
