<?php /** @var array $items */ /** @var float $total */ ?>
<h1 class="text-2xl font-bold mb-4">Your Cart</h1>

<?php if (empty($items)): ?>
    <p class="text-gray-600">Your cart is empty. <a href="/products" class="text-blue-600 hover:underline">Browse products</a>.</p>
<?php else: ?>
    <table class="w-full text-left border-collapse mb-4">
        <thead>
            <tr class="border-b border-gray-300">
                <th class="py-2 pr-4">Product</th>
                <th class="py-2 pr-4">Unit Price</th>
                <th class="py-2 pr-4">Quantity</th>
                <th class="py-2 pr-4">Subtotal</th>
                <th class="py-2"></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
                <tr class="border-b border-gray-100">
                    <td class="py-2 pr-4"><?= htmlspecialchars($item['product']['name']) ?></td>
                    <td class="py-2 pr-4">$<?= number_format($item['product']['price'], 2) ?></td>
                    <td class="py-2 pr-4">
                        <form method="post" action="/cart/update" class="flex gap-2">
                            <input type="hidden" name="product_id" value="<?= (int) $item['product']['id'] ?>">
                            <input type="number" name="quantity" value="<?= (int) $item['quantity'] ?>" min="0" class="border rounded px-2 py-1 w-16">
                            <button type="submit" class="bg-gray-200 hover:bg-gray-300 px-2 py-1 rounded text-sm">Update</button>
                        </form>
                    </td>
                    <td class="py-2 pr-4">$<?= number_format($item['subtotal'], 2) ?></td>
                    <td class="py-2">
                        <form method="post" action="/cart/remove">
                            <input type="hidden" name="product_id" value="<?= (int) $item['product']['id'] ?>">
                            <button type="submit" class="text-red-600 hover:underline">Remove</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p class="text-xl font-bold mb-4">Total: $<?= number_format($total, 2) ?></p>

    <a href="/checkout" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Proceed to Checkout</a>
<?php endif; ?>
