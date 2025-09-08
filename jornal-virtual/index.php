<?php
require_once "classes/NoticiaArquivo.php";

$noticias = [];
$arquivos = glob("noticias/*.txt");

foreach ($arquivos as $arq) {
    $noticia = new NoticiaArquivo();
    $noticia->carregarDeArquivo($arq);
    $noticias[] = $noticia;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Jornal Virtual Grêmista Fanático</title>
    <link rel="stylesheet" href="estilo.css">
    <script src="script.js" defer></script>
</head>
<body>
    <header>
        <h1> Jornal Virtual Grêmista Fanático</h1>
    </header>

    <main>
        <?php foreach ($noticias as $n): ?>
            <article class="noticia">
                <h2><?= $n->getTitulo(); ?></h2>
                <p><?= nl2br($n->getConteudo()); ?></p>
            </article>
        <?php endforeach; ?>
    </main>

    <footer>
        <p> Jornal Virtual Grêmista Fanático - Ygor & Nicolas</p>
    </footer>
</body>
</html>