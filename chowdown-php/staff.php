<?php
include 'db.php';
requireAdmin();
$user = getCurrentUser();
$q = trim($_GET['q'] ?? '');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $stock = intval($_POST['stock'] ?? 1);
    if ($name && $category && $price > 0 && $stock > 0) {
        $code = 'CD-' . rand(1000, 9999);
        $stmt = $mysqli->prepare('INSERT INTO inventory (item_code, name, category, price, stock) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('sssdi', $code, $name, $category, $price, $stock);
        $stmt->execute();
        header('Location: staff.php');
        exit;
    }
}
$result = searchInventory($mysqli, $q);
$inventory = $result->fetch_all(MYSQLI_ASSOC);
$totalValue = array_reduce($inventory, fn($sum, $item) => $sum + ($item['price'] * $item['stock']), 0);
$lowStockCount = count(array_filter($inventory, fn($item) => $item['stock'] <= 20));
$warehouseCapacity = min(100, round(array_reduce($inventory, fn($sum, $item) => $sum + $item['stock'], 0) / 150 * 100));
$categories = ['PROTEINS', 'FROZEN', 'CONDIMENTS', 'STAPLES'];
?>
<!DOCTYPE html>
<html class="dark" lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Archivo+Narrow:wght@400;600;700&family=Bricolage+Grotesque:wght@700;800&family=Be+Vietnam+Pro:wght@400;500;700&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #131313; }
        ::-webkit-scrollbar-thumb { background: #353534; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #ae8883; }
    </style>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-secondary-fixed": "#161e00",
                        "secondary-fixed": "#c3f400",
                        "on-secondary-container": "#556d00",
                        "inverse-on-surface": "#313030",
                        "on-tertiary": "#003909",
                        "on-background": "#e5e2e1",
                        "inverse-primary": "#c00014",
                        "background": "#131313",
                        "surface-container": "#201f1f",
                        "outline-variant": "#5d3f3c",
                        "outline": "#ae8883",
                        "on-secondary": "#283500",
                        "surface-container-highest": "#353534",
                        "on-primary-fixed": "#410002",
                        "on-primary-fixed-variant": "#93000d",
                        "on-tertiary-fixed-variant": "#005312",
                        "tertiary-container": "#348337",
                        "surface": "#131313",
                        "primary-container": "#e31e24",
                        "tertiary": "#88d982",
                        "error": "#ffb4ab",
                        "error-container": "#93000a",
                        "tertiary-fixed": "#a3f69c",
                        "secondary-fixed-dim": "#abd600",
                        "tertiary-fixed-dim": "#88d982",
                        "on-error": "#690005",
                        "primary": "#ffb4ab",
                        "surface-tint": "#ffb4ab",
                        "on-primary": "#690006",
                        "surface-container-lowest": "#0e0e0e",
                        "primary-fixed-dim": "#ffb4ab",
                        "on-secondary-fixed-variant": "#3c4d00",
                        "on-surface": "#e5e2e1",
                        "surface-container-high": "#2a2a2a",
                        "surface-bright": "#393939",
                        "secondary-container": "#c3f400",
                        "on-tertiary-fixed": "#002204",
                        "secondary": "#ffffff",
                        "on-surface-variant": "#e7bdb8",
                        "surface-variant": "#353534",
                        "on-tertiary-container": "#f1ffea",
                        "surface-dim": "#131313",
                        "primary-fixed": "#ffdad6",
                        "on-error-container": "#ffdad6",
                        "surface-container-low": "#1c1b1b",
                        "inverse-surface": "#e5e2e1",
                        "on-primary-container": "#fffafa"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "unit": "4px",
                        "stack-md": "24px",
                        "margin-mobile": "16px",
                        "gutter": "16px",
                        "margin-desktop": "40px",
                        "stack-lg": "48px",
                        "stack-sm": "8px"
                    },
                    "fontFamily": {
                        "price-lg": ["Archivo Narrow"],
                        "label-sm": ["Archivo Narrow"],
                        "display-lg": ["Bricolage Grotesque"],
                        "display-lg-mobile": ["Bricolage Grotesque"],
                        "headline-md": ["Bricolage Grotesque"],
                        "body-md": ["Be Vietnam Pro"]
                    },
                    "fontSize": {
                        "price-lg": ["24px", {"lineHeight": "24px", "fontWeight": "700"}],
                        "label-sm": ["12px", {"lineHeight": "16px", "fontWeight": "600"}],
                        "display-lg": ["48px", {"lineHeight": "52px", "letterSpacing": "-0.02em", "fontWeight": "800"}],
                        "display-lg-mobile": ["36px", {"lineHeight": "40px", "letterSpacing": "-0.02em", "fontWeight": "800"}],
                        "headline-md": ["28px", {"lineHeight": "32px", "fontWeight": "700"}],
                        "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}]
                    }
                },
            },
        }
    </script>
</head>
<body class="bg-background text-on-surface font-body-md min-h-screen">
<!-- TopAppBar Navigation Shell -->
<header class="docked full-width top-0 z-50 border-b-4 border-primary shadow-[4px_4px_0px_0px_#c3f400] bg-background">
<nav class="flex justify-between items-center w-full px-margin-mobile md:px-margin-desktop py-4 bg-background">
<div class="font-display-lg text-display-lg-mobile md:text-display-lg font-black text-primary tracking-tighter italic">CHOW DOWN</div>
<div class="hidden md:flex gap-gutter items-center">
<a class="text-on-surface font-medium hover:text-primary transition-colors hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none font-body-md text-body-md" href="#">Menu</a>
<a class="text-on-surface font-medium hover:text-primary transition-colors hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none font-body-md text-body-md" href="#">Frozen Packs</a>
<a class="text-on-surface font-medium hover:text-primary transition-colors hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none font-body-md text-body-md" href="#">Gallery</a>
<a class="text-on-surface font-medium hover:text-primary transition-colors hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none font-body-md text-body-md" href="#">Stores</a>
</div>
<a href="logout.php" class="bg-primary-container text-on-primary-container px-6 py-2 rounded-lg font-bold border-2 border-primary-container shadow-[4px_4px_0px_0px_#c3f400] active:scale-95 transition-all active:shadow-none">
                LOGOUT
            </a>
</nav>
</header>
<main class="px-margin-mobile md:px-margin-desktop py-stack-lg max-w-[1280px] mx-auto">
<!-- Dashboard Header & Summaries -->
<div class="flex flex-col md:flex-row justify-between items-end gap-stack-md mb-stack-lg">
<div class="w-full md:w-auto">
<h1 class="font-display-lg text-display-lg-mobile md:text-display-lg text-secondary-fixed mb-2">INVENTORY LEDGER</h1>
<p class="font-body-md text-on-surface-variant max-w-xl">Stock management for street food operations. Track supply levels, monitor low items, and log sales in real-time.</p>
</div>
<!-- Summary Bento Cluster -->
<div class="grid grid-cols-2 gap-gutter w-full md:w-auto">
<div class="bg-surface-container-high p-stack-sm border-2 border-outline rounded-lg shadow-[4px_4px_0px_0px_#e31e24] flex flex-col items-start min-w-[160px]">
<span class="font-label-sm text-label-sm uppercase tracking-widest text-outline">Total Value</span>
<span class="font-price-lg text-price-lg text-tertiary">R <?= number_format($totalValue, 2) ?></span>
</div>
<div class="bg-surface-container-high p-stack-sm border-2 border-outline rounded-lg shadow-[4px_4px_0px_0px_#c3f400] flex flex-col items-start min-w-[160px]">
<span class="font-label-sm text-label-sm uppercase tracking-widest text-outline">Low Stock Items</span>
<span class="font-price-lg text-price-lg text-primary-container"><?= str_pad($lowStockCount, 2, '0', STR_PAD_LEFT) ?></span>
</div>
</div>
</div>
<!-- CRUD Actions Bar -->
<div class="flex flex-col md:flex-row gap-gutter mb-gutter items-center">
<div class="relative w-full md:w-96">
<form method="GET">
<input name="q" value="<?= htmlspecialchars($q) ?>" class="w-full bg-surface-container-lowest border-2 border-white focus:border-secondary-fixed text-on-surface p-3 font-label-sm uppercase tracking-widest rounded-lg focus:outline-none transition-colors" placeholder="SEARCH INVENTORY..." type="text"/>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline">search</span>
</form>
</div>
<div class="flex gap-stack-sm w-full md:w-auto">
<button id="openAddModal" class="flex-1 md:flex-none bg-tertiary-container text-on-tertiary-container px-6 py-3 rounded-lg font-bold border-2 border-tertiary-container shadow-[4px_4px_0px_0px_#348337] flex items-center justify-center gap-2 active:scale-95 transition-all active:shadow-none">
<span class="material-symbols-outlined">add_box</span>
                    NEW ITEM
                </button>
<a href="export.php" class="flex-1 md:flex-none bg-surface-container-highest text-on-surface px-6 py-3 rounded-lg font-bold border-2 border-outline shadow-[4px_4px_0px_0px_#5d3f3c] flex items-center justify-center gap-2 active:scale-95 transition-all active:shadow-none">
<span class="material-symbols-outlined">download</span>
                    EXPORT CSV
                </a>
</div>
</div>
<!-- Digital Ledger Table -->
<div class="w-full overflow-x-auto bg-surface-container border-4 border-outline-variant rounded-xl shadow-[8px_8px_0px_0px_#201f1f]">
<table class="w-full text-left border-collapse">
<thead>
<tr class="border-b-4 border-outline-variant bg-surface-container-high">
<th class="px-6 py-4 font-label-sm text-label-sm uppercase tracking-widest text-secondary-fixed">ID</th>
<th class="px-6 py-4 font-label-sm text-label-sm uppercase tracking-widest text-secondary-fixed">Item Name</th>
<th class="px-6 py-4 font-label-sm text-label-sm uppercase tracking-widest text-secondary-fixed">Category</th>
<th class="px-6 py-4 font-label-sm text-label-sm uppercase tracking-widest text-secondary-fixed text-right">Price (Unit)</th>
<th class="px-6 py-4 font-label-sm text-label-sm uppercase tracking-widest text-secondary-fixed text-right">Stock</th>
<th class="px-6 py-4 font-label-sm text-label-sm uppercase tracking-widest text-secondary-fixed text-center">Actions</th>
</tr>
</thead>
<tbody class="divide-y-2 divide-outline-variant">
<?php foreach ($inventory as $item): ?>
<tr class="hover:bg-surface-container-highest transition-colors <?= $item['stock'] <= 20 ? 'bg-on-primary-fixed/20 hover:bg-on-primary-fixed/30' : '' ?>">
<td class="px-6 py-4 font-label-sm text-outline">#<?= htmlspecialchars($item['item_code']) ?></td>
<td class="px-6 py-4 font-body-md font-bold"><?= htmlspecialchars($item['name']) ?></td>
<td class="px-6 py-4">
<span class="inline-block px-3 py-1 bg-surface-container-lowest border border-outline text-[10px] uppercase font-black rounded-sm rotate-[-1deg]"><?= htmlspecialchars(ucfirst(strtolower($item['category']))) ?></span>
</td>
<td class="px-6 py-4 font-price-lg text-price-lg text-right">R <?= number_format($item['price'], 2) ?></td>
<td class="px-6 py-4 font-price-lg text-price-lg text-right <?= $item['stock'] <= 20 ? 'text-primary-container' : 'text-tertiary' ?>"><?= str_pad($item['stock'], 2, '0', STR_PAD_LEFT) ?></td>
<td class="px-6 py-4">
<div class="flex justify-center gap-2">
<a href="edit-item.php?id=<?= urlencode($item['item_code']) ?>" class="p-2 bg-surface-container-lowest border-2 border-outline hover:border-primary transition-colors rounded-lg">
<span class="material-symbols-outlined text-outline">edit</span>
</a>
<button class="p-2 bg-secondary-fixed text-on-secondary-fixed rounded-lg border-2 border-on-secondary-fixed active:scale-90 transition-transform" type="button" title="Quick Sale">
<span class="material-symbols-outlined">sell</span>
</button>
</div>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<!-- Visual Masonry Context (Street Culture Vibe) -->
<div class="mt-stack-lg grid grid-cols-1 md:grid-cols-3 gap-gutter">
<div class="bg-surface-container-high rounded-xl border-2 border-outline overflow-hidden h-64 group relative">
<img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500 opacity-60" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD0c90C2AeXN1HWfaLtAOzu7V7YXz60eAMgtGAjalYo0GhUmV_cQX2xAAbyK-eLzVXdJamWp-a1dsSWHX2z_2pwi91i_KRSRZwPDWyMJQY6Eslf31OkAN2syEmTTp7Z3eFfs4MVQZ9oBaE16MMx65ldsaWpU8R7Mgm5r3oiYrVTfE1dNpmzmOk2uNru-tRrLg00VEGYK3a8epfnWTsJYyDrIrTqh11O-0sdcfeY9c5G1IqFKAuLFWSsowqGZcNpR3_kXxkGgvH-y2FL" alt="Live Kitchen Feed" />
<div class="absolute inset-0 p-6 flex flex-col justify-end bg-gradient-to-t from-background to-transparent">
<span class="font-label-sm text-label-sm uppercase tracking-widest text-secondary-fixed">Live Kitchen Feed</span>
<h3 class="font-headline-md text-headline-md">Peak Hour Prep</h3>
</div>
</div>
<div class="bg-secondary-fixed text-on-secondary-fixed p-6 rounded-xl border-4 border-on-secondary-fixed shadow-[8px_8px_0px_0px_#556d00] flex flex-col justify-between h-64">
<span class="material-symbols-outlined text-4xl">local_shipping</span>
<div>
<h4 class="font-headline-md text-headline-md leading-none mb-2">SUPPLY RUN SCHEDULED</h4>
<p class="font-label-sm text-label-sm uppercase font-bold">ETA: 14:30 TODAY</p>
</div>
</div>
<div class="bg-surface-container-high rounded-xl border-2 border-outline overflow-hidden h-64 group relative">
<img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500 opacity-40" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDT-6_XJBYDhlHJ_3crV2VIRv2h02c9Rf9iE8W7W-s94tlQfSp9gjaG4UsUhsCgOQM1o7CEBASQ0aDM04fIGAg-VrW2fzzo4XQyklJuBiRt1mQsW1G0wPoUkEmIvzhTTl13kHwgQQtIiVHRmBNcHs0qKRNdnnF4dWf-xIhz3UDQM5siM1ld8zxtqx6sW2jaUeU7JRh95lmv7YBWYonLqdXpUhZUQnitckYXKPHTaEw1oZBGhgIh_yBcsSkrU6SGTB-Is2mO5FtDJkko" alt="Warehouse Status" />
<div class="absolute inset-0 p-6 flex flex-col justify-end bg-gradient-to-t from-background to-transparent">
<span class="font-label-sm text-label-sm uppercase tracking-widest text-primary">Warehouse Status</span>
<h3 class="font-headline-md text-headline-md">Stock Level: <?= $warehouseCapacity ?>%</h3>
</div>
</div>
</div>
</main>
<!-- Footer Shell -->
<footer class="full-width p-stack-lg border-t-4 border-outline-variant bg-surface-container-lowest mt-stack-lg">
<div class="flex flex-col md:flex-row justify-between items-center gap-stack-md w-full px-margin-mobile md:px-margin-desktop bg-surface-container-lowest">
<div class="font-display-lg text-headline-md font-black text-secondary-container">CHOW DOWN.</div>
<div class="flex flex-wrap justify-center gap-gutter">
<a class="font-label-sm text-label-sm uppercase tracking-widest text-on-surface-variant hover:text-primary underline decoration-2 underline-offset-4 transition-colors" href="#">Contact Us</a>
<a class="font-label-sm text-label-sm uppercase tracking-widest text-on-surface-variant hover:text-primary underline decoration-2 underline-offset-4 transition-colors" href="#">Store Locator</a>
<a class="font-label-sm text-label-sm uppercase tracking-widest text-on-surface-variant hover:text-primary underline decoration-2 underline-offset-4 transition-colors" href="#">WhatsApp Order</a>
<a class="font-label-sm text-label-sm uppercase tracking-widest text-on-surface-variant hover:text-primary underline decoration-2 underline-offset-4 transition-colors" href="#">Facebook Feed</a>
</div>
<div class="font-label-sm text-label-sm uppercase tracking-widest text-outline">
                © 2024 CHOW DOWN. STREET FOOD CULTURE.
            </div>
</div>
</footer>
<!-- Mobile Navigation Bar -->
<div class="md:hidden fixed bottom-0 left-0 right-0 bg-surface-container-high border-t-4 border-primary z-50 flex justify-around p-4">
<button class="flex flex-col items-center gap-1 text-secondary-fixed font-bold">
<span class="material-symbols-outlined" data-weight="fill">dashboard</span>
<span class="text-[10px] uppercase">Ledger</span>
</button>
<button class="flex flex-col items-center gap-1 text-on-surface-variant">
<span class="material-symbols-outlined">inventory_2</span>
<span class="text-[10px] uppercase">Items</span>
</button>
<button class="flex flex-col items-center gap-1 text-on-surface-variant">
<span class="material-symbols-outlined">analytics</span>
<span class="text-[10px] uppercase">Reports</span>
</button>
<button class="flex flex-col items-center gap-1 text-on-surface-variant">
<span class="material-symbols-outlined">settings</span>
<span class="text-[10px] uppercase">Admin</span>
</button>
</div>
</body>
</html>
