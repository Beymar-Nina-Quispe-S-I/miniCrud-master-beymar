<?php foreach ($usuarios as $u): ?>
<div class="modal fade" id="qrModal<?= $u['idUsuario'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">QR - <?= $u['nombre'] ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img src="index.php?controller=qr&action=generarQR&id=<?= $u['idUsuario'] ?>" alt="QR Code"
                    class="img-fluid">
                <p class="mt-2"><strong>ID:</strong> <?= $u['idUsuario'] ?></p>
                <p><strong>Nombre:</strong> <?= $u['nombre'] ?></p>
            </div>
            <div class="modal-footer">
                <a href="index.php?controller=qr&action=descargarQR&id=<?= $u['idUsuario'] ?>"
                    class="btn btn-success btn-sm">Descargar</a>
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>