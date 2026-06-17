<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudentHub AI</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body{
            font-family:'Poppins',sans-serif;
            background:#f5f7fb;
        }

        .main-content{
            margin-left:260px;
            margin-top:80px;
            padding:25px;
        }

        .card{
            border:none;
            border-radius:20px;
            box-shadow:0 2px 12px rgba(0,0,0,.05);
        }
    </style>

</head>
<body>

@include('partials.sidebar')

@include('partials.navbar')

<div class="main-content">

    @yield('content')

</div>

</body>
</html>