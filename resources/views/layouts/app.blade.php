<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <title>@yield('title', 'Dashboard')</title>
</head>
<body>
    <div class="d-flex">
        <div class="bg-dark text-white p-3" style="width:250px;min-height:100vh;">
            <h4>Dashboard</h4>
            <p class="text-muted small mb-1">{{ auth()->user()->name }}</p>
            <hr>
            <ul class="nav flex-column">
                <li class="nav-item mb-1"><strong class="text-secondary small">ITEMS DATA</strong></li>
                @if(auth()->user()->role == 'admin')
                <li class="nav-item">
                    <a href="{{ route('show.category') }}" class="nav-link text-white">Categories</a>
                </li>
                @endif
                @if(in_array(auth()->user()->role, ['admin', 'operator']))
                <li class="nav-item">
                    <a href="{{ route('show.item') }}" class="nav-link text-white">Items</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('show.lending') }}" class="nav-link text-white">Lendings</a>
                </li>
                @endif
                <hr>
                @if(auth()->user()->role == 'admin')
                <li class="nav-item mb-1"><strong class="text-secondary small">ACCOUNT</strong></li>
                <li class="nav-item">
                    <a href="{{ route('show.admin') }}" class="nav-link text-white">Admin</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('show.operator') }}" class="nav-link text-white">Operator</a>
                </li>
                <hr>
                @endif                <li class="nav-item mb-1"><strong class="text-secondary small">MY ACCOUNT</strong></li>
                <li class="nav-item">
                    <a href="{{ route('edit.profile.form') }}" class="nav-link text-white">Edit Profile</a>
                </li>                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-link text-danger nav-link">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
        <div class="flex-grow-1 p-4">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @yield('content')
        </div>
    </div>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>