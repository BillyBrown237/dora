<?php

namespace App\Models;

use App\Core\Database;

class Department
{
    public static function all(): array
    {
        return Database::get()->query("
            SELECT d.*, CONCAT(e.nom, ' ', e.prenom) AS responsable_nom
            FROM departements d
            LEFT JOIN employes e ON e.id = d.responsable_id
            ORDER BY d.nom
        ")->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::get()->prepare("
            SELECT d.*, CONCAT(e.nom, ' ', e.prenom) AS responsable_nom
            FROM departements d
            LEFT JOIN employes e ON e.id = d.responsable_id
            WHERE d.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $d): int
    {
        $db = Database::get();
        $db->prepare("
            INSERT INTO departements (nom, responsable_id, description, email)
            VALUES (?, ?, ?, ?)
        ")->execute([
            $d['nom'],
            $d['responsable_id'] ?: null,
            $d['description'] ?? null,
            $d['email'] ?? null,
        ]);
        return (int) $db->lastInsertId();
    }

    public static function update(int $id, array $d): void
    {
        Database::get()->prepare("
            UPDATE departements SET nom = ?, responsable_id = ?, description = ?, email = ?
            WHERE id = ?
        ")->execute([
            $d['nom'],
            $d['responsable_id'] ?: null,
            $d['description'] ?? null,
            $d['email'] ?? null,
            $id,
        ]);
    }

    public static function delete(int $id): void
    {
        Database::get()->prepare("DELETE FROM departements WHERE id = ?")->execute([$id]);
    }

    public static function headCounts(): array
    {
        $rows = Database::get()->query("
            SELECT departement_id, COUNT(*) AS total
            FROM employes WHERE statut = 'Active'
            GROUP BY departement_id
        ")->fetchAll();
        return array_column($rows, 'total', 'departement_id');
    }
}
