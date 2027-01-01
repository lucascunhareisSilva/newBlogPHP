<?php require dirname(__DIR__) . '/auth.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Galeria</title>
    <link rel="stylesheet" href="style.css">
    <link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css"
>
</head>
<body>

<main class="pagina">
    <header class="topo">
        <h1>Minha Galeria</h1>
    </header>

    <section class="grade-imagens">
        <!-- COLUNA ESQUERDA -->
        <div class="coluna-esq">
            <div class="quadro">
                <img src="imagens/foto-1.jpg" alt="imagem não carregada">
            </div>
            <div class="quadro">
                <img src="imagens/foto-2.jpg" alt="imagem não carregada">
            </div>
            <div class="quadro">
                <img src="imagens/foto-4.png" alt="imagem não carregada">
            </div>
        </div>

        <!-- COLUNA DIREITA -->
        <div class="coluna-dir">
            <div class="quadro">
                <img src="imagens/foto-5.png" alt="Imagem 4">
            </div>
            <div class="quadro">
                <img src="imagens/foto-6.jpg" alt="Imagem 5">
            </div>
            <div class="quadro">
                <img src="imagens/foto-3.jpg" alt="Imagem 6">
            </div>
        </div>
    </section>

    <div class="lightbox" id="lightbox" aria-hidden="true">
    <button class="close-btn" id="close-btn" aria-label="Fechar">×</button>
    <img id="lightbox-image" src="" alt="">
</div>
</main>
<script>
    (function () {
    const miniaturas = document.querySelectorAll('.quadro img');
    const lightbox    = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-image');
    const closeBtn    = document.getElementById('close-btn');

    // Abre o lightbox com a imagem clicada
    function abrir(img) {
        lightboxImg.src = img.dataset.full || img.src;
        lightboxImg.alt = img.alt || '';
        lightboxImg.dataset.url = img.dataset.url || '';
        lightbox.classList.add('ativo');
        lightbox.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden'; // trava o scroll do fundo
    }

    // Fecha o lightbox
    function fechar() {
        lightbox.classList.remove('ativo');
        lightbox.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    // Clique em qualquer miniatura → abre
    miniaturas.forEach((img) => {
        img.style.cursor = 'pointer';
        img.addEventListener('click', () => abrir(img));
    });

    // Clique no X → fecha
    closeBtn.addEventListener('click', fechar);

    // Clique no fundo escuro (fora da imagem) → fecha
    lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox) fechar();
    });

    // Clique na imagem expandida:
    //   se tiver data-url → vai pra página; se não → fecha
    lightboxImg.addEventListener('click', (e) => {
        e.stopPropagation();
        const url = lightboxImg.dataset.url;
        if (url) {
            window.location.href = url;
        } else {
            fechar();
        }
    });

    // Esc fecha
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && lightbox.classList.contains('ativo')) {
            fechar();
        }
    });
})();
</script>
</body>
</html>