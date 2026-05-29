<?php

include_once("BancoInterface.php");


class MySQLiAdapter implements BancoInterface {
    private $mysqli;

    public function __construct($mysqli) {
        $this->mysqli = $mysqli;
    }

    public function executar(string $sql) {
        return $this->mysqli->query($sql);
    }

    public function escaparString(string $texto): string {
        return $this->mysqli->real_escape_string($texto);
    }
}