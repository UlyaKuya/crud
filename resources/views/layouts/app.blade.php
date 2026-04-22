<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk</title>

    {{-- BOOTSTRAP --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- FONT ROBOTO --}}
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

    {{-- ALPINE JS --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- GLOBAL STYLE --}}
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            font-size: 14px;
        }
    </style>

    @livewireStyles
</head>

<body>

    {{-- CONTENT --}}
    <div class="container py-4">
        @yield('content')
    </div>

    {{-- LIVEWIRE SCRIPTS --}}
    @livewireScripts

    {{-- LIVEWIRE EVENT SCRIPT --}}
    <script>
        document.addEventListener('livewire:init', () => {

            Livewire.on('focus-harga', () => {
                setTimeout(() => {
                    document.getElementById('harga')?.focus();
                }, 50);
            });

            Livewire.on('focus-stok', () => {
                setTimeout(() => {
                    document.getElementById('stok')?.focus();
                }, 50);
            });

        });
    </script>

</body>

</html>