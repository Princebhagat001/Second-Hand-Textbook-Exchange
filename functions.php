<?php

function inputText(array $input, string $key): string
{
    $value = $input[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

// only accept whole numbers greater than zero as IDs
function positiveId(mixed $value): ?int
{
    if (!is_string($value) && !is_int($value)) {
        return null;
    }

    $id = filter_var($value, FILTER_VALIDATE_INT);
    if ($id === false || $id < 1) {
        return null;
    }

    return $id;
}

function takeNotice(string $key): string
{
    $notice = $_SESSION[$key] ?? '';
    unset($_SESSION[$key]);
    return $notice;
}

function uploadedImageName(string $mime): string
{
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
    if (!isset($allowed[$mime])) {
        throw new InvalidArgumentException('Unsupported image type.');
    }

    return bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
}
