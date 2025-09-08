<?php
class Noticia {
    private $titulo;
    private $conteudo;

    public function __construct($titulo = "", $conteudo = "") {
        $this->titulo = $titulo;
        $this->conteudo = $conteudo;
    }

    public function getTitulo() {
        return $this->titulo;
    }

    public function setTitulo($titulo) {
        $this->titulo = $titulo;
    }

    public function getConteudo() {
        return $this->conteudo;
    }

    public function setConteudo($conteudo) {
        $this->conteudo = $conteudo;
    }
}
?>