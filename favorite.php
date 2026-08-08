<?php
// โหลดส่วนหัวซึ่งเชื่อมโยง db.php, session และสไตล์สากลเอาไว้
require_once 'header.php';
?>

<!-- Link specific Favorite stylesheet -->
<link rel="stylesheet" href="Favorite-style.css?v=<?= time() ?>">

<div class="fav-app-body">
    <div class="favorite-dashboard">

        <!-- ==================== 1. LEFT SIDEBAR ==================== -->
        <aside class="fav-sidebar">
            <div>
                <!-- Brand Logo Header -->
                <div class="fav-brand">
                    <div class="fav-brand-logo">W</div>
                    <div class="fav-brand-title">NEXUS</div>
                </div>

                <!-- Navigation List -->
                <ul class="fav-nav-menu">
                    <li class="fav-nav-item active" data-nav="all">
                        <a href="favorite.php"><i class="fa-solid fa-house"></i> <span>Home</span></a>
                    </li>
                    <li class="fav-nav-item" data-nav="game">
                        <a href="#game-section"><i class="fa-solid fa-gamepad"></i> <span>Game</span></a>
                    </li>
                    <li class="fav-nav-item">
                        <a href="movie.php"><i class="fa-solid fa-film"></i> <span>Movie</span></a>
                    </li>
                    <li class="fav-nav-item" data-nav="vehicle">
                        <a href="#vehicle-section"><i class="fa-solid fa-car"></i> <span>Vehicle</span></a>
                    </li>
                    <li class="fav-nav-item">
                        <a href="collection.php"><i class="fa-solid fa-heart"></i> <span>Favorites</span></a>
                    </li>
                    <li class="fav-nav-item">
                        <a href="collection.php"><i class="fa-solid fa-cart-shopping"></i> <span>Market</span></a>
                    </li>
                    <li class="fav-nav-item">
                        <a href="index.php#architect"><i class="fa-solid fa-user"></i> <span>Profile</span></a>
                    </li>
                </ul>
            </div>

            <!-- Sidebar Bottom Settings & Theme Switcher -->
            <div class="fav-sidebar-bottom">
                <div class="fav-nav-item">
                    <a href="#settings"><i class="fa-solid fa-gear"></i> <span>Settings</span></a>
                </div>
                <div class="fav-toggle-theme" id="fav-theme-switcher" title="Toggle Theme">
                    <div class="fav-toggle-btn"><i class="fa-regular fa-sun"></i></div>
                    <div class="fav-toggle-btn active"><i class="fa-solid fa-moon"></i></div>
                </div>
            </div>
        </aside>


        <!-- ==================== 2. MAIN DASHBOARD CONTENT ==================== -->
        <main class="fav-main-content">

            <!-- Layout Grid: Column 1 (Left ~52%) & Column 2 (Right ~48%) -->
            <div class="fav-grid-layout">

                <!-- ---------------- LEFT COLUMN ---------------- -->
                <div style="display: flex; flex-direction: column; gap: 24px;">

                    <!-- 1.1 Top Hero Banner: FIND YOUR PASSION -->
                    <div class="fav-hero-banner fav-interactive-card"
                         data-type="FEATURED"
                         data-genre="ACTION & SCI-FI"
                         data-title="CYBERPUNK HYPERCAR PASSION"
                         data-rating="5.0"
                         data-year="2026"
                         data-duration="ULTRA HD"
                         data-desc="สัมผัสประสบการณ์แห่งความเร็วและคลังสะสมความบันเทิงดิจิทัลระดับพรีเมียม รวมทั้งยานพาหนะ เกมต่อสู้ และภาพยนตร์ไซไฟระดับโลกไว้ในที่เดียว"
                         data-image="https://images.unsplash.com/photo-1617814076367-b759c7d7e738?auto=format&fit=crop&w=1200&q=80">
                        <div class="fav-hero-content">
                            <h1 class="fav-hero-title">
                                FIND YOUR <br>
                                <span>PASSION</span>
                            </h1>
                            <p class="fav-hero-desc">
                                Explore the best vehicles, games and movies in one premium archive.
                            </p>
                            <button class="btn-fav-red open-detail-btn">
                                Explore Now <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                        <!-- Slider Dots -->
                        <div class="fav-hero-dots">
                            <div class="fav-dot active"></div>
                            <div class="fav-dot"></div>
                            <div class="fav-dot"></div>
                            <div class="fav-dot"></div>
                        </div>
                    </div>

                    <!-- 1.2 Middle Banner: MOVIE (Direct Link to movie.php) -->
                    <div class="fav-cat-banner banner-movie" id="movie-section"
                         onclick="window.location.href='movie.php';"
                         style="cursor: pointer;">
                        <div class="fav-cat-content">
                            <h2 class="fav-cat-title">MOVIE</h2>
                            <a href="movie.php" class="btn-fav-outline" onclick="event.stopPropagation();">
                                Explore Movies <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- 1.3 Bottom Banner 1: Vehicle -->
                    <div class="fav-cat-banner banner-vehicle fav-interactive-card" id="vehicle-section"
                         data-type="VEHICLE CATEGORY"
                         data-genre="RACING & HYPERCAR"
                         data-title="CLASSIFIED HYPERCARS"
                         data-rating="4.9"
                         data-year="2026"
                         data-duration="SPEC V8"
                         data-desc="คลังรวบรวมยานพาหนะสุดหรูและซูเปอร์คาร์สมรรถนะสูง ดีไซน์สปอร์ตล้ำยุคสำหรับการแข่งขันและสะสมในระบบดิจิทัล"
                         data-image="https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1200&q=80">
                        <div class="fav-cat-content">
                            <button class="btn-fav-outline open-detail-btn">
                                Explore Vehicles <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                        <div class="banner-vehicle-label">Vehicle</div>
                    </div>

                    <!-- 1.4 Categories Row -->
                    <div class="fav-categories-card">
                        <div class="fav-section-header" style="margin-bottom: 12px;">
                            <h3>Categories</h3>
                        </div>
                        <div class="fav-categories-list" id="category-filter-bar">
                            <div class="fav-cat-item active" data-filter="all">
                                <div class="fav-cat-icon"><i class="fa-solid fa-layer-group"></i></div>
                                <span class="fav-cat-name">All</span>
                            </div>
                            <div class="fav-cat-item" data-filter="action">
                                <div class="fav-cat-icon"><i class="fa-solid fa-atom"></i></div>
                                <span class="fav-cat-name">Action</span>
                            </div>
                            <div class="fav-cat-item" data-filter="adventure">
                                <div class="fav-cat-icon"><i class="fa-solid fa-compass"></i></div>
                                <span class="fav-cat-name">Adventure</span>
                            </div>
                            <div class="fav-cat-item" data-filter="rpg">
                                <div class="fav-cat-icon"><i class="fa-solid fa-shield-halved"></i></div>
                                <span class="fav-cat-name">RPG</span>
                            </div>
                            <div class="fav-cat-item" data-filter="racing">
                                <div class="fav-cat-icon"><i class="fa-solid fa-gauge-high"></i></div>
                                <span class="fav-cat-name">Racing</span>
                            </div>
                            <div class="fav-cat-item" data-filter="sci-fi">
                                <div class="fav-cat-icon"><i class="fa-solid fa-rocket"></i></div>
                                <span class="fav-cat-name">Sci-Fi</span>
                            </div>
                            <div class="fav-cat-item" data-filter="drama">
                                <div class="fav-cat-icon"><i class="fa-solid fa-masks-theater"></i></div>
                                <span class="fav-cat-name">Drama</span>
                            </div>
                        </div>
                    </div>

                </div>


                <!-- ---------------- RIGHT COLUMN ---------------- -->
                <div style="display: flex; flex-direction: column; gap: 24px;">

                    <!-- 2.1 Top Banner: GAME -->
                    <div class="fav-cat-banner banner-game fav-interactive-card" id="game-section"
                         data-type="GAME CATEGORY"
                         data-genre="ACTION & RPG"
                         data-title="NEXT-GEN GAME ARCHIVE"
                         data-rating="4.9"
                         data-year="2026"
                         data-duration="AAA RATING"
                         data-desc="ศูนย์รวมเกมระดับ AAA ที่ได้รับความนิยมสูงสุด การันตีด้วยรางวัลเกมแห่งปี และกราฟิกอันสมจริงระดับเน็กซ์เจน"
                         data-image="https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=1200&q=80">
                        <div class="fav-cat-content">
                            <h2 class="fav-cat-title">GAME</h2>
                            <button class="btn-fav-outline open-detail-btn">
                                Explore Games <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>

                    <!-- 2.2 Top Games Section -->
                    <div>
                        <div class="fav-section-header">
                            <h3>Top Games</h3>
                            <a href="collection.php" class="fav-view-all">View All</a>
                        </div>
                        <div class="fav-media-grid" id="top-games-grid">
                            <!-- Game 1 -->
                            <div class="fav-media-card fav-interactive-card" data-genre="action rpg"
                                 data-type="GAME"
                                 data-title="Elden Ring"
                                 data-rating="4.8"
                                 data-year="2022"
                                 data-duration="120+ Hours"
                                 data-desc="เกม Action RPG แห่งปีจาก FromSoftware ท่องสู่มหาดินแดนแห่งมัชฌิมา พร้อมการต่อสู้กับบอสระดับตํานานสุดท้าทาย"
                                 data-image="https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=800&q=80">
                                <div class="fav-media-thumb">
                                    <img src="https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=400&q=80" alt="Elden Ring">
                                </div>
                                <div class="fav-media-info">
                                    <div class="fav-media-title">Elden Ring</div>
                                    <div class="fav-media-meta">
                                        <span class="fav-media-rating"><i class="fa-solid fa-star"></i> 4.8</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Game 2 -->
                            <div class="fav-media-card fav-interactive-card" data-genre="sci-fi rpg action"
                                 data-type="GAME"
                                 data-title="Cyberpunk 2077"
                                 data-rating="4.6"
                                 data-year="2020"
                                 data-duration="80+ Hours"
                                 data-desc="ผจญภัยใน Night City มหานครแห่งอนาคตที่เต็มไปด้วยแสงไฟนีออน การดัดแปลงร่างกายด้วยไซเบอร์แวร์ และเนื้อเรื่องสุดเข้มข้น"
                                 data-image="https://images.unsplash.com/photo-1579373903781-fd5c0c30c4cd?auto=format&fit=crop&w=800&q=80">
                                <div class="fav-media-thumb">
                                    <img src="https://images.unsplash.com/photo-1579373903781-fd5c0c30c4cd?auto=format&fit=crop&w=400&q=80" alt="Cyberpunk 2077">
                                </div>
                                <div class="fav-media-info">
                                    <div class="fav-media-title">Cyberpunk 2077</div>
                                    <div class="fav-media-meta">
                                        <span class="fav-media-rating"><i class="fa-solid fa-star"></i> 4.6</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Game 3 -->
                            <div class="fav-media-card fav-interactive-card" data-genre="action adventure"
                                 data-type="GAME"
                                 data-title="God of War"
                                 data-rating="4.9"
                                 data-year="2018"
                                 data-duration="45+ Hours"
                                 data-desc="การเดินทางครั้งใหม่ของ Kratos และ Atreus ในดินแดนเทพปกรณัมนอร์ส สัมผัสแอคชั่นสุดดุดันและมิตรภาพพ่อลูก"
                                 data-image="https://images.unsplash.com/photo-1511512578047-dfb367046420?auto=format&fit=crop&w=800&q=80">
                                <div class="fav-media-thumb">
                                    <img src="https://images.unsplash.com/photo-1511512578047-dfb367046420?auto=format&fit=crop&w=400&q=80" alt="God of War">
                                </div>
                                <div class="fav-media-info">
                                    <div class="fav-media-title">God of War</div>
                                    <div class="fav-media-meta">
                                        <span class="fav-media-rating"><i class="fa-solid fa-star"></i> 4.9</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Game 4 -->
                            <div class="fav-media-card fav-interactive-card" data-genre="adventure action"
                                 data-type="GAME"
                                 data-title="Red Dead 2"
                                 data-rating="4.7"
                                 data-year="2018"
                                 data-duration="100+ Hours"
                                 data-desc="มหากาพย์คาวบอยตะวันตกสตรีมมิ่งจาก Rockstar Games ถ่ายทอดชีวิตของ Arthur Morgan และแก๊ง Van der Linde"
                                 data-image="https://images.unsplash.com/photo-1538481199705-c710c4e965fc?auto=format&fit=crop&w=800&q=80">
                                <div class="fav-media-thumb">
                                    <img src="https://images.unsplash.com/photo-1538481199705-c710c4e965fc?auto=format&fit=crop&w=400&q=80" alt="Red Dead 2">
                                </div>
                                <div class="fav-media-info">
                                    <div class="fav-media-title">Red Dead 2</div>
                                    <div class="fav-media-meta">
                                        <span class="fav-media-rating"><i class="fa-solid fa-star"></i> 4.7</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2.3 Popular Movies Section -->
                    <div>
                        <div class="fav-section-header">
                            <h3>Popular Movies</h3>
                            <a href="movie.php" class="fav-view-all">View All</a>
                        </div>
                        <div class="fav-media-grid" id="popular-movies-grid">
                            <!-- Movie 1 -->
                            <div class="fav-media-card fav-interactive-card" data-genre="sci-fi drama"
                                 data-type="MOVIE"
                                 data-title="Interstellar"
                                 data-rating="4.8"
                                 data-year="2014"
                                 data-duration="2h 49m"
                                 data-desc="ผลงานระดับมาสเตอร์พีซของ Christopher Nolan การเดินทางข้ามรูหนอนในอวกาศเพื่อค้นหาบ้านใหม่ให้กับมวลมนุษยชาติ"
                                 data-image="https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=800&q=80">
                                <div class="fav-media-thumb">
                                    <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=400&q=80" alt="Interstellar">
                                </div>
                                <div class="fav-media-info">
                                    <div class="fav-media-title">Interstellar</div>
                                    <div class="fav-media-meta">
                                        <span class="fav-media-rating"><i class="fa-solid fa-star"></i> 4.8</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Movie 2 -->
                            <div class="fav-media-card fav-interactive-card" data-genre="sci-fi action"
                                 data-type="MOVIE"
                                 data-title="Inception"
                                 data-rating="4.7"
                                 data-year="2010"
                                 data-duration="2h 28m"
                                 data-desc="ภาพยนตร์แอคชั่นไซไฟเหนือจินตนาการกับการจารกรรมข้อมูลผ่านจิตใต้สำนึกและห้วงความฝันหลายซ้อนชั้น"
                                 data-image="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=800&q=80">
                                <div class="fav-media-thumb">
                                    <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=400&q=80" alt="Inception">
                                </div>
                                <div class="fav-media-info">
                                    <div class="fav-media-title">Inception</div>
                                    <div class="fav-media-meta">
                                        <span class="fav-media-rating"><i class="fa-solid fa-star"></i> 4.7</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Movie 3 -->
                            <div class="fav-media-card fav-interactive-card" data-genre="action drama"
                                 data-type="MOVIE"
                                 data-title="The Dark Knight"
                                 data-rating="4.9"
                                 data-year="2008"
                                 data-duration="2h 32m"
                                 data-desc="ศึกปะทะทางจิตวิทยาและคุณธรรมระหว่างแบทแมนและโจ๊กเกอร์ หนึ่งในภาพยนตร์ฮีโร่ที่ดีที่สุดตลอดกาล"
                                 data-image="https://images.unsplash.com/photo-1509198397868-475647b2a1e5?auto=format&fit=crop&w=800&q=80">
                                <div class="fav-media-thumb">
                                    <img src="https://images.unsplash.com/photo-1509198397868-475647b2a1e5?auto=format&fit=crop&w=400&q=80" alt="The Dark Knight">
                                </div>
                                <div class="fav-media-info">
                                    <div class="fav-media-title">The Dark Knight</div>
                                    <div class="fav-media-meta">
                                        <span class="fav-media-rating"><i class="fa-solid fa-star"></i> 4.9</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Movie 4 -->
                            <div class="fav-media-card fav-interactive-card" data-genre="action sci-fi"
                                 data-type="MOVIE"
                                 data-title="Avengers: Endgame"
                                 data-rating="4.8"
                                 data-year="2019"
                                 data-duration="3h 02m"
                                 data-desc="การเผชิญหน้าครั้งสุดท้ายของเหล่าอเวนเจอร์สเพื่อกอบกู้จักรวาลจากการดีดนิ้วของธานอส"
                                 data-image="https://images.unsplash.com/photo-1534447677768-be436bb09401?auto=format&fit=crop&w=800&q=80">
                                <div class="fav-media-thumb">
                                    <img src="https://images.unsplash.com/photo-1534447677768-be436bb09401?auto=format&fit=crop&w=400&q=80" alt="Avengers: Endgame">
                                </div>
                                <div class="fav-media-info">
                                    <div class="fav-media-title">Avengers: Endgame</div>
                                    <div class="fav-media-meta">
                                        <span class="fav-media-rating"><i class="fa-solid fa-star"></i> 4.8</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2.4 Continue Watching Section -->
                    <div>
                        <div class="fav-section-header">
                            <h3>Continue Watching</h3>
                            <a href="collection.php" class="fav-view-all">View All</a>
                        </div>
                        <div class="fav-watching-grid">
                            <!-- Item 1 -->
                            <div class="fav-watching-card fav-interactive-card" data-genre="action rpg drama"
                                 data-type="SERIES"
                                 data-title="The Witcher S3"
                                 data-rating="4.7"
                                 data-year="2023"
                                 data-duration="Episode 5"
                                 data-desc="Geralt of Rivia นำทาง Ciri แห่ง Cintra ผ่านอันตรายในทวีปที่เต็มไปด้วยเวทมนตร์ มอนสเตอร์ และการทรยศหักหลัง"
                                 data-image="https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=800&q=80">
                                <div class="fav-watching-thumb">
                                    <img src="https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=500&q=80" alt="The Witcher S3">
                                    <div class="fav-play-overlay">
                                        <div class="fav-play-btn"><i class="fa-solid fa-play"></i></div>
                                    </div>
                                </div>
                                <div class="fav-watching-info">
                                    <div class="fav-watching-title">The Witcher S3</div>
                                    <div class="fav-watching-sub">Episode 5</div>
                                    <div class="fav-progress-bar">
                                        <div class="fav-progress-fill" style="width: 70%;"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 2 -->
                            <div class="fav-watching-card fav-interactive-card" data-genre="action drama"
                                 data-type="MOVIE"
                                 data-title="John Wick 4"
                                 data-rating="4.9"
                                 data-year="2023"
                                 data-duration="1h 45m left"
                                 data-desc="John Wick ปะทะสภาสูง High Table ในการต่อสู้ระดับโลกเพื่ออิสรภาพสูงสุดของเขา"
                                 data-image="https://images.unsplash.com/photo-1536440136628-849c177e76a1?auto=format&fit=crop&w=800&q=80">
                                <div class="fav-watching-thumb">
                                    <img src="https://images.unsplash.com/photo-1536440136628-849c177e76a1?auto=format&fit=crop&w=500&q=80" alt="John Wick 4">
                                    <div class="fav-play-overlay">
                                        <div class="fav-play-btn"><i class="fa-solid fa-play"></i></div>
                                    </div>
                                </div>
                                <div class="fav-watching-info">
                                    <div class="fav-watching-title">John Wick 4</div>
                                    <div class="fav-watching-sub">1h 45m left</div>
                                    <div class="fav-progress-bar">
                                        <div class="fav-progress-fill" style="width: 45%;"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 3 -->
                            <div class="fav-watching-card fav-interactive-card" data-genre="racing sports"
                                 data-type="GAME"
                                 data-title="Forza Horizon 5"
                                 data-rating="4.9"
                                 data-year="2021"
                                 data-duration="2h 10m left"
                                 data-desc="สัมผัสประสบการณ์ขับขี่รถซูเปอร์คาร์บนแผนที่เปิดกว้างที่สวยงามที่สุดในประเทศเม็กซิโก"
                                 data-image="https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?auto=format&fit=crop&w=800&q=80">
                                <div class="fav-watching-thumb">
                                    <img src="https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?auto=format&fit=crop&w=500&q=80" alt="Forza Horizon 5">
                                    <div class="fav-play-overlay">
                                        <div class="fav-play-btn"><i class="fa-solid fa-play"></i></div>
                                    </div>
                                </div>
                                <div class="fav-watching-info">
                                    <div class="fav-watching-title">Forza Horizon 5</div>
                                    <div class="fav-watching-sub">2h 10m left</div>
                                    <div class="fav-progress-bar">
                                        <div class="fav-progress-fill" style="width: 85%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </main>

    </div>
</div>


<!-- ==================== 3. DETAIL MODAL POPUP (3D UNPACKING ANIMATION) ==================== -->
<div class="fav-modal-overlay" id="fav-detail-modal">
    <div class="fav-modal-card">
        <!-- Close Button -->
        <button class="fav-modal-close" id="fav-modal-close-btn" aria-label="Close Modal">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <!-- Banner Header Image -->
        <div class="fav-modal-header">
            <img id="fav-modal-img" src="" alt="Detail Poster">
        </div>

        <!-- Detail Body Info -->
        <div class="fav-modal-body">
            <div class="fav-modal-badges">
                <span class="fav-modal-badge red" id="fav-modal-type">TYPE</span>
                <span class="fav-modal-badge gold" id="fav-modal-genre">GENRE</span>
            </div>

            <h2 class="fav-modal-title" id="fav-modal-title">Item Title</h2>
            <p class="fav-modal-desc" id="fav-modal-desc">Detailed information description goes here...</p>

            <!-- Key Specs Stats -->
            <div class="fav-modal-stats">
                <div class="fav-stat-box">
                    <div class="label">RATING</div>
                    <div class="val" id="fav-modal-rating">⭐ 4.9</div>
                </div>
                <div class="fav-stat-box">
                    <div class="label">RELEASE YEAR</div>
                    <div class="val" id="fav-modal-year">2026</div>
                </div>
                <div class="fav-stat-box">
                    <div class="label">STATUS / DURATION</div>
                    <div class="val" id="fav-modal-duration">AVAILABLE</div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="fav-modal-actions">
                <button class="btn-fav-red" id="fav-modal-action-play">
                    <i class="fa-solid fa-play"></i> START / WATCH NOW
                </button>
                <button class="btn-fav-outline" id="fav-modal-action-like">
                    <i class="fa-solid fa-heart"></i> ADD FAVORITE
                </button>
            </div>
        </div>
    </div>
</div>


<!-- ==================== 4. JAVASCRIPT CONTROLLERS ==================== -->
<script>
document.addEventListener("DOMContentLoaded", () => {
    // -------------------------------------------------------------
    // A. MODAL POPUP SYSTEM (Card Expansion & Backdrop Click Close)
    // -------------------------------------------------------------
    const modalOverlay = document.getElementById('fav-detail-modal');
    const modalCloseBtn = document.getElementById('fav-modal-close-btn');
    const modalImg = document.getElementById('fav-modal-img');
    const modalType = document.getElementById('fav-modal-type');
    const modalGenre = document.getElementById('fav-modal-genre');
    const modalTitle = document.getElementById('fav-modal-title');
    const modalDesc = document.getElementById('fav-modal-desc');
    const modalRating = document.getElementById('fav-modal-rating');
    const modalYear = document.getElementById('fav-modal-year');
    const modalDuration = document.getElementById('fav-modal-duration');

    // Function to open detail modal with smooth 3D card expansion
    function openModal(data) {
        if (!modalOverlay) return;
        modalImg.src = data.image || '';
        modalType.textContent = data.type || 'ARCHIVE';
        modalGenre.textContent = data.genre || 'FEATURED';
        modalTitle.textContent = data.title || 'Untitled';
        modalDesc.textContent = data.desc || 'No description available.';
        modalRating.innerHTML = `<i class="fa-solid fa-star"></i> ${data.rating || '5.0'}`;
        modalYear.textContent = data.year || '2026';
        modalDuration.textContent = data.duration || 'AVAILABLE';

        modalOverlay.classList.add('active');
        document.body.style.overflow = 'hidden'; // prevent scrolling
    }

    // Function to close detail modal
    function closeModal() {
        if (!modalOverlay) return;
        modalOverlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    // Attach click handlers to all interactive cards
    const interactiveCards = document.querySelectorAll('.fav-interactive-card');
    interactiveCards.forEach(card => {
        card.addEventListener('click', (e) => {
            // Read data attributes
            const cardData = {
                type: card.getAttribute('data-type'),
                genre: card.getAttribute('data-genre'),
                title: card.getAttribute('data-title'),
                rating: card.getAttribute('data-rating'),
                year: card.getAttribute('data-year'),
                duration: card.getAttribute('data-duration'),
                desc: card.getAttribute('data-desc'),
                image: card.getAttribute('data-image')
            };
            openModal(cardData);
        });
    });

    // Close on Close Button click
    if (modalCloseBtn) {
        modalCloseBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            closeModal();
        });
    }

    // Close on Backdrop Overlay Click (กดที่พื้นหลังเพื่อปิด)
    if (modalOverlay) {
        modalOverlay.addEventListener('click', (e) => {
            if (e.target === modalOverlay) {
                closeModal();
            }
        });
    }

    // Close on Escape Key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modalOverlay.classList.contains('active')) {
            closeModal();
        }
    });


    // -------------------------------------------------------------
    // B. CATEGORY FILTER SYSTEM (Action, RPG, Sci-Fi, Racing, etc.)
    // -------------------------------------------------------------
    const categoryItems = document.querySelectorAll('#category-filter-bar .fav-cat-item');
    const filterableCards = document.querySelectorAll('.fav-media-card');

    categoryItems.forEach(item => {
        item.addEventListener('click', () => {
            const filterVal = item.getAttribute('data-filter').toLowerCase();

            // Set active state on pill
            categoryItems.forEach(c => c.classList.remove('active'));
            item.classList.add('active');

            // Filter cards
            filterableCards.forEach(card => {
                const cardGenres = (card.getAttribute('data-genre') || '').toLowerCase();
                if (filterVal === 'all' || cardGenres.includes(filterVal)) {
                    card.classList.remove('fav-card-hidden');
                    card.classList.add('fav-card-fade-in');
                } else {
                    card.classList.add('fav-card-hidden');
                    card.classList.remove('fav-card-fade-in');
                }
            });
        });
    });


    // -------------------------------------------------------------
    // C. SIDEBAR NAVIGATION SMOOTH SCROLL & ACTIVE STATE
    // -------------------------------------------------------------
    const sidebarNavItems = document.querySelectorAll('.fav-nav-item[data-nav]');
    sidebarNavItems.forEach(item => {
        item.addEventListener('click', (e) => {
            const navTarget = item.getAttribute('data-nav');
            sidebarNavItems.forEach(i => i.classList.remove('active'));
            item.classList.add('active');

            if (navTarget === 'game') {
                const el = document.getElementById('game-section');
                if (el) el.scrollIntoView({ behavior: 'smooth' });
            } else if (navTarget === 'movie') {
                const el = document.getElementById('movie-section');
                if (el) el.scrollIntoView({ behavior: 'smooth' });
            } else if (navTarget === 'vehicle') {
                const el = document.getElementById('vehicle-section');
                if (el) el.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });


    // -------------------------------------------------------------
    // D. THEME SWITCHER TOGGLE
    // -------------------------------------------------------------
    const themeSwitcher = document.getElementById('fav-theme-switcher');
    if (themeSwitcher) {
        themeSwitcher.addEventListener('click', () => {
            const btns = themeSwitcher.querySelectorAll('.fav-toggle-btn');
            btns.forEach(b => b.classList.toggle('active'));
        });
    }
});
</script>

<?php
// โหลดส่วนท้ายปิดหน้าเว็บและเคลียร์สคริปต์
require_once 'footer.php';
?>