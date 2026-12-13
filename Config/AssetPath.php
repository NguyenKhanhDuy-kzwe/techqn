<?php
// Đồng bộ đường dẫn ảnh cũ trong database với thư mục Public hiện tại.
function techqnImage($imagePath, $fallback = "Public/icons/laptop.svg")
{
    $imagePath = str_replace('\\', '/', (string)$imagePath);
    $imagePath = preg_replace('~^(?:\.\./|\./|/)+~', '', $imagePath);
    $imagePath = str_replace('Public/assets/', 'Public/', $imagePath);
    if (strpos($imagePath, 'Public/') !== 0 || !is_file(__DIR__ . '/../' . $imagePath))
    {
        return $fallback;
    }
    return $imagePath;
}
