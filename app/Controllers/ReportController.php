<?php

namespace App\Controllers;

use App\Core\{Database, View};
use App\Models\Department;

class ReportController extends BaseController
{
    public function index(): void
    {
        View::render('reports/index', ['departments' => Department::all()]);
    }

    public function data(): void
    {
        $db        = Database::get();
        $dept      = $_GET['departement'] ?? '';
        $dateDebut = $_GET['date_debut']  ?? date('Y-m-01');
        $dateFin   = $_GET['date_fin']    ?? date('Y-m-t');

        $stmt = $db->prepare("
            SELECT e.id,
                   CONCAT(e.nom,' ',e.prenom) AS nom_complet,
                   d.nom AS departement,
                   COUNT(p.id) AS total_jours,
                   SUM(p.statut = 'Present') AS presences,
                   SUM(p.statut = 'Absent')  AS absences,
                   ROUND(SUM(
                       CASE WHEN p.statut='Present'
                            AND p.heure_entree IS NOT NULL
                            AND p.heure_sortie IS NOT NULL
                       THEN TIMESTAMPDIFF(MINUTE, p.heure_entree, p.heure_sortie) / 60.0
                       ELSE 0 END
                   ), 2) AS heures
            FROM employes e
            LEFT JOIN departements d ON d.id = e.departement_id
            LEFT JOIN presences p
                ON p.employe_id = e.id AND p.date BETWEEN ? AND ?
            WHERE (? = '' OR d.nom = ?)
            GROUP BY e.id, e.nom, e.prenom, d.nom
            ORDER BY e.nom
        ");
        $stmt->execute([$dateDebut, $dateFin, $dept, $dept]);
        $this->json($stmt->fetchAll());
    }
}
