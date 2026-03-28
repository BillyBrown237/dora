<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\{Employee, Attendance};

class KioskController extends BaseController
{
    public function index(): void
    {
        View::render('kiosk/index', [
            'employees' => Employee::active(),
            'result'    => null,
        ], 'auth');
    }

    public function checkin(): void
    {
        $employeeId = (int) ($_POST['employe_id'] ?? 0);
        $pin        = $_POST['pin'] ?? '';
        $employees  = Employee::active();

        $fail = fn(string $msg) => View::render('kiosk/index', [
            'employees' => $employees,
            'result'    => ['type' => 'error', 'message' => $msg],
        ], 'auth');

        if ($employeeId <= 0 || $pin === '') {
            $fail('Veuillez sélectionner un employé et saisir votre PIN.');
        }

        $employee = Employee::verifyPin($employeeId, $pin);
        if (!$employee) {
            $fail('PIN incorrect.');
        }

        $clock = Attendance::clockIn($employeeId);
        $nom   = htmlspecialchars($employee['nom'] . ' ' . $employee['prenom']);

        [$type, $message] = match ($clock['action']) {
            'entree'           => ['success', "Bonjour {$nom} ! Entrée enregistrée à {$clock['heure']}."],
            'sortie'           => ['success', "Au revoir {$nom} ! Sortie enregistrée à {$clock['heure']}."],
            'already_complete' => ['info',    "{$nom}, votre présence du jour est déjà complète."],
            default            => ['error',   'Erreur inconnue.'],
        };

        View::render('kiosk/index', [
            'employees' => $employees,
            'result'    => ['type' => $type, 'message' => $message],
        ], 'auth');
    }
}
