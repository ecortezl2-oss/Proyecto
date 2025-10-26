<?= view('templates/header') ?>

<div class="content">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="message success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <h1>Bienvenido(a) a la Plataforma</h1>
    <p>Has iniciado sesión como **<?= esc($role) ?>**.</p>
    <p>Esta es la interfaz principal donde comenzarás a gestionar las tareas. Ahora puedes acceder a la sección "Users" para agregar alumnos.</p>
</div>

<?= view('templates/footer') ?>
