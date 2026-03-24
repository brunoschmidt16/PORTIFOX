<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PortiFox | Bruno Schmidt</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="shortcut icon" href="../img/Logotipo.png" type="image/x-icon"> 
</head>

<body>

    <!-- Cabeçalho -->
    <header class="main-header">
        <div class="logo-area">
            <img src="../img/Logotipo.png" alt="Logo PortiFox - Raposa em Laranja e Vermelho" class="logo-icon" width="100px">
            <span class="user-name">Bruno Schmidt</span>
        </div>
        
        <!-- Navegação Principal -->
        <nav class="main-nav"> 
            <ul>
                <li><a href="../php/index.php" class="nav-link active">Home</a></li>
                <li><a href="../php/fotos.php" class="nav-link">Portifólio</a></li>
                <li><a href="../php/sobremim.php" class="nav-link">Sobre Mim</a></li>
                <li><a href="../php/contato.php" class="nav-link">Contato</a></li>
            </ul>
        </nav>
         
        <div class="menu-toggle">
            <div class="bar"></div>
            <div class="bar"></div>
            <div class="bar"></div>
        </div>
    </header>
   
    <!-- Conteúdo Principal -->
    <main class="home-main-content">
        
        <!-- Imagem Pessoal -->
        <section class="personal-image-section">
            <img src="../img/Minha foto.webp" alt="Foto de Bruno Schmidt" class="profile-photo" width="300px">
        </section>

        <!-- Introdução -->
        <section class="intro-content-section">
            <h1 class="main-title">My Portifox</h1>
            
            <p class="intro-text">
                Bem-vindo ao meu covil digital, o Portifox! Eu sou Bruno Schmidt, e aqui eu exponho as minhas conquistas em Programação e Web Design. Estou sempre aprimorando minhas habilidades, então sinta-se à vontade para bisbilhotar meus projetos mais recentes!
            </p>
            
            <div class="cta-buttons">
                <a href="../html/fotos.php" alt="Explorar Mais" class="btn primary-btn">Explorar Mais</a>
                <a href="#" id="btn-play-video" class="btn secondary-btn">Play Vídeo</a>
            </div>

            <div id="video-area" class="video-wrapper">
                <video controls width="100%">
                    <source src="../video/apresentacao.mp4" type="video/mp4">
                </video>
            </div>

        </section>

    </main>
    
    <!-- Rodapé -->
    <footer class="main-footer">
        <p class="copyright">&copy; 2025 PortiFox | Bruno Schmidt</p>
        <div class="footer-links">
            <a href="#privacy" class="a1">Política de Privacidade</a> | 
            <a href="#terms" class="a2">Termos de Uso</a>
        </div>
        <div class="page-number">Page | 01</div>
    </footer>
    
    <script>
        const btnPlay = document.getElementById('btn-play-video');
        const videoArea = document.getElementById('video-area');

        btnPlay.addEventListener('click', function(event) {
            event.preventDefault(); 
            
            // Alterna a classe 'show'
            if (videoArea.classList.contains('show')) {
                videoArea.classList.remove('show');
                
                // Pausar o vídeo se fechar a janela
                const video = videoArea.querySelector('video');
                video.pause();
            } 
            
            else {
                videoArea.classList.add('show');
            }
        });
    </script>
</body>
</html>