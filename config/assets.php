<?php
function assetUrl(string $path): string
{
    $version = substr(hash_file('sha256', __DIR__ . '/../' . $path), 0, 12);
    return $path . '?v=' . $version;
}
