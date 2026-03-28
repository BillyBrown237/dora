<?php

namespace App\Controllers;

use App\Core\{Database, View};
use App\Models\{Employee, Department};

class EmployeeController extends BaseController
{
    public function index(): void
    {
        $employees   = Employee::all();
        $departments = Department::all();
        $postes      = Database::get()->query("SELECT * FROM postes ORDER BY libelle")->fetchAll();
        View::render('employees/index', compact('employees', 'departments', 'postes'));
    }

    public function store(): void
    {
        try {
            $id  = Employee::create($this->body());
            $this->json(['success' => true, 'employee' => Employee::find($id)]);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'error' => $e->getMessage()], 422);
        }
    }

    public function update(string $id): void
    {
        try {
            Employee::update((int) $id, $this->body());
            $this->json(['success' => true, 'employee' => Employee::find((int) $id)]);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'error' => $e->getMessage()], 422);
        }
    }

    public function destroy(string $id): void
    {
        Employee::delete((int) $id);
        $this->json(['success' => true]);
    }

    public function setPin(string $id): void
    {
        $pin = trim($this->body()['pin'] ?? '');
        if (strlen($pin) < 4) {
            $this->json(['success' => false, 'error' => 'PIN minimum 4 caractères.'], 422);
        }
        Employee::setPin((int) $id, $pin);
        $this->json(['success' => true]);
    }

    public function setAccess(string $id): void
    {
        $d    = $this->body();
        $role = $d['role'] ?? null;
        $pass = !empty($d['password']) ? $d['password'] : null;
        Employee::setAccess((int) $id, $role ?: null, $pass);
        $this->json(['success' => true, 'role' => $role ?: null]);
    }
}
