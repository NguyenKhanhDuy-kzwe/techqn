<?php

// Chuẩn hóa đường dẫn ảnh cũ, chỉ trả về file ảnh trong Public/images.
function techqnImage($imagePath, $fallback = "Public/images/icons/laptop.svg")
{
    $imagePath = str_replace('\\', '/', (string)$imagePath);
    $imagePath = preg_replace('~^(?:\.\./|\./|/)+~', '', $imagePath);
    $imagePath = str_replace('Public/assets/', 'Public/', $imagePath);
    $imagePath = str_replace('Public/icons/', 'Public/images/icons/', $imagePath);
    $root = realpath(__DIR__ . '/../Public/images');
    $file = realpath(__DIR__ . '/../' . $imagePath);
    if (!$file || !is_file($file) || strpos($file, $root . DIRECTORY_SEPARATOR) !== 0 ||
        !in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg','jpeg','jpe','png','webp','gif','svg'], true))
    {
        return $fallback;
    }
    return $imagePath;
}
