<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>POS App</title>
    <link rel="stylesheet" href="<?= \App\Core\Vite::asset('resources/css/app.css') ?>">
</head>
<body class="bg-gray-50 text-gray-900">
    <nav class="bg-blue-600 text-white px-6 py-4 flex gap-6 items-center print:hidden">
        <a href="/" class="font-bold">POS App</a>
        <a href="/products" class="hover:underline">Products</a>
        <a href="/cart" class="hover:underline">Cart</a>
        <a href="/about" class="hover:underline">About</a>
        <?php if (\App\Core\Auth::role() === 'admin'): ?>
            <a href="/reports" class="hover:underline">Reports</a>
        <?php endif; ?>
        <span class="flex-1"></span>
        <?php if (isset($_SESSION['username'])): ?>
            <span>Logged in as <?= htmlspecialchars($_SESSION['username']) ?></span>
            <form method="post" action="/logout">
                <button type="submit" class="hover:underline">Logout</button>
            </form>
        <?php else: ?>
            <a href="/login" class="hover:underline">Login</a>
        <?php endif; ?>
    </nav>

    <main class="p-6">
        <?= $content ?>
    </main>

    <footer class="text-center text-sm text-gray-500 py-4 print:hidden">
        &copy; <?= date('Y') ?> POS App
    </footer>
</body>
</html>
