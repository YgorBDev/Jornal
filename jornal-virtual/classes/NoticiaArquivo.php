<?php
require_once "Noticia.php";

class NoticiaArquivo extends Noticia {

    public function carregarDeArquivo($arquivo) {
        if (file_exists($arquivo)) {
            $conteudo = file_get_contents($arquivo);
            $partes = explode("\n", $conteudo, 2);

            $titulo = trim($partes[0]);
            $texto = isset($partes[1]) ? trim($partes[1]) : "";

            $this->setTitulo($titulo);
            $this->setConteudo($texto);
        }
    }
}
?>