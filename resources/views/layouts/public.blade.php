<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Sand By LDC' }}</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('images/favicon.png') }}" sizes="any">
    <link rel="icon" href="{{ asset('images/favicon.png') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">

    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>

    {{-- Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
</head>

<body class="font-sans antialiased">

    {{-- FULL WIDTH SLOT --}}
    @yield('full-width')

    {{-- HEADER --}}
    <header class="border-b bg-white">
        <div class="mx-auto max-w-7xl px-6 py-6 flex items-center justify-between">
            <h4 class="text-lg font-bold text-zinc-700">LDC Web Team Form</h4>
        </div>
    </header>

    {{-- CONTENT --}}
    <div class="min-h-screen mx-auto bg-white">
        <main>
            <div class="mx-auto max-w-7xl px-6 pb-12 py-12">
                {{-- CONTENT SLOT --}}
                {{ $slot }}
            </div>
        </main>
    </div>

    {{-- Footer --}}
    <footer class="border-t bg-white">
        <div class="mx-auto max-w-7xl px-6 py-6 text-center text-sm text-zinc-500">
            © {{ now()->year }} LDC Web Team · Tech Talk
        </div>
    </footer>
    @fluxScripts
</body>

</html>
