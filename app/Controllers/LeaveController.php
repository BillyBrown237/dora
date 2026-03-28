<?php

namespace App\Controllers;

use App\Models\{Leave, Employee};
use App\Middleware\Auth;

class LeaveController extends BaseController
{
    public function index(): void
    {
        \App\Core\View::render('leaves/index', [
            'leaves'    => Auth::isHR() ? Leave::all() : Leave::forEmployee(Auth::id()),
            'types'     => Leave::types(),
            'employees' => Auth::isHR() ? Employee::active() : [],
            'isHR'      => Auth::isHR(),
        ]);
    }

    public function store(): void
    {
        $d = $this->body();
        if (!Auth::isHR()) {
            $d['employe_id'] = Auth::id();
        }
        $id = Leave::create($d);
        $this->json(['success' => true, 'id' => $id]);
    }

    public function approve(string $id): void
    {
        Leave::approve((int) $id, Auth::id());
        $this->json(['success' => true]);
    }

    public function deny(string $id): void
    {
        Leave::deny((int) $id, Auth::id());
        $this->json(['success' => true]);
    }

    public function destroy(string $id): void
    {
        Leave::delete((int) $id);
        $this->json(['success' => true]);
    }
}
