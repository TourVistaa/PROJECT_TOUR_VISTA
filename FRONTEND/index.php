<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$utilizadorAtual = $_SESSION['utilizador'] ?? null;
?>
<!doctype html>
<html class="no-js" lang="pt">
 
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>TOURVISTA - Descubra o Mundo</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
 
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">
 
    <!-- 1. Base e ícones -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
 
 
    <!-- 3. Estilos próprios do Touvista SEMPRE por último -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
 
<body>
 
    <div class="touvista-hero">
        <!-- Imagem de fundo definida logo no início do HTML -->
        <img class="touvista-bg-img"
            src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1920&q=80" alt=""
            aria-hidden="true">
        <div class="touvista-bg-overlay" aria-hidden="true"></div>
 
        <!-- Header -->
        <header class="touvista-header py-4">
            <div class="container">
                <nav class="navbar navbar-expand-lg">
                    <a class="navbar-brand touvista-logo" href="index.html">
                        TOURV<span class="tv-plane"><i class="fas fa-paper-plane"></i></span>STA
                    </a>
 
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#touvistaNav"
                        aria-controls="touvistaNav" aria-expanded="false" aria-label="Alternar navegação">
                        <span class="navbar-toggler-icon"></span>
                    </button>
 
                    <div class="collapse navbar-collapse justify-content-center" id="touvistaNav">
                        <ul class="navbar-nav gap-4">
                            <li class="nav-item"><a class="nav-link active" href="index.php">HOME</a></li>
                            <li class="nav-item"><a class="nav-link" href="Guia_de_Viagem.php">GUIA DE VIAGEM</a></li>
                            <li class="nav-item"><a class="nav-link" href="Atracoes.php">ATRAÇÕES</a></li>
                        </ul>
                    </div>
 
                    <div class="d-none d-lg-flex align-items-center gap-3">
                        <?php if ($utilizadorAtual): ?>
                            <span class="tv-usuario">
                                Olá, <?= htmlspecialchars($utilizadorAtual['nome'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                            <a href="../backend/auth/logout.php" class="tv-signup">SAIR</a>
                        <?php else: ?>
                            <a href="login/index.php?modo=entrar" class="tv-login">ENTRAR</a>
                            <a href="login/index.php?modo=registar" class="tv-signup">INICIAR SECÇÃO</a>
                        <?php endif; ?>
                    </div>

                    <div class="mt-2">
                        <a href="#Atracoes.html" class="tv-btn-pink-second">
                        <i class="fas fa-plus me-2"></i> Planejar Nova Viagem
                        </a>
                    </div>
                </nav>
            </div>
        </header>
 
        <!-- Barra de busca -->
        <div id="home" class="container mt-3 mb-5">
            <form id="tv-search-form" class="tv-search mx-auto" action="#atracoes" method="get">
                <div class="row align-items-center g-0">
                    <div class="col-md-3 tv-search-field">
                        <label for="tv-destino">DESTINO <i class="fas fa-chevron-down ms-1"></i></label>
                        <input id="tv-destino" type="text" placeholder="Para onde quer ir?">
                    </div>
                    <div class="col-md-3 tv-search-field">
                        <label for="tv-datas">DATAS <i class="fas fa-chevron-down ms-1"></i></label>
                        <input id="tv-datas" type="text" placeholder="Quando quer ir?">
                    </div>
                    <div class="col-md-3 tv-search-field border-0">
                        <label for="tv-pessoas">PESSOAS <i class="fas fa-chevron-down ms-1"></i></label>
                        <input id="tv-pessoas" type="text" placeholder="Quantas pessoas?">
                    </div>
                    <div class="col-md-3 text-end">
                        <button type="submit" class="tv-btn-pink w-100">
                            <i class="fas fa-search me-2"></i> BUSCAR
                        </button>
                    </div>
                </div>
 
            </form>
            <p id="tv-search-feedback" class="tv-search-feedback text-center mt-2 mb-0" aria-live="polite"></p>
 
        </div>
 
        <!-- Conteúdo principal do Hero -->
        <section class="tv-main py-4">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-5 mb-5 mb-lg-0">
                        <h1 class="tv-title">Descubra o mundo com a Tourvista!</h1>
                        <p class="tv-desc my-4">
                            Cada viagem começa com um destino e cada destino esconde uma nova experiência à espera de
                            ser descoberta. Com o TourVista, explore lugares incríveis, descubra novas culturas e
                            transforme as suas ideias em roteiros personalizados.
                        </p>
                        <a href="Atracoes.php" class="tv-btn-pink tv-btn-lg">
                            <i class="fas fa-globe-americas me-2"></i> EXPLORAR DESTINOS
                        </a>
                    </div>
 
                    <div class="col-lg-7">
                        <div class="tv-collage">
                            <div class="tv-card tv-card-ny">
                                <img src="https://www.sommertage.com/wp-content/uploads/2024/02/Evora-Roemischer-Tempel.jpg"
                                    alt="ÉVORA">
                            </div>
                            <div class="tv-card tv-card-rj">
                                <img src="https://www.abouttimemagazine.co.uk/wp-content/uploads/2019/02/pexels-photo-1368502.jpg"
                                    alt="ALGARVE">
                            </div>
                            <div class="tv-card tv-card-world">
                                <img src="https://media.timeout.com/images/106293053/750/422/image.jpg"
                                    alt="TOMAR">
                            </div>
 
                            <div class="tv-badge tv-badge-ny">
                                <i class="fas fa-map-marker-alt"></i> ÉVORA
                            </div>
                            <div class="tv-badge tv-badge-rj">
                                <i class="fas fa-map-marker-alt"></i> TOMAR
                            </div>
 
                            <div class="tv-icon tv-icon-map" aria-hidden="true">
                                <i class="far fa-map"></i>
                            </div>
                            <div class="tv-icon tv-icon-plane" aria-hidden="true">
                                <i class="far fa-paper-plane"></i>
                            </div>
 
 
 
                        </div>
 
 
                    </div>
 
 
                </div>
 
            </div>
        </section>
    </div>
 
    <main class="tv-sections">
 
        <!-- SECÇÃO 1: Locais Mais Visitados -->
        <section id="atracoes" class="tv-carousel-section py-5">
            <div class="container text-center mb-5">
                <h2 class="tv-section-title">Locais Mais Visitados</h2>
                <p class="tv-section-subtitle mx-auto">
                    Descubra os destinos mais procurados pelos viajantes da Tourvista, com atrações imperdíveis e
                    roteiros completos.
                </p>
            </div>
 
            <div class="tv-track-wrapper">
                <div class="tv-cards-track">
 
                    <!-- Card 1 -->
                    <article class="tv-dest-card ">
                        <div class="tv-dest-img">
                            <img src="https://www.viagensecaminhos.com/wp-content/uploads/2020/06/algar-de-benagil.jpg"
                                alt="ALGARVE">
                        </div>
                        <div class="tv-dest-body">
                            <div class="tv-dest-left">
                                <h3>ALGARVE</h3>
                                <span><i class="fas fa-map-marker-alt"></i> PORTUGAL</span>
                            </div>
                            <div class="tv-dest-right">
                                <div class="tv-rating"><i class="fas fa-star"></i> 4,8 <small>(957 Reviews)</small>
                                </div>
                                <a href="#" class="tv-price-pill">€ 890,00</a>
                            </div>
                        </div>
                    </article>
 
                    <!-- Card 2 -->
                    <article class="tv-dest-card">
                        <div class="tv-dest-img">
                            <img src="https://www.sommertage.com/wp-content/uploads/2024/02/Evora-Roemischer-Tempel.jpg"
                                alt="ÉVORA">
                        </div>
                        <div class="tv-dest-body">
                            <div class="tv-dest-left">
                                <h3>ÉVORA</h3>
                                <span><i class="fas fa-map-marker-alt"></i> PORTUGAL</span>
                            </div>
                            <div class="tv-dest-right">
                                <div class="tv-rating"><i class="fas fa-star"></i> 4,8 <small>(957 Reviews)</small>
                                </div>
                                <a href="#" class="tv-price-pill">€ 1.150,00</a>
                            </div>
                        </div>
                    </article>
 
                    <!-- Card 3 -->
                    <article class="tv-dest-card">
                        <div class="tv-dest-img">
                            <img src="https://www.trotop.be/wp-content/uploads/2025/06/Cascais-Downtown.jpg"
                                alt="CASCAIS">
                        </div>
                        <div class="tv-dest-body">
                            <div class="tv-dest-left">
                                <h3>CASCAIS</h3>
                                <span><i class="fas fa-map-marker-alt"></i> PORTUGAL</span>
                            </div>
                            <div class="tv-dest-right">
                                <div class="tv-rating"><i class="fas fa-star"></i> 4,8 <small>(957 Reviews)</small>
                                </div>
                                <a href="#" class="tv-price-pill">€ 980,00</a>
                            </div>
                        </div>
                    </article>
 
                    <!-- Card 4 (Com Badge PROMO) -->
                    <article class="tv-dest-card">
 
                        <div class="tv-dest-img">
                            <img src="https://visitfatima.pt/wp-content/uploads/2019/06/rosario-de-fatima.jpg"
                                alt="FÁTIMA">
                        </div>
                        <div class="tv-dest-body">
                            <div class="tv-dest-left">
                                <h3>FÁTIMA</h3>
                                <span><i class="fas fa-map-marker-alt"></i> PORTUGAL</span>
                            </div>
                            <div class="tv-dest-right">
                                <div class="tv-rating"><i class="fas fa-star"></i> 4,8 <small>(957 Reviews)</small>
                                </div>
                                <a href="#" class="tv-price-pill">€ 450,00</a>
                            </div>
                        </div>
                    </article>
 
                </div>
            </div>
        </section>
 
        <!-- SECÇÃO 2: Guias de Viagem Públicos -->
        <section id="guia-de-viagem" class="tv-carousel-section py-5">
            <div class="container text-center mb-5">
                <h2 class="tv-section-title">Guias de Viagem Públicos</h2>
                <p class="tv-section-subtitle mx-auto">
                    Explore roteiros criados pela comunidade e especialistas para aproveitar cada cidade ao máximo.
                </p>
            </div>
 
            <div class="tv-track-wrapper">
                <div class="tv-cards-track">
 
                    <!-- Guia 1 (Com Badge PROMO à esquerda) -->
                    <article class="tv-dest-card">
 
                        <div class="tv-dest-img">
                            <img src="https://www.movingtoportugal.pt/wp-content/uploads/2020/11/Guia_ferias_Portugal_630_420.jpg"
                                alt="Zurique">
                        </div>
                        <div class="tv-dest-body">
                            <div class="tv-dest-left">
                                <h3>LISBOA</h3>
                                <span><i class="fas fa-map-marker-alt"></i> PORTUGAL</span>
                            </div>
                            <div class="tv-dest-right">
                                <div class="tv-rating"><i class="fas fa-star"></i> 4,8 <small>(957 Reviews)</small>
                                </div>
                                <a href="#" class="tv-price-pill">Ver Guia</a>
                            </div>
                        </div>
                    </article>
 
                    <!-- Guia 2 -->
                    <article class="tv-dest-card">
                        <div class="tv-dest-img">
                            <img src="https://www.melhoresdestinos.com.br/wp-content/uploads/2021/06/algarve-portugal-benagil-capa.jpg"
                                alt="Lisboa">
                        </div>
                        <div class="tv-dest-body">
                            <div class="tv-dest-left">
                                <h3>ALGARVE</h3>
                                <span><i class="fas fa-map-marker-alt"></i> PORTUGAL</span>
                            </div>
                            <div class="tv-dest-right">
                                <div class="tv-rating"><i class="fas fa-star"></i> 4,8 <small>(957 Reviews)</small>
                                </div>
                                <a href="#" class="tv-price-pill">Ver Guia</a>
                            </div>
                        </div>
                    </article>
 
                    <!-- Guia 3 -->
                    <article class="tv-dest-card">
                        <div class="tv-dest-img">
                            <img src="https://midias-turismo.eurodicas.com.br/wp-content/uploads/2025/02/o-que-fazer-em-aveiro-1.jpg.webp"
                                alt="Roma">
                        </div>
                        <div class="tv-dest-body">
                            <div class="tv-dest-left">
                                <h3>AVEIRO</h3>
                                <span><i class="fas fa-map-marker-alt"></i> PORTUGAL</span>
                            </div>
                            <div class="tv-dest-right">
                                <div class="tv-rating"><i class="fas fa-star"></i> 4,8 <small>(957 Reviews)</small>
                                </div>
                                <a href="#" class="tv-price-pill">Ver Guia</a>
                            </div>
                        </div>
                    </article>
 
                    <!-- Guia 4 -->
                    <article class="tv-dest-card ">
                        <div class="tv-dest-img">
                            <img src="https://lpm.world/wp-content/uploads/2022/08/tomar.jpg" alt="New York">
                        </div>
                        <div class="tv-dest-body">
                            <div class="tv-dest-left">
                                <h3>TOMAR</h3>
                                <span><i class="fas fa-map-marker-alt"></i> PORTUGAL</span>
                            </div>
                            <div class="tv-dest-right">
                                <div class="tv-rating"><i class="fas fa-star"></i> 4,8 <small>(957 Reviews)</small>
                                </div>
                                <a href="#" class="tv-price-pill">Ver Guia</a>
                            </div>
                        </div>
                    </article>
 
                </div>
            </div>
        </section>
 
    </main>
 
    <?php include 'footer.php'; ?>
 
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
 
    <!-- Plugins antigos (caso uses no footer/outras páginas) -->
    <script src="./assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="./assets/js/owl.carousel.min.js"></script>
    <script src="./assets/js/slick.min.js"></script>
    <script src="./assets/js/jquery.magnific-popup.js"></script>
    <script src="./assets/js/jquery.scrollUp.min.js"></script>
    <script src="./assets/js/jquery.nice-select.min.js"></script>
    <script src="./assets/js/plugins.js"></script>
    <script src="./assets/js/main.js"></script>
 
 
 
</body>
 
</html>