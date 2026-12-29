<?php
function validate_leave(string $officer, string $start, string $end): array
{
    $errors = [];
    if (trim($officer) === '') $errors[] = 'Officer name is required.';
    $valid = fn($d) => ($x = DateTime::createFromFormat('!Y-m-d', $d)) && $x->format('Y-m-d') === $d;
    if (!$valid($start) || !$valid($end)) $errors[] = 'Enter valid dates.';
    elseif ($end < $start) $errors[] = 'End date is before start date.';
    return $errors;
}

function db(): PDO
{
    return new PDO('mysql:host=db;dbname=leave;charset=utf8mb4', 'root', getenv('DB_PASSWORD'),
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
}
