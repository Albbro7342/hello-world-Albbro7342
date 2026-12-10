<?php
// Controller: every request comes here. The action decides which model
// functions to call and which view to show.
require_once 'model/database.php';
require_once 'model/product_db.php';
require_once 'model/cart_db.php';
require_once 'view/helpers.php';

$action = filter_input(INPUT_POST, 'action') ?? filter_input(INPUT_GET, 'action') ?? 'list_products';
$qty_1_99 = ['options' => ['min_range' => 1, 'max_range' => 99]];
$qty_0_99 = ['options' => ['min_range' => 0, 'max_range' => 99]];

switch ($action) {

    case 'list_products':
        $products   = get_products();
        $error      = filter_input(INPUT_GET, 'error') ? 'Please enter a quantity from 1 to 99.' : '';
        $cart_count = cart_count();
        include 'view/catalog.php';
        break;

    case 'add_to_cart':
        $product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
        $quantity   = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT, $qty_1_99);
        if (!$product_id || !get_product($product_id) || !$quantity) {
            header('Location: index.php?error=qty');
            exit();
        }
        if (get_cart_quantity($product_id) + $quantity > MAX_QTY) {
            add_to_cart($product_id, $quantity);   // The model caps the quantity at 99.
            header('Location: index.php?action=view_cart&msg=limit');
            exit();
        }
        add_to_cart($product_id, $quantity);
        header('Location: index.php?action=view_cart&msg=added');   // Redirect so a refresh doesn't add it again.
        exit();

    case 'update_cart':
        $id       = filter_input(INPUT_POST, 'cart_item_id', FILTER_VALIDATE_INT);
        $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT, $qty_0_99);
        if ($id && $quantity !== false && $quantity !== null) {
            update_cart_item($id, $quantity);
            header('Location: index.php?action=view_cart&msg=updated');
        } else {
            header('Location: index.php?action=view_cart&msg=badqty');
        }
        exit();

    case 'remove_item':
        $id = filter_input(INPUT_POST, 'cart_item_id', FILTER_VALIDATE_INT);
        if ($id) { remove_cart_item($id); }
        header('Location: index.php?action=view_cart&msg=removed');
        exit();

    case 'view_cart':
        $messages = [
            'added'   => ['success', 'Item added to your cart.'],
            'updated' => ['success', 'Your cart has been updated.'],
            'removed' => ['success', 'Item removed from your cart.'],
            'badqty'  => ['error',   'Please enter a quantity from 0 to 99.'],
            'limit'   => ['error',   'You can have up to 99 of one item. The quantity was set to 99.'],
            'empty'   => ['error',   'Your cart is empty. Add an item before checking out.'],
        ];
        $message    = $messages[filter_input(INPUT_GET, 'msg') ?? ''] ?? null;
        $items      = get_cart_items();
        $totals     = cart_totals($items);
        $cart_count = cart_count();
        include 'view/cart.php';
        break;

    case 'checkout':
        $items = get_cart_items();
        if (empty($items)) {
            header('Location: index.php?action=view_cart&msg=empty');
            exit();
        }
        $totals = cart_totals($items);
        clear_cart();
        $cart_count = 0;
        include 'view/checkout.php';
        break;

    default:
        $error_message = 'That page does not exist.';
        include 'view/error.php';
}
