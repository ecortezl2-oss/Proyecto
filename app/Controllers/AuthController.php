<?php namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UserModel;

class AuthController extends BaseController
{
    // Muestra el formulario de login (Ruta: /login o /)
    public function index()
    {
        // Si el usuario ya está logueado, lo redirige al dashboard
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        // Carga la vista de login
        return view('auth/login');
    }

    // Procesa el intento de login
    public function attemptLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required'
        ];

        // 1. Validar los datos del formulario
        if (!$this->validate($rules)) {
            return view('auth/login', ['validation' => $this->validator]);
        }

        $model = new UserModel();
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // 2. Buscar el usuario por email
        $user = $model->where('email', $email)->first();

        // 3. Verificar si el usuario existe y si la contraseña es correcta
        if (!$user || !password_verify($password, $user['password'])) {
            session()->setFlashdata('error', 'Credenciales incorrectas.');
            return redirect()->back()->withInput();
        }

        // 4. Si es correcto, establecer la sesión
        $userData = [
            'id'         => $user['id'],
            'name'       => $user['name'],
            'email'      => $user['email'],
            'role'       => $user['role'],
            'isLoggedIn' => true,
        ];
        session()->set($userData);

        // 5. Redirigir al dashboard
        session()->setFlashdata('success', '¡Bienvenido(a)!');
        return redirect()->to('/dashboard');
    }

    // Cierra la sesión
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    // Muestra el formulario de registro (De momento solo para la profesora Margarita)
    public function register()
    {
        return view('auth/register');
    }

    // Procesa el intento de registro
    public function attemptRegister()
    {
        $rules = [
            'name'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]'
        ];

        if (!$this->validate($rules)) {
            return view('auth/register', ['validation' => $this->validator]);
        }

        $model = new UserModel();
        $data = [
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'), // El Modelo se encarga de hashear
            'role'     => 'teacher', // Se asume que el primer registro es el de la Profesora Margarita
        ];

        $model->save($data);

        session()->setFlashdata('success', 'Registro exitoso. ¡Inicia sesión!');
        return redirect()->to('/login');
    }
}
