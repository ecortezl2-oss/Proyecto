<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Organizador de Tareas</title>
    <style>
        body { font-family: sans-serif; margin: 0; background-color: #f4f4f4; }
        .navbar { background-color: #333; padding: 15px 30px; color: white; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: white; text-decoration: none; margin-left: 20px; transition: color 0.3s; }
        .navbar a:hover { color: #007bff; }
        .greeting { font-weight: bold; margin-right: 20px; }
        .content { padding: 30px; }
        .message { padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error-list { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .btn-primary { background-color: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 4px; text-decoration: none; cursor: pointer; display: inline-block; margin-bottom: 20px; }
        /* Estilos de Formulario y Tabla */
        input[type="text"], input[type="email"], input[type="password"] { width: 100%; padding: 10px; margin: 8px 0 15px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background-color: white; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #e2e6ea; }
    </style>
</head>
<body>

    <div class="navbar">
        <div class="left-links">
            <a href="<?= base_url('dashboard') ?>">Home</a>
        </div>
        <div class="right-links">
            <span class="greeting">Hello, <?= esc(session()->get('name')) ?></span>

            <?php 
            if (session()->get('role') === 'teacher'): ?>
                <a href="<?= base_url('users') ?>">Users</a>
            <?php endif; ?>

            <a href="<?= base_url('tasks') ?>">Tasks</a>
            <a href="<?= base_url('logout') ?>">Log out</a>
        </div>
    </div>

    ```
