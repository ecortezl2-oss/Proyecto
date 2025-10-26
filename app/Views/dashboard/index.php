<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card p-4 shadow-lg mt-5">
            <h2 class="card-title text-primary mb-4">Panel de Control Principal</h2>
            
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>
            
            <div class="alert alert-info">
                Bienvenido(a) <strong><?= esc(session()->get('name')) ?></strong>. Has iniciado sesión con el rol de: <strong><?= esc(session()->get('role')) ?></strong>.
            </div>
            
            <hr>
            
            <h4 class="mb-4">Acciones Disponibles</h4>
            
            <div class="row">
                <?php $role = session()->get('role'); ?>

        <?php if ($role === 'teacher'): ?>
            <p>El Profesor/Administrador puede gestionar alumnos y tareas:</p>
            <a href="<?= base_url('users') ?>" class="btn btn-primary mr-2">Gestión de Alumnos</a>
            <a href="<?= base_url('tasks') ?>" class="btn btn-secondary">Asignar y Ver Tareas</a>
        <?php elseif ($role === 'student'): ?>
            <p>El alumno puede ver y actualizar sus tareas:</p>
            <a href="<?= base_url('tasks') ?>" class="btn btn-secondary">Mis Tareas</a>
        <?php endif; ?>

                <div class="col-md-6 mb-4">
                    <div class="card border-primary h-100">
                        <div class="card-header bg-primary text-white">
                            Gestión de Alumnos (Users)
                        </div>
                        <div class="card-body">
                            <p class="card-text">Administra las cuentas de los estudiantes.</p>
                            <a href="<?= base_url('users') ?>" class="btn btn-primary btn-block">Ir a Users</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="card border-success h-100">
                        <div class="card-header bg-success text-white">
                            Gestión de Tareas (Tasks)
                        </div>
                        <div class="card-body">
                            <p class="card-text">Asigna nuevas tareas y revisa el progreso.</p>
                            <a href="<?= base_url('tasks') ?>" class="btn btn-success btn-block">Ir a Tasks</a>
                        </div>
                    </div>
                </div>

                <?php elseif ($role === 'student'): ?>
                
                <div class="col-md-12 mb-4">
                    <div class="card border-warning h-100">
                        <div class="card-header bg-warning text-dark">
                            Mis Tareas (Tasks)
                        </div>
                        <div class="card-body">
                            <p class="card-text">Consulta y actualiza el estado de tus tareas asignadas.</p>
                            <a href="<?= base_url('tasks') ?>" class="btn btn-warning btn-block">Ver Mis Tasks</a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

            </div> </div> </div> </div> <?= $this->endSection() ?>
