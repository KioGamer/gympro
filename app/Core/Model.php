<?php

namespace App\Core;

/**
 * Modelo base — CRUD genérico con multi-tenancy.
 */
abstract class Model
{
    protected Database $db;
    protected string $table;
    protected string $primaryKey = 'id';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function find(int $id): mixed
    {
        return $this->db->fetch(
            "SELECT * FROM `{$this->table}` WHERE `{$this->primaryKey}` = :id LIMIT 1",
            ['id' => $id]
        );
    }

    public function all(string $orderBy = 'id DESC', int $limit = 100, int $offset = 0): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM `{$this->table}` ORDER BY {$orderBy} LIMIT :limit OFFSET :offset",
            ['limit' => $limit, 'offset' => $offset]
        );
    }

    /**
     * Busca registros con filtro de empresa/sede (multi-tenancy).
     */
    public function findByTenant(?int $empresaId, ?int $sedeId = null, string $orderBy = 'id DESC'): array
    {
        $where  = [];
        $params = [];

        if ($empresaId !== null) {
            $where[]  = 'empresa_id = :empresa_id';
            $params['empresa_id'] = $empresaId;
        }

        if ($sedeId !== null) {
            $where[]  = 'sede_id = :sede_id';
            $params['sede_id'] = $sedeId;
        }

        $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        return $this->db->fetchAll(
            "SELECT * FROM `{$this->table}` {$whereClause} ORDER BY {$orderBy}",
            $params
        );
    }

    public function create(array $data): int
    {
        $columns = implode(', ', array_map(fn($c) => "`{$c}`", array_keys($data)));
        $placeholders = implode(', ', array_map(fn($c) => ":{$c}", array_keys($data)));

        $this->db->execute(
            "INSERT INTO `{$this->table}` ({$columns}) VALUES ({$placeholders})",
            $data
        );

        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): int
    {
        $sets = implode(', ', array_map(fn($c) => "`{$c}` = :{$c}", array_keys($data)));
        $data['_id'] = $id;

        return $this->db->execute(
            "UPDATE `{$this->table}` SET {$sets} WHERE `{$this->primaryKey}` = :_id",
            $data
        );
    }

    public function delete(int $id): int
    {
        return $this->db->execute(
            "DELETE FROM `{$this->table}` WHERE `{$this->primaryKey}` = :id",
            ['id' => $id]
        );
    }

    public function count(array $conditions = []): int
    {
        $where  = [];
        $params = [];

        foreach ($conditions as $col => $val) {
            $where[]  = "`{$col}` = :{$col}";
            $params[$col] = $val;
        }

        $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $result = $this->db->fetch(
            "SELECT COUNT(*) AS total FROM `{$this->table}` {$whereClause}",
            $params
        );

        return (int)$result->total;
    }
}
