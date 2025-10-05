<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    {{-- custom css --}}
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    {{-- favicon --}}
    <link rel="shortcut icon" href="{{asset('assets/img/list.png')}}" type="image/x-icon">
    {{-- cdn bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    {{-- cdn font-awesome --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@7.0.1/css/all.min.css" integrity="sha384-yIe1fWiwx8w6qGDTMq+McrVpQ0IJMUMbYfko1EkgZxP/+PExV2rNHTNYUntIrF61" crossorigin="anonymous" referrerpolicy="no-referrer"/>

    <title>Todo App</title>

    <style>
        body {
            background: #f5f7fa;
            font-family: 'Poppins', sans-serif;
        }

        .navbar {
            background: linear-gradient(90deg, #0062E6, #33AEFF);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .navbar-brand, .nav-link, .btn-link {
            color: white !important;
            font-weight: 500;
        }

        .navbar-brand:hover, .nav-link:hover {
            color: #d0eaff !important;
        }

        .nav-link.active {
            color: #ffd700 !important;
            font-weight: 600;
        }

        .container-main {
            margin-top: 40px;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        }

        footer {
            text-align: center;
            padding: 20px 0;
            color: #888;
            font-size: 0.9rem;
            margin-top: 40px;
        }

    footer a {
      color: #0062E6;
      text-decoration: none;
    }

    footer a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
    {{-- agar navbar hanya dapat diakses setelah login --}}
    @if (Auth::check())
    <nav class="navbar navbar-expand-lg bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Todo App</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('todo.index') }}">Data</a>
                <a class="nav-link" href="{{ route('todo.create') }}">Create</a>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="nav-link btn btn-link" style="display:inline; cursor:pointer;">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
@endif

    @yield('content')

    {{-- cdn bootstrap js --}}
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js" integrity="sha384-cuYeSxntonz0PPNlHhBs68uyIAVpIIOZZ5JqeqvYYIcEL727kskC66kF92t6Xl2V" crossorigin="anonymous"></script>
</body>
</html>