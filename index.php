<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Marca que o usuário passou pela página principal
$_SESSION['liberado'] = true;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>?.lCs</title>
</head>
<body>

<main class="pagina">

    <!-- NAVEGAÇÃO -->
    <header class="topo">
        <nav class="menu">
            <a href="#" class="myGaleria">Minha Galeria</a>
            <a href="#" class="myGlog">Blog</a>
        </nav>
    </header>

    <!-- CAIXA PRINCIPAL -->
    <section class="caixa">
        <div class="conteudo">
            <div class="texto">
                <h1>?.lCs</h1>
                <p>Você não está perdido — está<br>exatamente onde deveria.</p>
            </div>

            <!-- ÍCONES SOCIAIS -->
            <div class="redes">
                <a href="https://www.instagram.com/fhr_lucas?hvrq=MXEweGxnMzRndHE5NQ==" aria-label="Instagram">
                    <i class="fa-brands fa-instagram"></i>
                </a>
                <a href="https://www.threads.com/@fhr_lucas" aria-label="Threads">
                    <i class="fa-brands fa-threads"></i>
                </a>
                <a href="https://t.me/LUccas232" aria-label="Telegram">
                    <i class="fa-brands fa-telegram"></i>
                </a>
            </div>
        </div>

        <!-- SUA IMAGEM AQUI -->
        <div class="imagem">
            <img src="futuro_bloog.png" alt="Ilustração">
        </div>
    </section>

</main>

<script src="https://kit.fontawesome.com/e95faa2737.js" crossorigin="anonymous"></script>
<script>
    document.querySelector(".myGlog").addEventListener("click",()=>{
        window.location.href = "blog/app.php";
    });
    document.querySelector(".myGaleria").addEventListener("click",()=>{
        window.location.href = "galeria/imgIndex.php";
    });
</script>
</body>
</html>
