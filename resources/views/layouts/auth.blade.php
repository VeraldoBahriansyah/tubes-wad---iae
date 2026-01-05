<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'FinanceMhs')</title>

    {{-- Poppins --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style> html, body { font-family: 'Poppins', sans-serif; } </style>

    @vite(['resources/css/app.css','resources/js/app.js'])

    {{-- Phosphor icons --}}
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>

<body class="bg-[#F5F7FA] text-slate-800">
    @yield('content')
</body>
</html>
