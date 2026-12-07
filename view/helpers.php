<?php
// View helpers.
function money($amount) {
    return '$' . number_format($amount, 2);
}
function e($text) {   // Escape text for safe HTML output.
    return htmlspecialchars($text ?? '', ENT_QUOTES);
}
