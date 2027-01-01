<?php require dirname(__DIR__) . '/auth.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="style.css">
    <link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css"
>
    <title>Futuro sem rumo</title>
</head>
<body>

<main class="pagina">

    <!-- TÍTULO CENTRALIZADO -->
    <header class="topo">
        <h1 class="hoje"></h1>
    </header>

    <!-- ÁREA PRINCIPAL: IMAGEM NA ESQUERDA + CAIXA NA DIREITA -->
    <section class="area-principal">
        <div class="imagem">
            <img src="futuro_bloog.png" alt="Ilustração">
        </div>

        <div class="caixa-borda">
            <!-- Seu conteúdo dentro da caixa vai aqui -->
            <p class="conteudo px-1 has-text-grey-lighter">
                Como vocês estão ? <br>
                Hoje na data <strong class="dataAtual has-text-link-light"></strong>.<br>
                Boa noite, pessoal — ou bom dia, ou boa tarde, dependendo do horário em que vocês estiverem lendo o meu blog.<br>
                Eu queria desejar um feliz Ano Novo! Que 2027 seja um ano maravilhoso, fantástico e incrível para todos vocês. Que esse ano que está chegando seja de muita prosperidade, felicidade e sucesso, porque a vida não é fácil: ela é cheia de obstáculos.<br>
                E eu quero que cada um de vocês supere as dificuldades que a vida coloca no caminho, porque isso faz parte da nossa jornada. Os seres humanos são feitos para quebrar barreiras e regras para poder chegar ao seu objetivo.<br>
                Eu desejo que 2027 seja um ano de grande sucesso, apesar de todas as dificuldades. É isso que eu quero para vocês: muita felicidade, sucesso, prosperidade e coisas maravilhosas.
            </p>
        </div>
    </section>

</main>
    <script>
        const dataAtual = document.querySelector(".dataAtual");
        const hoje = document.querySelector(".hoje");
        const formatador = new Intl.DateTimeFormat("pt-br",{
            dateStyle:"full",
            timeStyle:"medium",
            timeZone:"America/Fortaleza",
        });
        async function updateRelogio(){
            const agora = new Date();
            dataAtual.textContent = formatador.format(agora);
            const partes = formatador.formatToParts(agora);
            const diaHoje = partes.find(parte => parte.type === "weekday").value;
            hoje.textContent = `${diaHoje} sem futuro`;
        }
        async function inicar(){
            await updateRelogio();
            setInterval(updateRelogio,1000);
        }
        inicar();
    </script>
</body>
</html>
