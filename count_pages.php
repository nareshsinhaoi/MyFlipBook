<?php
$bookId = $_GET['bookId'] ?? '';
#$directory = 'public/images/' . $bookId;
$directory = 'images/' . $bookId;

if (is_dir($directory)) {
    $files = glob($directory . '/page-*.png');
    echo count($files);
} else {
    echo '0';
}
?>