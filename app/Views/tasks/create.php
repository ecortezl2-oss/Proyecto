<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center mt-5">
    <div class="col-md-8">
        <div class="card shadow-lg">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0"><?= esc($title) ?></h4>
            </div>
            <div class="card-body">
                
                <?php if (isset($validation)): ?>
                    <div class="alert alert-danger">
                        <?= $validation->listErrors() ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('tasks/save') ?>" method="post">
                    <?= csrf_field() ?>
                    
                    <div class="form-group">
                        <label for="title">Título de la Tarea</label>
                        <input type="text" name="title" class="form-control" value="<?= old('title') ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Descripción (Opcional)</label>
                        <textarea name="description" class="form-control" rows="3"><?= old('description') ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="user_id">Asignar a Alumno</label>
                        <select name="user_id" class="form-control" required>
                            <option value="">-- Seleccione un Alumno --</option>
                            <?php foreach ($students as $student): ?>
                                <option value="<?= esc($student['id']) ?>" <?= old('user_id') == $student['id'] ? 'selected' : '' ?>>
                                    <?= esc($student['name']) ?> (<?= esc($student['email']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-warning btn-block mt-4">Asignar Tarea</button>
                </form>
            </div>
            <div class="card-footer">
                <a href="<?= base_url('tasks') ?>" class="btn btn-outline-secondary">Volver a la Lista de Tareas</a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
