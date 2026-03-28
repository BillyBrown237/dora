<?php

namespace App\Controllers;

use App\Models\{Department, Employee};

class DepartmentController extends BaseController
{
    public function index(): void
    {
        \App\Core\View::render('departments/index', [
            'departments' => Department::all(),
            'employees'   => Employee::active(),
            'counts'      => Department::headCounts(),
        ]);
    }

    public function store(): void
    {
        $id = Department::create($this->body());
        $this->json(['success' => true, 'department' => Department::find($id)]);
    }

    public function update(string $id): void
    {
        Department::update((int) $id, $this->body());
        $this->json(['success' => true, 'department' => Department::find((int) $id)]);
    }

    public function destroy(string $id): void
    {
        Department::delete((int) $id);
        $this->json(['success' => true]);
    }
}
