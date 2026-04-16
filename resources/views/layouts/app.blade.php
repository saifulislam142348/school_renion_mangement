<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} - SSC Batch 2014 Reunion</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @font-face {
            font-family: 'SolaimanLipi';
            src: url('https://cdnjs.cloudflare.com/ajax/libs/solaimanlipi/2.0.0/SolaimanLipi.woff2') format('woff2');
        }
    </style>
    @yield('styles')
</head>
<body>
    <nav>
        <div class="logo">
            <a href="{{ route('home') }}" style="color: white; text-decoration: none;">MPUHS 2014</a>
        </div>
        <ul class="nav-links">
            <li><a href="{{ route('home') }}">হোম</a></li>
            <li><a href="#about">সম্পর্কে</a></li>
            <li><a href="#donations">ডোনেশন</a></li>
            <li><a href="#sponsors">স্পন্সর</a></li>
            <li><a href="#posts">ঘোষণা</a></li>
        </ul>
        <div class="nav-auth">
            @auth
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">ড্যাশবোর্ড</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-secondary">লগইন</a>
            @endauth
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer>
        <div class="container">
            <h3>Mogra Pals Union High School</h3>
            <p>SSC Batch 2014 - 12 Year Reunion</p>
            <p style="margin-top: 1rem; color: var(--gray);">© {{ date('Y') }} All Rights Reserved. Developed with ❤️ for Batch 2014</p>
        </div>
    </footer>

    @yield('scripts')
</body>
</html>
