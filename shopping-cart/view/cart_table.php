<?php
// View: cart table used on the cart page and the checkout summary.
// Set $editable = true to show the update and remove buttons.
$editable = $editable ?? false;
?>
<div class="table-wrap">
<table class="cart">
  <tr><th>Product</th><th>Price</th><th>Quantity</th><th>Total</th><?php if ($editable) echo '<th></th>'; ?></tr>
  <?php foreach ($items as $item) : ?>
  <tr>
    <td><?php echo e($item['name']); ?></td>
    <td><?php echo money($item['price']); ?></td>
    <td>
      <?php if ($editable) : ?>
        <form action="index.php" method="post" class="inline">
          <input type="hidden" name="action" value="update_cart">
          <input type="hidden" name="cart_item_id" value="<?php echo $item['cart_item_id']; ?>">
          <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="0" max="99" required>
          <button type="submit" class="small">Update</button>
        </form>
      <?php else : echo $item['quantity']; endif; ?>
    </td>
    <td><?php echo money($item['line_total']); ?></td>
    <?php if ($editable) : ?>
    <td>
      <form action="index.php" method="post" class="inline">
        <input type="hidden" name="action" value="remove_item">
        <input type="hidden" name="cart_item_id" value="<?php echo $item['cart_item_id']; ?>">
        <button type="submit" class="small danger">Remove</button>
      </form>
    </td>
    <?php endif; ?>
  </tr>
  <?php endforeach; ?>
  <tr class="sum"><td colspan="3">Subtotal</td><td><?php echo money($totals['subtotal']); ?></td><?php if ($editable) echo '<td></td>'; ?></tr>
  <tr class="sum"><td colspan="3">Sales Tax (<?php echo TAX_RATE * 100; ?>%)</td><td><?php echo money($totals['tax']); ?></td><?php if ($editable) echo '<td></td>'; ?></tr>
  <tr class="sum total"><td colspan="3">Order Total</td><td><?php echo money($totals['total']); ?></td><?php if ($editable) echo '<td></td>'; ?></tr>
</table>
</div>
