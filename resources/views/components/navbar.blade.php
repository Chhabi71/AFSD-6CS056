
<nav class="navbar">
    <div class="navbar-inner">

        <a href="{{ auth()->check() ? route('courses.index') : route('login') }}"
           class="brand">
            <span class="brand-icon">T</span>
            <span>
                Training<span class="brand-light">Institute</span>
                <small>MANAGEMENT SYSTEM</small>
            </span>
        </a>

        <div class="nav-links">

            @guest
                <a href="{{ route('login') }}"
                   class="{{ request()->routeIs('login') ? 'active' : '' }}">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="nav-register">
                    Get Started
                </a>
            @endguest

            @auth
                <a href="{{ route('courses.index') }}"
                   class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
                    Courses
                </a>

                <a href="{{ route('students.index') }}"
                   class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
                    Students
                </a>

                <div class="user-menu">
                    <span class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>

                    <span class="user-name">
                        {{ auth()->user()->name }}
                    </span>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-button">
                        Logout
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>
