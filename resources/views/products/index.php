<?php /** @var array $products */ ?>
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Products</h1>
    <a href="/products/create" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Add Product</a>
</div>
<table class="w-full text-left border-collapse">
    <thead>
        <tr class="border-b border-gray-300">
            <th class="py-2 pr-4">Name</th>
            <th class="py-2 pr-4">Category</th>
            <th class="py-2 pr-4">Price</th>
            <th class="py-2 pr-4">Quantity</th>
            <th class="py-2"></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $product): ?>
            <tr class="border-b border-gray-100">
                <td class="py-2 pr-4"><?= htmlspecialchars($product['name']) ?></td>
                <td class="py-2 pr-4"><?= htmlspecialchars($product['category_name'] ?? '—') ?></td>
                <td class="py-2 pr-4">$<?= number_format($product['price'], 2) ?></td>
                <td class="py-2 pr-4">
                    <?php if ($product['quantity'] < 5): ?>
                        <span class="text-red-600 font-semibold">Low stock (<?= (int) $product['quantity'] ?>)</span>
                    <?php else: ?>
                        <?= (int) $product['quantity'] ?>
                    <?php endif; ?>
                </td>
                <td class="py-2">
                    <a href="/product?id=<?= (int) $product['id'] ?>" class="text-blue-600 hover:underline">View</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
