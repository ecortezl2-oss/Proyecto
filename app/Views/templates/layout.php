<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Organizador de Tareas') ?></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            height: 60px;
            line-height: 60px;
            background-color: #f5f5f5;
            text-align: center;
        }
        main {
            padding-bottom: 80px;
        }
.welcome-message {
        position: fixed;
        bottom: 75px; /* Encima del footer */
        right: 20px;
        padding: 10px 15px;
        background-color: #007bff; /* Azul */
        color: white;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        z-index: 1000;
        font-weight: bold;
    }

    </style>
</head>

<?php if (session()->get('isLoggedIn')): 
    $role = session()->get('role');
    $name = esc(session()->get('name'));
    $emoji = ($role === 'teacher') ? '👩‍🏫' : '👨‍🎓';
    $role_text = ($role === 'teacher') ? 'Profesor' : 'Alumno';
?>
<div class="welcome-message">
    <?= $emoji ?> ¡Bienvenido(a), <?= $name ?>! (<?= $role_text ?>)
</div>
<?php endif; ?>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>

<body>
<nav class="navbar navbar-expand-lg navbar-light" style="background-color: #e3f2fd;"> ``
    <span class="navbar-text ml-2 text-primary">
    Hola, **<?= esc(session()->get('name')) ?>**
</span>
    <a class="navbar-brand" href="<?= base_url('dashboard') ?>">Organizador de Tareas</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mr-auto">
            <?php if (session()->get('isLoggedIn')): ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('dashboard') ?>">Dashboard</a>
                </li>
                <li class="nav-item">
                    <span class="navbar-text ml-2">
                        Hola, **<?= esc(session()->get('name')) ?>**
                    </span>
                </li>
            <?php endif; ?>
        </ul>

        <ul class="navbar-nav ml-auto">
            <?php if (session()->get('isLoggedIn')): ?>
                <?php if (session()->get('role') === 'teacher'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('users') ?>">Users</a>
                    </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('tasks') ?>">Tasks</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-outline-light btn-sm ml-3" href="<?= base_url('logout') ?>">Log out</a>
                </li>
            <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('login') ?>">Iniciar Sesión</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('register') ?>">Registrarse</a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<main role="main" class="container">
    <?= $this->renderSection('content') ?>
</main>

<footer class="footer">
    <div class="container">
        <span class="text-muted">Desarrollado con CodeIgniter 4 y Bootstrap 4 | Edwin &copy; <?= date('Y') ?></span>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
