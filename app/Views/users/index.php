<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>

<div class="mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><?= esc($title) ?></h2>
        <a href="<?= base_url('users/new') ?>" class="btn btn-success">Añadir Nuevo Alumno</a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <?php if (empty($users)): ?>
        <div class="alert alert-warning">No hay alumnos registrados aún.</div>
    <?php else: ?>
        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-striped table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Rol</th>
                            <th>Fecha de Creación</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= esc($user['id']) ?></td>
                            <td><?= esc($user['name']) ?></td>
                            <td><?= esc($user['email']) ?></td>
                            <td><span class="badge badge-primary"><?= esc(ucfirst($user['role'])) ?></span></td>
                            <td><?= esc(date('d/m/Y', strtotime($user['created_at']))) ?></td>
                            <td>
                                <button class="btn btn-sm btn-info disabled">Editar</button>
                                <button class="btn btn-sm btn-danger disabled">Eliminar</button>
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