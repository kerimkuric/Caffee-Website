<?php

function json_body(): array
{
    $raw = Flight::request()->getBody();
    $data = json_decode($raw, true);
    if (!is_array($data) || $data === []) {
        $data = Flight::request()->data->getData();
    }
    if (!is_array($data) || $data === []) {
        throw new AppException('Invalid JSON data or empty request body', 400);
    }
    return $data;
}

function path_id($id): int
{
    if (!is_numeric($id) || (int) $id < 1) {
        throw new AppException('Invalid id', 400);
    }
    return (int) $id;
}

/** The logged-in user from the verified token: id, email, role */
function current_user(): array
{
    return Flight::get('user');
}
