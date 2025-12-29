<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>SB Group</title>
    <!-- Include TailwindCSS CDN for styling -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 font-sans">

@include('partials.navbar')

<div class="container mx-auto px-4 py-8">
    @yield('content')
</div>

@include('partials.footer')

<!-- Optional: include your custom scripts -->
</body>
</html>
