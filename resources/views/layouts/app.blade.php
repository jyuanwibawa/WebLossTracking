<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Loss Track</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        html,
        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            /* Set height to full viewport height */
            overflow: hidden;
            /* Prevent the body itself from scrolling */
            font-family: 'Inter', sans-serif;
        }

        body {
            display: flex;
        }

        .main-content {
            flex-grow: 1;
            /* Allow content to take remaining space */
            padding: 30px;
            overflow-y: auto;
            /* Enable vertical scrolling ONLY for the content area */
            height: 100vh;
            /* Ensure it takes full height to enable scrolling within it */
        }
    </style>
</head>

<body>

    @include('component.sidebar')

    <div class="main-content">
        @yield('content')
    </div>

    {{-- Area untuk memuat skrip dari halaman lain --}}
    @stack('scripts')
</body>

</html>