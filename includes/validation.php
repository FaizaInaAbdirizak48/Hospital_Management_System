
<?php

// Check required fields
function validateRequired(array $data, array $fields): array
{
    $errors = [];

    foreach ($fields as $field) {

        if (
            !isset($data[$field]) ||
            trim((string)$data[$field]) === ''
        ) {
            $errors[$field] = "$field is required.";
        }
    }

    return $errors;
}

// Validate email address
function validateEmail(string $email): bool
{
    return filter_var(
        $email,
        FILTER_VALIDATE_EMAIL
    ) !== false;
}

// Validate positive integer
function validatePositiveInteger($value): bool
{
    return filter_var(
        $value,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    ) !== false;
}
