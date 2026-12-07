<?php $page_title = 'Order Complete'; include 'view/header.php'; ?>
<h1>Thank You for Your Order!</h1>
<div class="message success">Your order has been placed. Here is your summary.</div>
<?php $editable = false; include 'view/cart_table.php'; ?>
<p><a class="button" href="index.php">Continue Shopping</a></p>
<?php include 'view/footer.php'; ?>
