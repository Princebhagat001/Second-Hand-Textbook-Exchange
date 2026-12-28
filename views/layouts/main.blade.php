<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | BookVerse</title>
    <link
        rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700;800&display=swap"
    >
    <link rel="stylesheet" href="assets/css/style.css">
    @if($signedIn)
        <link rel="stylesheet" href="assets/css/books.css">
    @endif
</head>
<body class="{{ $signedIn ? 'member' : 'guest' }}">
    @include('partials.header')

    <main class="wrap">
        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>
