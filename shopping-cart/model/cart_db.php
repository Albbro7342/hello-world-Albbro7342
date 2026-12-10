<?php
// Model: cart data (CREATE, READ, UPDATE, DELETE).

const TAX_RATE = 0.06;
const MAX_QTY  = 99;    // Most of one product a customer can have in the cart.

// CREATE: add a product. If it's already in the cart, add to its quantity.
function add_to_cart($product_id, $quantity) {
    global $db;
    $sql = 'INSERT INTO cart_items (customer_id, product_id, quantity)
            VALUES (:customer, :product, :qty)
            ON DUPLICATE KEY UPDATE quantity = LEAST(quantity + VALUES(quantity), ' . MAX_QTY . ')';
    $stmt = $db->prepare($sql);
    $stmt->execute([':customer' => CUSTOMER_ID, ':product' => $product_id, ':qty' => $quantity]);
}

// READ: how many of one product are already in the cart (0 if none).
function get_cart_quantity($product_id) {
    global $db;
    $stmt = $db->prepare('SELECT quantity FROM cart_items WHERE customer_id = :customer AND product_id = :product');
    $stmt->execute([':customer' => CUSTOMER_ID, ':product' => $product_id]);
    return (int) $stmt->fetchColumn();
}

// READ: every item in the cart with its product name, price and line total.
function get_cart_items() {
    global $db;
    $sql = 'SELECT c.cart_item_id, c.product_id, c.quantity, p.name, p.price,
                   (p.price * c.quantity) AS line_total
            FROM cart_items c
            JOIN products p ON p.product_id = c.product_id
            WHERE c.customer_id = :customer
            ORDER BY c.date_added';
    $stmt = $db->prepare($sql);
    $stmt->execute([':customer' => CUSTOMER_ID]);
    return $stmt->fetchAll();
}

// READ: total number of items (for the nav bar).
function cart_count() {
    global $db;
    $stmt = $db->prepare('SELECT COALESCE(SUM(quantity), 0) FROM cart_items WHERE customer_id = :customer');
    $stmt->execute([':customer' => CUSTOMER_ID]);
    return (int) $stmt->fetchColumn();
}

// Subtotal, tax and total for a list of cart items.
function cart_totals($items) {
    $subtotal = array_sum(array_column($items, 'line_total'));
    $tax      = round($subtotal * TAX_RATE, 2);
    return ['subtotal' => $subtotal, 'tax' => $tax, 'total' => $subtotal + $tax];
}

// UPDATE: change a quantity. Business rule: 0 removes the item.
function update_cart_item($cart_item_id, $quantity) {
    global $db;
    if ($quantity == 0) {
        remove_cart_item($cart_item_id);
        return;
    }
    $stmt = $db->prepare('UPDATE cart_items SET quantity = :qty
                          WHERE cart_item_id = :id AND customer_id = :customer');
    $stmt->execute([':qty' => $quantity, ':id' => $cart_item_id, ':customer' => CUSTOMER_ID]);
}

// DELETE: one item.
function remove_cart_item($cart_item_id) {
    global $db;
    $stmt = $db->prepare('DELETE FROM cart_items WHERE cart_item_id = :id AND customer_id = :customer');
    $stmt->execute([':id' => $cart_item_id, ':customer' => CUSTOMER_ID]);
}

// DELETE: the whole cart (used at checkout).
function clear_cart() {
    global $db;
    $stmt = $db->prepare('DELETE FROM cart_items WHERE customer_id = :customer');
    $stmt->execute([':customer' => CUSTOMER_ID]);
}
