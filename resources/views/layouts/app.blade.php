<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CUKIL - Luxury Garage</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #050505; }
    </style>
</head>
<body class="text-white">

    <x-navbar :username="$username ?? 'Guest'" />

    <main>
        @yield('content')
    </main>
    <x-footer />

</body>
</html>