<?php namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TaskModel;
use App\Models\UserModel;

class TaskController extends BaseController
{
    // Muestra todas las tareas si es profesor, o solo las del alumno
    public function index()
    {
        $session = session();
        $role = $session->get('role');
        $model = new TaskModel();

        if ($role === 'teacher') {
            // Unir tareas con nombres de usuario
            $tasks = $model->select('tasks.*, users.name as user_name')
                           ->join('users', 'users.id = tasks.user_id')
                           ->findAll();
        } else {
            // Solo mostrar tareas asignadas al alumno logueado
            $tasks = $model->where('user_id', $session->get('id'))->findAll();
        }

        return view('tasks/index', [
            'tasks' => $tasks,
            'role' => $role,
            'title' => 'Gestión de Tareas'
        ]);
    }

    // Muestra el formulario para crear/editar una tarea
    public function create()
    {
        // Solo el profesor puede crear tareas y asignar a alumnos
        if (session()->get('role') !== 'teacher') {
            return redirect()->to(base_url('dashboard'))->with('error', 'Acceso denegado.');
        }

        $userModel = new UserModel();
        $students = $userModel->where('role', 'student')->findAll();

        return view('tasks/create', [
            'students' => $students,
            'title' => 'Crear Nueva Tarea'
        ]);
    }

    // Guarda una nueva tarea (solo profesor)
    public function save()
    {
        if (session()->get('role') !== 'teacher') {
            return redirect()->to(base_url('dashboard'));
        }

        $rules = [
            'title'   => 'required|min_length[5]',
            'user_id' => 'required|is_natural_no_zero',
        ];

        if (!$this->validate($rules)) {
            $userModel = new UserModel();
            return view('tasks/create', [
                'validation' => $this->validator,
                'students' => $userModel->where('role', 'student')->findAll(),
                'title' => 'Crear Nueva Tarea'
            ]);
        }

        $model = new TaskModel();
        $model->save([
            'title'       => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'user_id'     => $this->request->getPost('user_id'),
            'status'      => 'pendiente'
        ]);

        return redirect()->to(base_url('tasks'))->with('success', 'Tarea creada y asignada exitosamente.');
    }

    // Permite al alumno cambiar el estado de su tarea
    public function updateStatus($id)
    {
        $taskModel = new TaskModel();
        $task = $taskModel->find($id);

        if (!$task || ($task['user_id'] !== session()->get('id') && session()->get('role') !== 'teacher')) {
            return redirect()->to(base_url('tasks'))->with('error', 'Tarea no encontrada o acceso denegado.');
        }

        $model = new TaskModel();
        $model->update($id, [
            'status' => $this->request->getPost('status')
        ]);

        return redirect()->to(base_url('tasks'))->with('success', 'Estado de la tarea actualizado.');
    }
}
