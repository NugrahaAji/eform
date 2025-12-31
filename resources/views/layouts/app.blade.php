<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet" />
    <title>Document</title>
</head>
<body>
    <x-navbar />
    @yield('content')
    <x-footer />


    <script async src="node_modules/@material-tailwind/html/scripts/ripple.js"></script>
</body>
</html>
