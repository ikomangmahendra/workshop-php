<?php /** @var array $totals */ /** @var array $salesByDay */ /** @var array $topProducts */ ?>
<h1 class="text-2xl font-bold mb-4">Reports</h1>

<div class="flex gap-6 mb-6">
    <div class="bg-white border rounded px-6 py-4">
        <p class="text-sm text-gray-500">Total Revenue</p>
        <p class="text-2xl font-bold">$<?= number_format($totals['revenue'], 2) ?></p>
    </div>
    <div class="bg-white border rounded px-6 py-4">
        <p class="text-sm text-gray-500">Total Sales</p>
        <p class="text-2xl font-bold"><?= (int) $totals['sale_count'] ?></p>
    </div>
</div>

<h2 class="text-xl font-bold mb-2">Sales by Day</h2>
<table class="w-full text-left border-collapse mb-6">
    <thead>
        <tr class="border-b border-gray-300">
            <th class="py-2 pr-4">Day</th>
            <th class="py-2 pr-4">Sales</th>
            <th class="py-2">Revenue</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($salesByDay as $row): ?>
            <tr class="border-b border-gray-100">
                <td class="py-2 pr-4"><?= htmlspecialchars($row['day']) ?></td>
                <td class="py-2 pr-4"><?= (int) $row['sale_count'] ?></td>
                <td class="py-2">$<?= number_format($row['revenue'], 2) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($salesByDay)): ?>
            <tr><td class="py-2 text-gray-500" colspan="3">No sales yet.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<h2 class="text-xl font-bold mb-2">Top Products</h2>
<table class="w-full text-left border-collapse">
    <thead>
        <tr class="border-b border-gray-300">
            <th class="py-2 pr-4">Product</th>
            <th class="py-2 pr-4">Quantity Sold</th>
            <th class="py-2">Revenue</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($topProducts as $row): ?>
            <tr class="border-b border-gray-100">
                <td class="py-2 pr-4"><?= htmlspecialchars($row['name']) ?></td>
                <td class="py-2 pr-4"><?= (int) $row['total_quantity'] ?></td>
                <td class="py-2">$<?= number_format($row['total_revenue'], 2) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($topProducts)): ?>
            <tr><td class="py-2 text-gray-500" colspan="3">No sales yet.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
