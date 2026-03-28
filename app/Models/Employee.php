<?php

namespace App\Models;

use App\Core\Database;

class Employee
{
    public static function all(): array
    {
        return Database::get()->query("
            SELECT e.id, e.nom, e.prenom, e.email, e.telephone,
                   e.departement_id, e.poste_id, e.type_contrat,
                   e.date_embauche, e.date_fin_contrat, e.salaire,
                   e.statut, e.adresse, e.role, e.created_at,
                   p.libelle AS poste_nom, d.nom AS departement_nom
            FROM employes e
            LEFT JOIN postes p ON p.id = e.poste_id
            LEFT JOIN departements d ON d.id = e.departement_id
            ORDER BY e.nom, e.prenom
        ")->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::get()->prepare("
            SELECT e.id, e.nom, e.prenom, e.email, e.telephone,
                   e.departement_id, e.poste_id, e.type_contrat,
                   e.date_embauche, e.date_fin_contrat, e.salaire,
                   e.statut, e.adresse, e.role, e.created_at,
                   p.libelle AS poste_nom, d.nom AS departement_nom
            FROM employes e
            LEFT JOIN postes p ON p.id = e.poste_id
            LEFT JOIN departements d ON d.id = e.departement_id
            WHERE e.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function active(): array
    {
        return Database::get()->query("
            SELECT id, nom, prenom FROM employes WHERE statut = 'Active' ORDER BY nom, prenom
        ")->fetchAll();
    }

    public static function create(array $d): int
    {
        $db   = Database::get();
        $hash = !empty($d['password']) ? password_hash($d['password'], PASSWORD_DEFAULT) : null;
        $role = self::sanitizeRole($d['role'] ?? null);
        $stmt = $db->prepare("
            INSERT INTO employes
                (nom, prenom, email, telephone, departement_id, poste_id, type_contrat,
                 date_embauche, date_fin_contrat, salaire, statut, adresse, password, role)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $d['nom'],
            $d['prenom'] ?? null,
            $d['email'],
            $d['telephone'] ?? null,
            $d['departement_id'] ?: null,
            $d['poste_id'] ?: null,
            $d['type_contrat'] ?? null,
            $d['date_embauche'] ?: null,
            $d['date_fin_contrat'] ?: null,
            $d['salaire'] ?: null,
            $d['statut'] ?? 'Active',
            $d['adresse'] ?? null,
            $hash,
            $role,
        ]);
        return (int) $db->lastInsertId();
    }

    public static function update(int $id, array $d): void
    {
        Database::get()->prepare("
            UPDATE employes SET
                nom = ?, prenom = ?, email = ?, telephone = ?,
                departement_id = ?, poste_id = ?, type_contrat = ?,
                date_embauche = ?, date_fin_contrat = ?,
                salaire = ?, statut = ?, adresse = ?
            WHERE id = ?
        ")->execute([
            $d['nom'],
            $d['prenom'] ?? null,
            $d['email'],
            $d['telephone'] ?? null,
            $d['departement_id'] ?: null,
            $d['poste_id'] ?: null,
            $d['type_contrat'] ?? null,
            $d['date_embauche'] ?: null,
            $d['date_fin_contrat'] ?: null,
            $d['salaire'] ?: null,
            $d['statut'] ?? 'Active',
            $d['adresse'] ?? null,
            $id,
        ]);
    }

    public static function setAccess(int $id, ?string $role, ?string $password): void
    {
        $db   = Database::get();
        $role = self::sanitizeRole($role);
        if ($password !== null) {
            $db->prepare("UPDATE employes SET role = ?, password = ? WHERE id = ?")
               ->execute([$role, password_hash($password, PASSWORD_DEFAULT), $id]);
        } else {
            $db->prepare("UPDATE employes SET role = ? WHERE id = ?")
               ->execute([$role, $id]);
        }
    }

    public static function delete(int $id): void
    {
        Database::get()->prepare("DELETE FROM employes WHERE id = ?")->execute([$id]);
    }

    public static function setPin(int $id, string $pin): void
    {
        Database::get()->prepare("
            INSERT INTO employe_pins (employe_id, code_hash)
            VALUES (?, ?)
            ON DUPLICATE KEY UPDATE code_hash = VALUES(code_hash), updated_at = NOW()
        ")->execute([$id, password_hash($pin, PASSWORD_DEFAULT)]);
    }

    public static function verifyPin(int $id, string $pin): ?array
    {
        $stmt = Database::get()->prepare("
            SELECT e.id, e.nom, e.prenom, ep.code_hash
            FROM employes e
            JOIN employe_pins ep ON ep.employe_id = e.id
            WHERE e.id = ? AND e.statut = 'Active'
        ");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if (!$row || !password_verify($pin, $row['code_hash'])) return null;
        return $row;
    }

    private static function sanitizeRole(?string $role): ?string
    {
        return in_array($role, ['admin', 'hr', 'employee']) ? $role : null;
    }
}
