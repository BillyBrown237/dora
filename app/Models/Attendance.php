<?php

namespace App\Models;

use App\Core\Database;

class Attendance
{
    public static function all(): array
    {
        return Database::get()->query("
            SELECT p.*, CONCAT(e.nom, ' ', e.prenom) AS employe_nom, d.nom AS departement_nom
            FROM presences p
            JOIN employes e ON e.id = p.employe_id
            LEFT JOIN departements d ON d.id = e.departement_id
            ORDER BY p.date DESC, e.nom
        ")->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::get()->prepare("SELECT * FROM presences WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $d): int
    {
        $db = Database::get();
        $db->prepare("
            INSERT INTO presences (employe_id, date, heure_entree, heure_sortie, statut, notes)
            VALUES (?, ?, ?, ?, ?, ?)
        ")->execute([
            $d['employe_id'],
            $d['date'],
            $d['heure_entree'] ?: null,
            $d['heure_sortie'] ?: null,
            $d['statut'] ?? 'Present',
            $d['notes'] ?? null,
        ]);
        return (int) $db->lastInsertId();
    }

    public static function update(int $id, array $d): void
    {
        Database::get()->prepare("
            UPDATE presences
            SET employe_id=?, date=?, heure_entree=?, heure_sortie=?, statut=?, notes=?
            WHERE id = ?
        ")->execute([
            $d['employe_id'],
            $d['date'],
            $d['heure_entree'] ?: null,
            $d['heure_sortie'] ?: null,
            $d['statut'],
            $d['notes'] ?? null,
            $id,
        ]);
    }

    public static function delete(int $id): void
    {
        Database::get()->prepare("DELETE FROM presences WHERE id = ?")->execute([$id]);
    }

    public static function clockIn(int $employeeId): array
    {
        $db    = Database::get();
        $today = date('Y-m-d');
        $now   = date('H:i:s');

        $stmt = $db->prepare("SELECT * FROM presences WHERE employe_id = ? AND date = ?");
        $stmt->execute([$employeeId, $today]);
        $existing = $stmt->fetch();

        if (!$existing) {
            $db->prepare("
                INSERT INTO presences (employe_id, date, heure_entree, statut)
                VALUES (?, ?, ?, 'Present')
            ")->execute([$employeeId, $today, $now]);
            return ['action' => 'entree', 'heure' => substr($now, 0, 5)];
        }

        if (empty($existing['heure_sortie'])) {
            $db->prepare("UPDATE presences SET heure_sortie = ? WHERE id = ?")
               ->execute([$now, $existing['id']]);
            return ['action' => 'sortie', 'heure' => substr($now, 0, 5)];
        }

        return ['action' => 'already_complete'];
    }
}
