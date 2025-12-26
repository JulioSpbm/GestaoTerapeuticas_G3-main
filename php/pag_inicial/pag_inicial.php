<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="icon" href="../../assets/imgs/favicon.ico"  type="image/x-icon">
</head>
<body>
    
    <header class="header_pag_inic">
        <h1>Rodas & Bengalas, SA</h1>
        <p>Gestão de Terapêuticas e Bem-Estar</p>
    </header>

    <nav class="menuInic">
        <a class="eu" href="pag_inicial.php">Início</a>
        <a href="sobre.php">Sobre</a>
        <a href="../login.php">Login</a>
    </nav>

    <div class="container_destaques">
    <h2>Página Inicial</h2>
    <div class="destaque-lar">
        <div class="lar-imag">
            <img src="../../assets/imgs/idosos.jpg" alt="Idosos Felizes">
        </div>
        <div class="lar-desc">
            <h3>Bem-vindo ao Rodas & Bengalas</h3>
            <p>
                Rodas & Bengalas, SA é uma empresa dedicada ao cuidado e bem-estar de pessoas idosas, sendo responsável 
                pela administração e gestão de diversos lares de terceira idade. Reconhecendo a importância de oferecer um 
                atendimento de qualidade e personalizado aos seus utentes, a empresa procura implementar uma aplicação inovadora 
                que facilite a gestão das terapêuticas.
            </p>
            <p>
                Este sistema visa otimizar o acompanhamento das medicações, tratamentos e rotinas terapêuticas de cada utente, 
                garantindo maior precisão, eficiência e qualidade no serviço prestado.
            </p>
        </div>
    </div>
    <br><br>
    <div class="galeria-imagens">
        <button class="gallery-button prev" onclick="scrollGallery(-1)">&lt;</button>
        <div class="gallery-wrapper">
            <div class="gallery-track">
                <img src="../../assets/imgs/lar1.jpg" alt="Lar 1">
                <img src="../../assets/imgs/lar2.jpg" alt="Lar 2">
                <img src="../../assets/imgs/lar3.jpg" alt="Lar 3">
                <img src="../../assets/imgs/lar4.jpg" alt="Lar 4">
                <img src="../../assets/imgs/lar5.jpg" alt="Lar 5">
                <img src="../../assets/imgs/lar6.jpg" alt="Lar 6">
                <img src="../../assets/imgs/lar7.jpg" alt="Lar 7">
                <img src="../../assets/imgs/lar8.jpg" alt="Lar 8">
            </div>
        </div>
        <button class="gallery-button next" onclick="scrollGallery(1)">&gt;</button>
    </div>
    <script>
        let currentScroll = 0;
        function scrollGallery(direction) {
            const galleryTrack = document.querySelector('.gallery-track');
            const galleryWrapper = document.querySelector('.gallery-wrapper');
            const imageWidth = galleryWrapper.offsetWidth / 6;

            currentScroll += direction * imageWidth;
            currentScroll = Math.max(currentScroll, 0);
            currentScroll = Math.min(currentScroll, galleryTrack.scrollWidth - galleryWrapper.offsetWidth);

            galleryTrack.style.transform = `translateX(-${currentScroll}px)`;
        }
    </script>
    <br><br>
</div>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Rodas & Bengalas SA. Todos os direitos reservados.</p>
        <p>Contacte-nos: <a href="mailto:info@rodasbengalas.com">info@rodasbengalas.com</a></p>
    </footer>
</body>
</html>