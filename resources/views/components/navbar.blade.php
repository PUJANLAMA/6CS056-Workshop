
<style>
    .navbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 18px 40px;
        background: #1e293b;
        color: white;
        font-family: Arial, sans-serif;
    }

    .navbar a {
        color: white;
        text-decoration: none;
        margin-left: 22px;
        font-weight: 500;
    }

    .navbar a:hover {
        color: #38bdf8;
    }

    .navbar .brand {
        font-size: 22px;
        font-weight: bold;
        margin-left: 0;
    }

    .navbar .welcome {
        color: #cbd5e1;
        margin-left: 22px;
    }

    .navbar button {
        background: #ef4444;
        color: white;
        border: none;
        padding: 9px 16px;
        border-radius: 6px;
        cursor: pointer;
        margin-left: 18px;
    }

    .navbar button:hover {
        background: #dc2626;
    }
</style>

<nav class="navbar">
    <a href="{{ url('/') }}" class="brand">Training Institute</a>

    <div>
        @auth
            <a href="{{ route('students.index') }}">Students</a>
            <a href="{{ route('courses.index') }}">Courses</a>

            <span class="welcome">
                Welcome, {{ auth()->user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @endauth

        @guest
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('showRegister') }}">Register</a>
        @endguest
    </div>
</nav>
