<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>

<?php
// Función para obtener la clase de color basada en el estado
function get_status_class($status) {
    switch ($status) {
        case 'pendiente':
            return 'badge-danger';
        case 'en progreso':
            return 'badge-warning';
        case 'completada':
            return 'badge-success';
        default:
            return 'badge-secondary';
    }
}
?>

<div class="mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><?= esc($title) ?></h2>
        <?php if ($role === 'teacher'): ?>
            <a href="<?= base_url('tasks/new') ?>" class="btn btn-warning">Crear Nueva Tarea</a>
        <?php endif; ?>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <?php if (empty($tasks)): ?>
        <div class="alert alert-warning">No hay tareas asignadas para mostrar.</div>
    <?php else: ?>
        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-striped table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>Título</th>
                            <?php if ($role === 'teacher'): ?>
                                <th>Alumno Asignado</th>
                            <?php endif; ?>
                            <th>Descripción</th>
                            <th>Estado</th>
                            <th>Fecha de Asignación</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tasks as $task): ?>
                        <tr>
                            <td><?= esc($task['title']) ?></td>
                            <?php if ($role === 'teacher'): ?>
                                <td><?= esc($task['user_name'] ?? 'N/A') ?></td>
                            <?php endif; ?>
                            <td><?= esc(substr($task['description'], 0, 50)) ?><?= strlen($task['description']) > 50 ? '...' : '' ?></td>
                            <td>
                                <span class="badge <?= get_status_class($task['status']) ?>"><?= esc(ucfirst($task['status'])) ?></span>
                            </td>
                            <td><?= esc(date('d/m/Y', strtotime($task['created_at']))) ?></td>
                            <td>
                                <?php if ($role === 'student'): ?>
                                    <form action="<?= base_url('tasks/updateStatus/' . $task['id']) ?>" method="post" class="form-inline">
                                        <?= csrf_field() ?>
                                        <select name="status" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
                                            <option value="pendiente" <?= $task['status'] == 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                                            <option value="en progreso" <?= $task['status'] == 'en progreso' ? 'selected' : '' ?>>En Progreso</option>
                                            <option value="completada" <?= $task['status'] == 'completada' ? 'selected' : '' ?>>Completada</option>
                                        </select>
                                    </form>
                                <?php else: ?>
                                    <button class="btn btn-sm btn-outline-secondary disabled"><?= esc(ucfirst($task['status'])) ?></button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
    
    <a href="<?= base_url('dashboard') ?>" class="btn btn-secondary mt-4">← Volver al Dashboard</a>
</div>

<?= $this->endSection() ?>
