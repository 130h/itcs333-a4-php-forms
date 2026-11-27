<?php
declare(strict_types=1);

// Function 1: is the field filled in?
// trim() removes spaces from both ends, so a value
// made only of spaces counts as empty.
function validate_required(string $v): bool
{
    return trim($v) !== '';
}

// Function 2: is the email valid?
// filter_var() is a built-in PHP function that checks the email format.
// It returns false when the format is wrong (for example: abc).
function validate_email(string $v): bool
{
    return filter_var($v, FILTER_VALIDATE_EMAIL) !== false;
}

// Function 3: is the text length between $min and $max?
// mb_strlen() counts characters correctly, even for Arabic text.
// Example: the name must be between 2 and 60 characters.
function validate_length(string $v, int $min, int $max): bool
{
    $len = mb_strlen($v);
    return $len >= $min && $len <= $max;
}