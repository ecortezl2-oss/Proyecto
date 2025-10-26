<?php namespace App\Controllers;

use CodeIgniter\Controller;

class DashboardController extends BaseController
{
    // Método principal llamado por la ruta /dashboard
    public function index()
    {
        // La información del usuario (nombre, rol) está en la sesión
        $data = [
            'session' => session(),
            'name'    => session()->get('name'),
            'role'    => session()->get('role'),
        ];

        // Carga la vista del dashboard y le pasa los datos de la sesión
        return view('dashboard', $data);
    }
}
