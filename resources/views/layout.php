<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>POS App</title>
    <link rel="stylesheet" href="<?= \App\Core\Vite::asset('resources/css/app.css') ?>">
</head>
<body class="bg-gray-50 text-gray-900">
    <nav class="bg-blue-600 text-white px-6 py-4 flex gap-6 print:hidden">
        <a href="/" class="font-bold">POS App</a>
        <a href="/products" class="hover:underline">Products</a>
        <a href="/cart" class="hover:underline">Cart</a>
        <a href="/about" class="hover:underline">About</a>
    </nav>

    <main class="p-6">
        <?= $content ?>
    </main>

    <footer class="text-center text-sm text-gray-500 py-4 print:hidden">
        &copy; <?= date('Y') ?> POS App
    </footer>
</body>
</html>
