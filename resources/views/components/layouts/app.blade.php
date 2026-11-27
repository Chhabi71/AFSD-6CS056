@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $title }} | Training Institute</title>
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<x-navbar />

<main class="container">
    @auth
    <a href="{{ route('courses.index') }}">Courses</a>
    <a href="{{ route('students.index') }}">Students</a>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
@endauth
<x-alert />
{{ $slot }}

</main>

<x-footer />
</body>
</html>