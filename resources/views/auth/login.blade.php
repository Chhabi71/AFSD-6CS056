
@extends('layouts.app')

@section('title', 'Login')

@section('content')

<div class="auth-wrapper">

    <div class="auth-card">

        <div class="auth-heading">
            <span class="auth-icon">T</span>
            <p class="eyebrow">WELCOME BACK</p>
            <h1>Sign in to your account</h1>
            <p class="auth-description">
                Enter your credentials to access your training dashboard.
            </p>
        </div>

        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="auth-form">
            @csrf

            <div class="form-group">
                <label for="email">Email address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="you@example.com"
                    autocomplete="email"
                    required
                    autofocus
                >

                @error('email')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <div class="label-row">
                    <label for="password">Password</label>
                </div>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        onclick="togglePassword('password', this)"
                        aria-label="Show password"
                    >
                        Show
                    </button>
                </div>

                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary btn-full">
                Sign In
                <span aria-hidden="true">&rarr;</span>
            </button>

        </form>

        <div class="auth-footer">
            Don't have an account?
            <a href="{{ route('register') }}">Create an account</a>
        </div>

    </div>

    <p class="auth-legal">
        &copy; {{ date('Y') }} Training Institute Management System
    </p>

</div>

<script>
    function togglePassword(id, button) {
        const input = document.getElementById(id);

        if (input.type === 'password') {
            input.type = 'text';
            button.textContent = 'Hide';
            button.setAttribute('aria-label', 'Hide password');
        } else {
            input.type = 'password';
            button.textContent = 'Show';
            button.setAttribute('aria-label', 'Show password');
        }
    }
</script>

@endsection
