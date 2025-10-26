<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario | Organizador de Tareas</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-5">
            <div class="card shadow-lg">
                <div class="card-header bg-secondary text-white text-center">
                    <h4 class="mb-0">Registro de Alumno</h4>
                </div>
                <div class="card-body">
                    
                    <?php if (isset($validation)): ?>
                        <div class="alert alert-danger">
                            <?= $validation->listErrors() ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('register') ?>" method="post">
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
                        
                        <button type="submit" class="btn btn-secondary btn-block mt-4">Registrarse</button>
                    </form>
                </div>
                <div class="card-footer text-center">
                    ¿Ya tienes cuenta? <a href="<?= base_url('login') ?>">Inicia Sesión aquí</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
