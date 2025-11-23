<div id="pie" class="container-fluid mt-4 py-3">
    <div class="row">
        <div class="col-md-6 text-start">
            &copy; <?php echo date('Y'); ?> Artesanías Adelita | Versión 2.0
        </div>
        <div class="col-md-6 text-end">
            Usuario: <strong><?php echo $_SESSION["user"]; ?></strong> |
            Rol:
            <?php if ($_SESSION["user_tipo"] === 'Administrador'): ?>
                <span class="badge bg-danger"><i class="bi bi-shield-lock-fill"></i> Administrador</span>
            <?php else: ?>
                <span class="badge bg-primary"><i class="bi bi-person-fill"></i> <?php echo $_SESSION["user_tipo"]; ?></span>
            <?php endif; ?>
        </div>
    </div>
</div>
