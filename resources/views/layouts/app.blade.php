<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
        }

        .card-custom {
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .navbar-custom {
            background: rgba(0,0,0,0.4);
            backdrop-filter: blur(10px);
        }

        .btn-custom {
            background: #667eea;
            color: white;
            border: none;
        }

        .btn-custom:hover {
            background: #5a67d8;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark navbar-custom px-4">
    <span class="navbar-brand">🚀 Inventory App</span>
    <div>
        <span class="text-white me-3">{{ session('user_name') }}</span>
        <a href="/logout" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>