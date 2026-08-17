<?php /** @var array $product */ ?>
<a href="/products" class="text-blue-600 hover:underline">&larr; Back to products</a>

<h1 class="text-2xl font-bold mt-4 mb-2"><?= htmlspecialchars($product['name']) ?></h1>
<p class="text-gray-600 mb-4"><?= htmlspecialchars($product['category_name'] ?? 'Uncategorized') ?></p>

<dl class="grid grid-cols-[max-content_1fr] gap-x-4 gap-y-1">
    <dt class="font-semibold">Price</dt>
    <dd>$<?= number_format($product['price'], 2) ?></dd>

    <dt class="font-semibold">Quantity in stock</dt>
    <dd><?= (int) $product['quantity'] ?></dd>

    <dt class="font-semibold">Expiry date</dt>
    <dd><?= htmlspecialchars($product['expiry_date'] ?? 'Not perishable') ?></dd>
</dl>
