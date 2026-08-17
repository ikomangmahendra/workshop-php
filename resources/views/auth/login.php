<?php /** @var string|null $error */ ?>
<h1 class="text-2xl font-bold mb-4">Login</h1>

<?php if (!empty($error)): ?>
    <p class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post" action="/login" class="max-w-sm space-y-4">
    <div>
        <label class="block font-semibold">Username</label>
        <input type="text" name="username" class="border rounded px-2 py-1 w-full">
    </div>

    <div>
        <label class="block font-semibold">Password</label>
        <input type="password" name="password" class="border rounded px-2 py-1 w-full">
    </div>

    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Log In</button>
</form>
