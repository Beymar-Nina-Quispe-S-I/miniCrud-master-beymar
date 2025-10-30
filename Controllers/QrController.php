<?php
namespace Controllers;

use Models\Usuario;

class QrController
{
    private $usuario;

    public function __construct()
    {
        $this->usuario = new Usuario();
    }

    public function generarQR()
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: index.php');
            exit;
        }

        $usuario = $this->usuario->getById($id);

        if ($usuario) {
            $datosQR = "SISTEMA: MiniCUD\n" .
                "USUARIO\n" .
                "  ID: {$usuario['idUsuario']}\n" .
                "  Nombre: {$usuario['nombre']}\n" .
                "  Paterno: {$usuario['a_paterno']}\n" .
                "  Materno: {$usuario['a_materno']}\n" .
                "  CI: {$usuario['ci']}\n" .
                "Sitema de Gestión";

            $this->mostrarQR($datosQR);
        } else {
            header('Location: index.php');
            exit;
        }
    }

    private function mostrarQR($datos)
    {
        $qrPath = __DIR__ . '/../phpqrcode/qrlib.php';
        if (!file_exists($qrPath)) {
            die("Error: No se encuentra la librería QR");
        }

        require_once $qrPath;
        header('Content-Type: image/png');
        \QRcode::png($datos, false, QR_ECLEVEL_L, 10, 2);
        exit;
    }

    public function descargarQR()
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: index.php');
            exit;
        }

        $usuario = $this->usuario->getById($id);

        if ($usuario) {
            $datosQR = "SISTEMA: MiniCUD\n" .
                "USUARIO\n" .
                "  ID: {$usuario['idUsuario']}\n" .
                "  Nombre: {$usuario['nombre']}\n" .
                "  Paterno: {$usuario['a_paterno']}\n" .
                "  Materno: {$usuario['a_materno']}\n" .
                "  CI: {$usuario['ci']}\n" .
                "Sitema de Gestión";

            $qrPath = __DIR__ . '/../phpqrcode/qrlib.php';
            if (!file_exists($qrPath)) {
                die("Error: No se encuentra la librería QR");
            }

            require_once $qrPath;

            $qrDir = __DIR__ . '/../qr_codes/';
            if (!is_dir($qrDir)) {
                mkdir($qrDir, 0755, true);
            }

            $filename = $qrDir . 'usuario_' . $id . '.png';
            \QRcode::png($datosQR, $filename, QR_ECLEVEL_L, 10, 2);

            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="usuario_' . $id . '_qr.png"');
            readfile($filename);
            unlink($filename);
            exit;
        }
    }
}