<?php
$products = [
    ['name' => 'Americano', 'category' => 'Coffee', 'price' => 110, 'stock' => 20, 'image' => 'americano.jpg'],
    ['name' => 'Spanish Latte', 'category' => 'Coffee', 'price' => 150, 'stock' => 12, 'image' => 'spanish_latte.jpg'],
    ['name' => 'Matcha Latte', 'category' => 'Non-Coffee', 'price' => 165, 'stock' => 4, 'image' => 'matcha_latte.jpg'],
    ['name' => 'Butter Croissant', 'category' => 'Pastry', 'price' => 95, 'stock' => 2, 'image' => 'butter_croissant.jpg'],
    ['name' => 'Ube Cheesecake', 'category' => 'Pastry', 'price' => 180, 'stock' => 0, 'image' => 'ube_cheesecake.jpg'],
    ['name' => 'Chocolate Cake Slice', 'category' => 'Pastry', 'price' => 160, 'stock' => 7, 'image' => 'chocolate_cake.jpg'],
];

function formatPrice($amount)
{
    return '₱' . number_format($amount, 2);
}

function totalItems($products)
{
    $total = 0;
    foreach ($products as $product) {
        $total += $product['stock'];
    }
    return $total;
}

function inventoryValue($products)
{
    $value = 0;
    foreach ($products as $product) {
        $value += $product['price'] * $product['stock'];
    }
    return $value;
}

require 'header.php';
?>

<p class="mb-6 text-lg">
    <strong><?= totalItems($products) ?></strong> items available,
    worth <strong><?= formatPrice(inventoryValue($products)) ?></strong>
</p>

<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    <?php foreach ($products as $product): ?>
        <?php
        if ($product['stock'] === 0) {
            $label = 'Out of Stock';
            $color = 'bg-red-100 text-red-800';
        } elseif ($product['stock'] <= 5) {
            $label = 'Low Stock';
            $color = 'bg-amber-100 text-amber-800';
        } else {
            $label = 'In Stock';
            $color = 'bg-green-100 text-green-800';
        }
        ?>
        <article class="rounded-lg border border-stone-200 bg-white p-5">
            <img src="assets/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>"
                class="mb-3 h-48 w-full rounded-md object-cover">
            <span class="inline-block rounded px-3 py-1 text-xs font-semibold <?= $color ?>"><?= $label ?></span>
            <h2 class="mt-3 font-display text-xl font-semibold"><?= htmlspecialchars($product['name']) ?></h2>
            <p class="text-stone-500"><?= htmlspecialchars($product['category']) ?></p>
            <p class="mt-4 text-2xl font-bold text-berry"><?= formatPrice($product['price']) ?></p>
            <p class="text-sm text-stone-600"><?= $product['stock'] ?> left</p>
        </article>
    <?php endforeach; ?>
</div>

<?php require 'footer.php'; ?>