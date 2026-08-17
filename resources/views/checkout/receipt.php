<?php /** @var array $sale */ /** @var array $items */ ?>
<div class="max-w-md mx-auto">
    <h1 class="text-2xl font-bold text-green-700 mb-1">Thank you!</h1>
    <p class="text-gray-600 mb-4">Receipt for Sale #<?= (int) $sale['id'] ?></p>
    <p class="text-sm text-gray-500 mb-4"><?= htmlspecialchars($sale['created_at']) ?></p>

    <table class="w-full text-left border-collapse mb-4">
        <thead>
            <tr class="border-b border-gray-300">
                <th class="py-2 pr-4">Product</th>
                <th class="py-2 pr-4">Qty</th>
                <th class="py-2 pr-4">Unit Price</th>
                <th class="py-2">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
                <tr class="border-b border-gray-100">
                    <td class="py-2 pr-4"><?= htmlspecialchars($item['product_name']) ?></td>
                    <td class="py-2 pr-4"><?= (int) $item['quantity'] ?></td>
                    <td class="py-2 pr-4">$<?= number_format($item['unit_price'], 2) ?></td>
                    <td class="py-2">$<?= number_format($item['quantity'] * $item['unit_price'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p class="text-xl font-bold mb-6">Total: $<?= number_format($sale['total'], 2) ?></p>

    <a href="/products" class="text-blue-600 hover:underline">Back to Products</a>
</div>
