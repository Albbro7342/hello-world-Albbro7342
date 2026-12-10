<?php
// View: shared page header. Expects $page_title and $cart_count (optional).
$cart_count = $cart_count ?? 0;
$action     = $action ?? 'list_products';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($page_title ?? 'Store'); ?> | Brown's Garage Supply</title>
  <style>
/* Brown's Garage Supply - base styles */
* { box-sizing: border-box; }
body { margin: 0; font-family: "Segoe UI", Arial, sans-serif; background: #f4f4f4; color: #222; display: flex; flex-direction: column; min-height: 100vh; }
.wrap { width: 100%; max-width: 1100px; margin: 0 auto; padding: 0 20px; }
main.wrap { flex: 1; padding-top: 30px; padding-bottom: 40px; }

.site-header { background: #1f2a36; color: #fff; }
.site-header .wrap { display: flex; justify-content: space-between; align-items: center; height: 64px; }
.logo { color: #fff; text-decoration: none; font-size: 1.5rem; font-weight: 700; }
.logo span { color: #f39c12; }
nav a { color: #ddd; text-decoration: none; margin-left: 24px; font-weight: 600; padding-bottom: 4px; }
nav a:hover, nav a.active { color: #fff; border-bottom: 3px solid #f39c12; }

h1 { margin-top: 0; }

.product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 20px; }
.product { background: #fff; border-radius: 8px; padding: 18px; box-shadow: 0 1px 4px rgba(0,0,0,.1); display: flex; flex-direction: column; }
.product img { width: 100%; border-radius: 6px; margin-bottom: 10px; }
.product h3 { margin: 0 0 8px; font-size: 1.1rem; }
.product .desc { color: #555; font-size: .92rem; flex: 1; }
.product .price { font-size: 1.3rem; font-weight: 700; color: #1f2a36; margin: 8px 0; }
.add-form { display: flex; justify-content: space-between; align-items: center; gap: 8px; }
input[type=number] { width: 64px; padding: 6px; border: 1px solid #bbb; border-radius: 4px; }
button, .button { white-space: nowrap; background: #f39c12; color: #fff; border: 0; border-radius: 4px; padding: 9px 16px; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-block; font-size: .95rem; }
button:hover, .button:hover { background: #d68910; }
button.small { padding: 6px 10px; font-size: .85rem; }
button.danger { background: #c0392b; } button.danger:hover { background: #a93226; }
.button.secondary { background: #1f2a36; }
table.cart { width: 100%; border-collapse: collapse; background: #fff; box-shadow: 0 1px 4px rgba(0,0,0,.1); }
table.cart th, table.cart td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
table.cart th { background: #1f2a36; color: #fff; }
table.cart tr.sum td { font-weight: 600; } table.cart tr.sum td:first-child { text-align: right; }
table.cart tr.total td { font-size: 1.15rem; background: #fdf2e0; }
form.inline { display: inline-flex; gap: 6px; align-items: center; margin: 0; }
.cart-actions { display: flex; justify-content: space-between; margin-top: 20px; }
.message { background: #fff; border-left: 5px solid #1f2a36; padding: 14px 18px; margin-bottom: 20px; border-radius: 4px; }
.message.success { border-color: #27ae60; } .message.error { border-color: #c0392b; }
.cart-count { background: #f39c12; color: #fff; border-radius: 10px; padding: 1px 8px; font-size: .8rem; margin-left: 4px; }
@media (max-width: 700px) {
  .site-header .wrap { height: auto; flex-direction: column; padding: 12px 20px; gap: 8px; }
  nav a { margin: 0 12px; }
  table.cart th, table.cart td { padding: 8px 6px; font-size: .85rem; }
  table.cart { min-width: 520px; }
  .cart-actions { flex-direction: column; gap: 12px; }
}
.table-wrap { overflow-x: auto; }
.site-footer { background: #1f2a36; color: #aaa; text-align: center; padding: 16px 0; font-size: .9rem; }
  </style>
</head>
<body>
<header class="site-header">
  <div class="wrap">
    <a class="logo" href="index.php">Brown's <span>Garage Supply</span></a>
    <nav>
      <a href="index.php" class="<?php echo $action === 'list_products' ? 'active' : ''; ?>">Catalog</a>
      <a href="index.php?action=view_cart" class="<?php echo $action === 'view_cart' ? 'active' : ''; ?>">Cart <span class="cart-count"><?php echo $cart_count; ?></span></a>
    </nav>
  </div>
</header>
<main class="wrap">
