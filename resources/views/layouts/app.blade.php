<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'StudyNest — Modern Online Learning')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f8fafc;
            --surface: #ffffff;
            --text: #0f172a;
            --muted: #475569;
            --border: #e2e8f0;
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --primary-soft: #eef2ff;
            --accent: #0ea5e9;
            --success: #059669;
            --danger-bg: #fef2f2;
            --danger-text: #991b1b;
            --radius: 14px;
            --shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.07), 0 8px 10px -6px rgba(15, 23, 42, 0.04);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--bg);
            color: var(--text);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        a { color: inherit; text-decoration: none; }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.25rem;
        }

        /* Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 70px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-weight: 800;
            font-size: 1.25rem;
            letter-spacing: -0.02em;
            color: var(--text);
        }

        .brand-badge {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: #fff;
            display: grid;
            place-items: center;
            font-weight: 800;
            font-size: 1rem;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 1.75rem;
            font-size: 0.95rem;
            font-weight: 500;
            color: var(--muted);
        }

        .nav-links a:hover { color: var(--primary); }

        .nav-cta {
            background: var(--primary);
            color: #fff !important;
            padding: 0.55rem 1.1rem;
            border-radius: 9px;
            font-weight: 600;
            transition: background 0.2s ease;
        }

        .nav-cta:hover { background: var(--primary-dark); }

        main { flex: 1; }

        /* Footer */
        .footer {
            background: var(--surface);
            border-top: 1px solid var(--border);
            padding: 2rem 0;
            margin-top: 4rem;
            color: var(--muted);
            font-size: 0.9rem;
        }

        .footer-inner {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }

        @media (max-width: 640px) {
            .nav-links { gap: 1rem; font-size: 0.875rem; }
            .nav-hide-mobile { display: none; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <header class="navbar">
        <div class="container nav-inner">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-badge">S</span>
                <span>StudyNest</span>
            </a>
            <nav class="nav-links" aria-label="Main navigation">
                <a href="{{ route('home') }}#courses">Courses</a>
                @auth
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <span class="nav-hide-mobile" style="font-size: 0.85rem; color: var(--text); font-weight: 600;">
                        {{ auth()->user()->name }}
                        <span style="background: var(--primary-soft); color: var(--primary); padding: 0.15rem 0.5rem; border-radius: 999px; font-size: 0.75rem; text-transform: capitalize; margin-left: 0.25rem;">
                            {{ auth()->user()->role }}
                        </span>
                    </span>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="nav-cta" style="border: none; cursor: pointer; font-family: inherit; font-size: 0.9rem;">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}" class="nav-cta">Register</a>
                @endauth
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container footer-inner">
            <p>&copy; {{ date('Y') }} StudyNest. Built with Laravel 12 &amp; Blade.</p>
            <p>Full-Stack Learning Platform &bull; Day 1 Foundation</p>
        </div>
    </footer>
</body>
</html>
