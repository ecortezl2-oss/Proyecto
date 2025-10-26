<?php namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserController extends BaseController
{
    public function index()
    {
        $model = new UserModel();
        // Solo mostrar usuarios con el rol 'student'
        $data = [
            'users' => $model->where('role', 'student')->findAll(), 
            'title' => 'Gestión de Alumnos',
        ];

        return view('users/index', $data);
    }

    public function create()
    {
        $data = ['title' => 'Crear Nuevo Alumno'];
        return view('users/create', $data);
    }

    public function save()
    {
        $rules = [
            'name'     => 'required|min_length[3]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'pass_confirm' => 'required_with[password]|matches[password]',
        ];

        if (!$this->validate($rules)) {
            return view('users/create', [
                'validation' => $this->validator,
                'title' => 'Crear Nuevo Alumno'
            ]);
        }

        $model = new UserModel();
        $model->save([
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'student', 
        ]);

        return redirect()->to(base_url('users'))->with('success', 'Alumno creado exitosamente.');
    }
}
