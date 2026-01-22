<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet" />
    <title>E-Form Bank Lampung</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('images/EForm.ico') }}" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="bg-[#f0f0f0]">

    <!-- Sidebar Component (Fixed Position) -->
    <x-sidebar />

    <!-- Main Content Area - dengan margin-left untuk memberi ruang sidebar -->
    <main class="ml-0 lg:ml-[21rem] min-h-screen px-8 py-2">
        <div class="min-h-[200vh]">
            @yield('content')
            @stack('modals')
        </div>
    </main>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>


</body>
</html>
