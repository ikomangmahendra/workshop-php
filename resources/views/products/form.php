<?php
/** @var array|null $product */
/** @var array $categories */
/** @var array $errors */
$isEdit = $product !== null && isset($product['id']);
?>
<h1 class="text-2xl font-bold mb-4"><?= $isEdit ? 'Edit' : 'Create' ?> Product</h1>

<form method="post" action="<?= $isEdit ? '/product/edit' : '/products/create' ?>" class="max-w-md space-y-4">
    <?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
    <?php endif; ?>

    <div>
        <label class="block font-semibold">Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($product['name'] ?? '') ?>" class="border rounded px-2 py-1 w-full">
        <?php if (!empty($errors['name'])): ?>
            <p class="text-red-600 text-sm"><?= htmlspecialchars($errors['name']) ?></p>
        <?php endif; ?>
    </div>

    <div>
        <label class="block font-semibold">Price</label>
        <input type="text" name="price" value="<?= htmlspecialchars((string) ($product['price'] ?? '')) ?>" class="border rounded px-2 py-1 w-full">
        <?php if (!empty($errors['price'])): ?>
            <p class="text-red-600 text-sm"><?= htmlspecialchars($errors['price']) ?></p>
        <?php endif; ?>
    </div>

    <div>
        <label class="block font-semibold">Quantity</label>
        <input type="text" name="quantity" value="<?= htmlspecialchars((string) ($product['quantity'] ?? '')) ?>" class="border rounded px-2 py-1 w-full">
        <?php if (!empty($errors['quantity'])): ?>
            <p class="text-red-600 text-sm"><?= htmlspecialchars($errors['quantity']) ?></p>
        <?php endif; ?>
    </div>

    <div>
        <label class="block font-semibold">Expiry date (optional)</label>
        <input type="date" name="expiry_date" value="<?= htmlspecialchars($product['expiry_date'] ?? '') ?>" class="border rounded px-2 py-1 w-full">
    </div>

    <div>
        <label class="block font-semibold">Category</label>
        <select name="category_id" class="border rounded px-2 py-1 w-full">
            <option value="">— None —</option>
            <?php foreach ($categories as $category): ?>
                <option
                    value="<?= (int) $category['id'] ?>"
                    <?= (isset($product['category_id']) && (int) $product['category_id'] === (int) $category['id']) ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Save</button>
</form>
