<?php $page_title = 'Shopping Cart'; include 'view/header.php'; ?>
<h1>Your Shopping Cart</h1>

<?php if (!empty($message)) : ?>
  <div class="message <?php echo $message[0]; ?>"><?php echo e($message[1]); ?></div>
<?php endif; ?>

<?php if (empty($items)) : ?>
  <div class="message">Your cart is empty. <a href="index.php">Browse the catalog</a> to add items.</div>
<?php else : ?>
  <?php $editable = true; include 'view/cart_table.php'; ?>
  <div class="cart-actions">
    <a class="button secondary" href="index.php">Continue Shopping</a>
    <form action="index.php" method="post">
      <input type="hidden" name="action" value="checkout">
      <button type="submit">Checkout</button>
    </form>
  </div>
<?php endif; ?>
<?php include 'view/footer.php'; ?>
