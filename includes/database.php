<?php
declare(strict_types=1);

function db_all(string $sql, array $params = []): array
{
    $statement = get_pdo()->prepare($sql);
    $statement->execute($params);

    return $statement->fetchAll();
}

function db_one(string $sql, array $params = []): ?array
{
    $statement = get_pdo()->prepare($sql);
    $statement->execute($params);
    $row = $statement->fetch();

    return $row === false ? null : $row;
}

function db_value(string $sql, array $params = []): mixed
{
    $statement = get_pdo()->prepare($sql);
    $statement->execute($params);

    return $statement->fetchColumn();
}

function db_execute(string $sql, array $params = []): bool
{
    $statement = get_pdo()->prepare($sql);

    return $statement->execute($params);
}

function db_insert_id(): string
{
    return get_pdo()->lastInsertId();
}
