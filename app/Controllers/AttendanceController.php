<?php

namespace App\Controllers;

use App\Models\{Attendance, Employee};

class AttendanceController extends BaseController
{
    public function index(): void
    {
        \App\Core\View::render('attendance/index', [
            'attendances' => Attendance::all(),
            'employees'   => Employee::active(),
        ]);
    }

    public function store(): void
    {
        $id = Attendance::create($this->body());
        $this->json(['success' => true, 'id' => $id]);
    }

    public function update(string $id): void
    {
        Attendance::update((int) $id, $this->body());
        $this->json(['success' => true]);
    }

    public function destroy(string $id): void
    {
        Attendance::delete((int) $id);
        $this->json(['success' => true]);
    }
}
