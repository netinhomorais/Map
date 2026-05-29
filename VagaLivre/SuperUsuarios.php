<?php


class SuperUsuarios {
    private static ?SuperUsuarios $instancia = null;
    private int $id;

    private function __construct() {
        $this->id = isset($_SESSION['id']) ? intval($_SESSION['id']) : 0;
    }

    public static function getInstance(): SuperUsuarios {
        if (self::$instancia === null) {
            self::$instancia = new SuperUsuarios();
        }
        return self::$instancia;
    }

    public function protegerPagina(): void {
        if ($this->id !== 1) {
            header("Location: perfil.php");
            exit();
        }
    }

    private function __clone() {}
}