<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center mt-5">
    <div class="col-md-7">
        <div class="card shadow-lg">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><?= esc($title) ?></h4>
            </div>
            <div class="card-body">
                
                <?php if (isset($validation)): ?>
                    <div class="alert alert-danger">
                        <?= $validation->listErrors() ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('users/save') ?>" method="post">
                    <?= csrf_field() ?>
                    
                    <div class="form-group">
                        <label for="name">Nombre Completo</label>
                        <input type="text" name="name" class="form-control" value="<?= old('name') ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Correo Electrónico</label>
                        <input type="email" name="email" class="form-control" value="<?= old('email') ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Contraseña (Mínimo 6 caracteres)</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="pass_confirm">Confirmar Contraseña</label>
                        <input type="password" name="pass_confirm" class="form-control" required>
                    </div>
                    
                    <button type="submit" class="btn btn-success btn-block mt-4">Guardar Alumno</button>
                </form>
            </div>
            <div class="card-footer">
                <a href="<?= base_url('users') ?>" class="btn btn-outline-secondary">Volver a la lista de Alumnos</a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>