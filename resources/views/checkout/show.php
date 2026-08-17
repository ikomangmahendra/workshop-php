<?php /** @var array $items */ /** @var float $total */ ?>
<h1 class="text-2xl font-bold mb-4">Checkout</h1>

<table class="w-full text-left border-collapse mb-4">
    <thead>
        <tr class="border-b border-gray-300">
            <th class="py-2 pr-4">Product</th>
            <th class="py-2 pr-4">Unit Price</th>
            <th class="py-2 pr-4">Quantity</th>
            <th class="py-2 pr-4">Subtotal</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($items as $item): ?>
            <tr class="border-b border-gray-100">
                <td class="py-2 pr-4"><?= htmlspecialchars($item['product']['name']) ?></td>
                <td class="py-2 pr-4">$<?= number_format($item['product']['price'], 2) ?></td>
                <td class="py-2 pr-4"><?= (int) $item['quantity'] ?></td>
                <td class="py-2 pr-4">$<?= number_format($item['subtotal'], 2) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<p class="text-xl font-bold mb-4">Total: $<?= number_format($total, 2) ?></p>

<form method="post" action="/checkout">
    <button type="submit" class="bg-green-600 text-white px-6 py-3 rounded font-semibold">Confirm Purchase</button>
</form>
