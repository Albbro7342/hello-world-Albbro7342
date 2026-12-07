<?php
// View: error page. Expects $error_message.
require_once __DIR__ . '/helpers.php';
$page_title = 'Error';
include __DIR__ . '/header.php';
?>
<h1>Something Went Wrong</h1>
<div class="message error"><?php echo e($error_message ?? 'An unexpected error occurred.'); ?></div>
<p><a class="button" href="index.php">Back to Catalog</a></p>
<?php include __DIR__ . '/footer.php'; ?>
