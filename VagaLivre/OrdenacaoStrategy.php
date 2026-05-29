<?php



interface OrdenacaoStrategy {
    public function ordenar(array $dados): array;
}


class OrdenarPorIdRecente implements OrdenacaoStrategy {
    public function ordenar(array $dados): array {
        usort($dados, function($a, $b) {
            return $b['id_area'] <=> $a['id_area'];
        });
        return $dados;
    }
}


class OrdenarPorNomeRua implements OrdenacaoStrategy {
    public function ordenar(array $dados): array {
        usort($dados, function($a, $b) {
            return strcmp($a['nome_area'], $b['nome_area']);
        });
        return $dados;
    }
}