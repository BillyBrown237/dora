<?php

namespace App\Controllers;

use App\Core\{Database, View};
use App\Models\Leave;
use App\Middleware\Auth;

class DashboardController extends BaseController
{
    public function index(): void
    {
        $db = Database::get();

        $stats = [
            'total_employes'     => $db->query("SELECT COUNT(*) FROM employes")->fetchColumn(),
            'employes_actifs'    => $db->query("SELECT COUNT(*) FROM employes WHERE statut='Active'")->fetchColumn(),
            'total_departements' => $db->query("SELECT COUNT(*) FROM departements")->fetchColumn(),
            'conges_attente'     => Leave::pendingCount(),
            'absents_aujourdhui' => $db->query("SELECT COUNT(*) FROM presences WHERE date=CURDATE() AND statut='Absent'")->fetchColumn(),
        ];

        $pendingLeaves = Auth::isHR() ? $db->query("
            SELECT c.*, CONCAT(e.nom,' ',e.prenom) AS employe_nom,
                   tc.libelle AS type_nom,
                   DATEDIFF(c.date_fin,c.date_debut)+1 AS duree
            FROM conges c
            JOIN employes e ON e.id=c.employe_id
            JOIN types_conge tc ON tc.id=c.type_conge_id
            WHERE c.statut='Pending'
            ORDER BY c.created_at DESC LIMIT 5
        ")->fetchAll() : [];

        View::render('dashboard/index', compact('stats', 'pendingLeaves'));
    }
}
