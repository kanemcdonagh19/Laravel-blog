<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Modern Blog')</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom Styles -->
    <style>
        :root {
            --primary-bg: #000000;
            --secondary-bg: #0a0a0a;
            --glass-bg: rgba(20, 20, 20, 0.7);
            --glass-border: rgba(212, 175, 55, 0.2);
            --accent-gold: #D4AF37;
            --accent-gold-vibrant: #FFD700;
            --accent-dark: #b8860b;
            --text-main: #ffffff;
            --text-muted: #bbbbbb;
            --card-shadow: 0 10px 40px rgba(0, 0, 0, 0.8);
            --gold-glow: 0 0 20px rgba(212, 175, 55, 0.2);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: radial-gradient(circle at top right, #1a1a1a, #000000);
            color: var(--text-main);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Override Bootstrap dark defaults */
        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            color: var(--text-main);
        }

        .text-muted {
            color: var(--text-muted) !important;
        }

        .navbar {
            backdrop-filter: blur(20px);
            background: rgba(0, 0, 0, 0.85);
            border-bottom: 1px solid var(--glass-border);
            padding: 1.2rem 0;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.5);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.6rem;
            background: linear-gradient(135deg, var(--accent-gold), var(--accent-gold-vibrant));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.025em;
            text-transform: uppercase;
        }

        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(16px);
            border: 1px solid var(--glass-border);
            border-radius: 1.25rem;
            box-shadow: var(--card-shadow);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .glass-card:hover {
            transform: translateY(-5px);
            border-color: var(--accent-gold);
            box-shadow: 0 15px 50px rgba(212, 175, 55, 0.15);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-gold), var(--accent-dark));
            border: none;
            color: #000 !important;
            padding: 0.8rem 2rem;
            border-radius: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            box-shadow: var(--gold-glow);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--accent-gold-vibrant), var(--accent-gold));
            transform: translateY(-2px);
            color: #000 !important;
            box-shadow: 0 0 30px rgba(212, 175, 55, 0.4);
        }

        .btn-outline-primary {
            border: 1px solid var(--accent-gold);
            color: var(--accent-gold);
            border-radius: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }

        .btn-outline-primary:hover {
            background: var(--accent-gold);
            color: #000;
            border-color: var(--accent-gold);
            box-shadow: var(--gold-glow);
        }

        .nav-link {
            font-weight: 500;
            color: var(--text-muted);
            transition: all 0.3s;
            margin: 0 0.5rem;
        }

        .nav-link:hover {
            color: var(--accent-gold);
            transform: translateY(-1px);
        }

        .post-title {
            font-weight: 700;
            color: var(--text-main);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .post-title:hover {
            color: var(--accent-gold);
        }

        .badge-user {
            background: rgba(212, 175, 55, 0.1);
            color: var(--accent-gold) !important;
            border: 1px solid rgba(212, 175, 55, 0.3);
            font-weight: 600;
            padding: 0.3rem 0.8rem;
            border-radius: 0.5rem;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
        }

        .text-gradient {
            background: linear-gradient(135deg, var(--accent-gold), var(--accent-gold-vibrant), #fff4bd);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        footer {
            margin-top: auto;
            padding: 4rem 0;
            text-align: center;
            color: var(--text-muted);
            border-top: 1px solid var(--glass-border);
            background: #050505;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.05) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: var(--text-main) !important;
            border-radius: 0.75rem !important;
            padding: 0.8rem 1.2rem !important;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.4) !important;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.08) !important;
            border-color: var(--accent-gold) !important;
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.15) !important;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1) !important;
            border: 1px solid rgba(16, 185, 129, 0.3) !important;
            color: #34d399 !important;
            border-radius: 1rem !important;
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1) !important;
            border: 1px solid rgba(239, 68, 68, 0.3) !important;
            color: #f87171 !important;
            border-radius: 1rem !important;
        }

        /* Nav Pills Overrides */
        .nav-pills .nav-link.active {
            background: var(--accent-gold) !important;
            color: #000 !important;
            box-shadow: var(--gold-glow);
        }

        .nav-pills .nav-link {
            color: var(--text-muted);
            border: 1px solid transparent;
        }

        .nav-pills .nav-link:hover:not(.active) {
            border-color: var(--glass-border);
            color: var(--accent-gold);
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in {
            animation: fadeIn 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }

        /* Avatar Styles */
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--accent-gold);
            box-shadow: 0 0 10px rgba(212, 175, 55, 0.3);
            transition: all 0.3s ease;
        }

        .user-avatar:hover {
            transform: scale(1.1);
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.5);
            border-color: var(--accent-gold-vibrant);
        }

        .user-avatar-lg {
            width: 60px;
            height: 60px;
            border: 3px solid var(--accent-gold);
        }

        .user-avatar-sm {
            width: 32px;
            height: 32px;
            border: 2px solid var(--accent-gold);
        }

        .avatar-wrapper {
            position: relative;
            display: inline-block;
        }

        .avatar-wrapper::after {
            content: '';
            position: absolute;
            inset: -4px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-gold), var(--accent-gold-vibrant));
            opacity: 0;
            z-index: -1;
            transition: opacity 0.3s ease;
        }

        .avatar-wrapper:hover::after {
            opacity: 0.3;
        }

        /* Admin Table Styles */
        .table-dark {
            --bs-table-bg: transparent;
            --bs-table-border-color: var(--glass-border);
            color: var(--text-main);
        }

        .table-dark thead th {
            background: rgba(212, 175, 55, 0.1);
            color: var(--accent-gold);
            border-bottom: 2px solid var(--accent-gold);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.05em;
        }

        .table-dark tbody tr {
            border-bottom: 1px solid var(--glass-border);
            transition: all 0.3s ease;
        }

        .table-dark tbody tr:hover {
            background: rgba(212, 175, 55, 0.05);
        }

        .modal-content {
            backdrop-filter: blur(16px);
        }
    
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">✨ ModernBlog</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    {{-- Add search or other links if needed --}}
                </ul>
                <ul class="navbar-nav ms-auto align-items-center">
                    @auth
                        <li class="nav-item me-3 d-flex align-items-center">
                            <div class="avatar-wrapper me-2">
                                <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="user-avatar"
                                    title="{{ Auth::user()->name }}">
                            </div>
                            <span class="text-muted d-none d-md-inline">Welcome,
                                <strong>{{ Auth::user()->name }}</strong></span>
                        </li>
                        @if(Auth::user()->is_admin)
                            <li class="nav-item me-2">
                                <a href="{{ route('admin.dashboard') }}"
                                    class="btn btn-outline-primary btn-sm rounded-pill px-4">
                                    ⚡ Admin Panel
                                </a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <form action="/logout" method="POST">
                                @csrf
                                <button class="btn btn-outline-danger btn-sm rounded-pill px-4">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}#auth">Login / Register</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-5 fade-in">
        @if(session('success'))
            <div class="alert alert-success border-0 glass-card mb-4" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger border-0 glass-card mb-4" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer>
        <div class="container">
            <p>&copy; {{ date('Y') }} ModernBlog. Built with Laravel and Love.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>