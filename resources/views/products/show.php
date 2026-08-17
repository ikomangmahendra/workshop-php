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

<form method="post" action="/cart/add" class="mt-6 flex items-end gap-2">
    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
    <div>
        <label class="block font-semibold">Quantity</label>
        <input type="number" name="quantity" value="1" min="1" class="border rounded px-2 py-1 w-20">
    </div>
    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Add to Cart</button>
</form>

<div class="mt-4 flex gap-3">
    <a href="/product/edit?id=<?= (int) $product['id'] ?>" class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded">Edit</a>
    <form method="post" action="/product/delete">
        <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">Delete</button>
    </form>
</div>
