<?php $page_title = 'Catalog'; include 'view/header.php'; ?>
<h1>Product Catalog</h1>

<?php if (!empty($error)) : ?>
  <div class="message error"><?php echo e($error); ?></div>
<?php endif; ?>

<div class="product-grid">
<?php foreach ($products as $p) : ?>
  <div class="product">
    <?php if (!empty($p['image_file']) && file_exists('images/' . $p['image_file'])) : ?>
      <img src="images/<?php echo e($p['image_file']); ?>" alt="<?php echo e($p['name']); ?>">
    <?php endif; ?>
    <h3><?php echo e($p['name']); ?></h3>
    <p class="desc"><?php echo e($p['description']); ?></p>
    <p class="price"><?php echo money($p['price']); ?></p>
    <form action="index.php" method="post" class="add-form">
      <input type="hidden" name="action" value="add_to_cart">
      <input type="hidden" name="product_id" value="<?php echo $p['product_id']; ?>">
      <label>Qty <input type="number" name="quantity" value="1" min="1" max="99" required></label>
      <button type="submit">Add to Cart</button>
    </form>
  </div>
<?php endforeach; ?>
</div>
<?php include 'view/footer.php'; ?>
