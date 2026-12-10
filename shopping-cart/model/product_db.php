<?php
// Model: product data (READ).

function get_products() {
    global $db;
    return $db->query('SELECT * FROM products ORDER BY name')->fetchAll();
}

function get_product($product_id) {
    global $db;
    $stmt = $db->prepare('SELECT * FROM products WHERE product_id = :id');
    $stmt->execute([':id' => $product_id]);
    return $stmt->fetch();
}
