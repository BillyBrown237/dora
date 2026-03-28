<?php

namespace App\Models;

use App\Core\Database;

class Leave
{
    public static function all(): array
    {
        return Database::get()->query("
            SELECT c.*,
                   CONCAT(e.nom,  ' ', e.prenom) AS employe_nom,
                   CONCAT(a.nom,  ' ', a.prenom) AS approved_by_nom,
                   tc.libelle AS type_nom,
                   DATEDIFF(c.date_fin, c.date_debut) + 1 AS duree
            FROM conges c
            JOIN employes e   ON e.id  = c.employe_id
            JOIN types_conge tc ON tc.id = c.type_conge_id
            LEFT JOIN employes a ON a.id = c.approved_by
            ORDER BY c.created_at DESC
        ")->fetchAll();
    }

    public static function forEmployee(int $employeeId): array
    {
        $stmt = Database::get()->prepare("
            SELECT c.*, tc.libelle AS type_nom,
                   DATEDIFF(c.date_fin, c.date_debut) + 1 AS duree
            FROM conges c
            JOIN types_conge tc ON tc.id = c.type_conge_id
            WHERE c.employe_id = ?
            ORDER BY c.created_at DESC
        ");
        $stmt->execute([$employeeId]);
        return $stmt->fetchAll();
    }

    public static function create(array $d): int
    {
        $db = Database::get();
        $db->prepare("
            INSERT INTO conges (employe_id, type_conge_id, date_debut, date_fin, raison)
            VALUES (?, ?, ?, ?, ?)
        ")->execute([
            $d['employe_id'],
            $d['type_conge_id'],
            $d['date_debut'],
            $d['date_fin'],
            $d['raison'] ?? null,
        ]);
        return (int) $db->lastInsertId();
    }

    public static function approve(int $id, int $by): void
    {
        Database::get()->prepare("
            UPDATE conges SET statut='Approved', approved_by=?, approved_at=NOW() WHERE id=?
        ")->execute([$by, $id]);
    }

    public static function deny(int $id, int $by): void
    {
        Database::get()->prepare("
            UPDATE conges SET statut='Denied', approved_by=?, approved_at=NOW() WHERE id=?
        ")->execute([$by, $id]);
    }

    public static function delete(int $id): void
    {
        Database::get()->prepare("DELETE FROM conges WHERE id = ?")->execute([$id]);
    }

    public static function types(): array
    {
        return Database::get()->query("SELECT * FROM types_conge ORDER BY libelle")->fetchAll();
    }

    public static function pendingCount(): int
    {
        return (int) Database::get()
            ->query("SELECT COUNT(*) FROM conges WHERE statut = 'Pending'")
            ->fetchColumn();
    }
}
