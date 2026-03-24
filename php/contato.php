<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PortiFox | Contato</title>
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
                <li><a href="../php/index.php" class="nav-link">Home</a></li>
                <li><a href="../php/fotos.php" class="nav-link">Portifólio</a></li>
                <li><a href="../php/sobremim.php" class="nav-link">Sobre Mim</a></li>
                <li><a href="../php/contato.php" class="nav-link active">Contato</a></li>
            </ul>
        </nav>

        <div class="menu-toggle">
            <div class="bar"></div>
            <div class="bar"></div>
            <div class="bar"></div>
        </div>
    </header>
    

    <!-- Conteúdo Principal -->
    <main class="contact-main-content">
        
        <!-- Imagem de Efeito -->
        <section class="contact-image-section">
            <img src="../img/Edifício.png" alt="Imagem ilustrativa de um edifício moderno" class="illustration-photo" width="300px">
        </section>

        <!-- Seção de Contato -->
        <section class="contact-info-section">
            
            <h1 class="main-title">Meu Contato</h1>
            
            <p class="intro-text-contact">
                Curioso para saber mais? Assim como uma raposa, eu estou sempre explorando novas trilhas. Se você tem uma oportunidade, um projeto ou apenas uma ideia, me mande uma mensagem. Vamos planejar a próxima grande aventura.
            </p>

            <form action="https://formspree.io/f/xlgpapog" method="POST" class="contact-form">
                
                <div class="form-group">
                    <label for="name">Nome Completo:</label>
                    <input type="text" id="name" name="name" required>
                </div>

                <div class="form-group">
                    <label for="email">Seu Melhor E-mail:</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="subject">Assunto:</label>
                    <input type="text" id="subject" name="subject" required>
                </div>

                <div class="form-group">
                    <label for="message">Sua Mensagem:</label>
                    <textarea id="message" name="message" rows="5" required></textarea>
                </div>

                <input type="submit" value="Enviar Mensagem" class="btn submit-btn">
                <input type="reset" value="Limpar" class="btn submit-btn">
            </form>
            
            <!-- Detalhes de Contato -->
            <div class="contact-details">
                <p><span>📞</span> +55 77 99935-0480</p>
                <p><span>🌐</span> <a href="">www.portifox.com.br</a></p>
                <p><span>📧</span> rioscandido141@gmail.com</p>
                <p><span>🏠</span> R. Anhanguera, 28 | Barreiras-BA | 47801-160</p>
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
        <div class="page-number">Page | 04</div>
    </footer>
    

</body>
</html>