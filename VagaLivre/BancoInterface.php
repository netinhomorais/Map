<?php

interface BancoInterface {
    public function executar(string $sql);
    public function escaparString(string $texto): string;
}