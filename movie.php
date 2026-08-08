<?php
// โหลดส่วนหัวซึ่งเชื่อมโยง db.php, session และสไตล์สากลเอาไว้
require_once 'header.php';

// ข้อมูลคอลเลกชันภาพยนตร์สะสม (Movie Archive Collection)
$movies = [
    [
        'id' => 1,
        'title' => 'Oppenheimer',
        'genre' => 'sci-fi drama biography',
        'badge' => 'SCI-FI / DRAMA',
        'rating' => '8.9',
        'year' => '2023',
        'duration' => '3h 00m',
        'director' => 'Christopher Nolan',
        'cast' => 'Cillian Murphy, Emily Blunt, Matt Damon, Robert Downey Jr.',
        'desc' => 'เรื่องราวของ J. Robert Oppenheimer นักฟิสิกส์ทฤษฎีผู้เป็น "บิดาแห่งระเบิดปรมาณู" และการตัดสินใจครั้งประวัติศาสตร์ในโครงการ Manhattan Project ที่เปลี่ยนแปลงชะตากรรมของมนุษยชาติไปตลอดกาล',
        'image' => 'https://images.unsplash.com/photo-1534447677768-be436bb09401?auto=format&fit=crop&w=800&q=80',
        'backdrop' => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=1200&q=80'
    ],
    [
        'id' => 2,
        'title' => 'Dune: Part Two',
        'genre' => 'sci-fi adventure action',
        'badge' => 'SCI-FI / ADVENTURE',
        'rating' => '8.6',
        'year' => '2024',
        'duration' => '2h 46m',
        'director' => 'Denis Villeneuve',
        'cast' => 'Timothée Chalamet, Zendaya, Rebecca Ferguson, Javier Bardem',
        'desc' => 'การเดินทางในตำนานของ Paul Atreides ร่วมกับ Chani และชาว Fremen เพื่อล้างแค้นตระกูล Harkonnen ที่ทำลายครอบครัวของเขา และขัดขวางอนาคตอันเลวร้ายที่มีเพียงเขาเท่านั้นที่มองเห็น',
        'image' => 'https://images.unsplash.com/photo-1509198397868-475647b2a1e5?auto=format&fit=crop&w=800&q=80',
        'backdrop' => 'https://images.unsplash.com/photo-1509198397868-475647b2a1e5?auto=format&fit=crop&w=1200&q=80'
    ],
    [
        'id' => 3,
        'title' => 'Interstellar',
        'genre' => 'sci-fi drama',
        'badge' => 'SCI-FI / DRAMA',
        'rating' => '8.7',
        'year' => '2014',
        'duration' => '2h 49m',
        'director' => 'Christopher Nolan',
        'cast' => 'Matthew McConaughey, Anne Hathaway, Jessica Chastain',
        'desc' => 'เมื่อทรัพยากรบนโลกกำลังจะหมดลง ทีมนักสำรวจจึงต้องปฏิบัติภารกิจที่สำคัญที่สุดในประวัติศาสตร์มนุษยชาติ เดินทางข้ามรูหนอนในอวกาศเพื่อค้นหาดวงดาวใหม่ที่เหมาะสำหรับการดำรงชีวิต',
        'image' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=800&q=80',
        'backdrop' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=1200&q=80'
    ],
    [
        'id' => 4,
        'title' => 'Inception',
        'genre' => 'sci-fi action thriller',
        'badge' => 'SCI-FI / ACTION',
        'rating' => '8.8',
        'year' => '2010',
        'duration' => '2h 28m',
        'director' => 'Christopher Nolan',
        'cast' => 'Leonardo DiCaprio, Joseph Gordon-Levitt, Elliot Page, Tom Hardy',
        'desc' => 'Dom Cobb จารชนผู้เชี่ยวชาญการดึงความลับจากจิตใต้สำนึกขณะอยู่ในสภาวะฝัน ได้รับข้อเสนอสุดท้ายในการไถ่บาป ด้วยการปลูกฝังความคิด (Inception) ลงในจิตใจของเป้าหมาย',
        'image' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=800&q=80',
        'backdrop' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80'
    ],
    [
        'id' => 5,
        'title' => 'The Dark Knight',
        'genre' => 'action crime drama',
        'badge' => 'ACTION / CRIME',
        'rating' => '9.0',
        'year' => '2008',
        'duration' => '2h 32m',
        'director' => 'Christopher Nolan',
        'cast' => 'Christian Bale, Heath Ledger, Aaron Eckhart, Michael Caine',
        'desc' => 'แบทแมนต้องเผชิญกับการทดสอบทางศีลธรรมและจิตวิทยาครั้งยิ่งใหญ่ที่สุด เมื่อมหานครก๊อธแธมถูกคุกคามโดย Joker อาชญากรผู้บ้าคลั่งที่ต้องการสร้างความโกลาหลอย่างสมบูรณ์แบบ',
        'image' => 'https://images.unsplash.com/photo-1509198397868-475647b2a1e5?auto=format&fit=crop&w=800&q=80',
        'backdrop' => 'https://images.unsplash.com/photo-1509198397868-475647b2a1e5?auto=format&fit=crop&w=1200&q=80'
    ],
    [
        'id' => 6,
        'title' => 'Blade Runner 2049',
        'genre' => 'sci-fi mystery action',
        'badge' => 'CYBERPUNK / SCI-FI',
        'rating' => '8.0',
        'year' => '2017',
        'duration' => '2h 44m',
        'director' => 'Denis Villeneuve',
        'cast' => 'Ryan Gosling, Harrison Ford, Ana de Armas, Sylvia Hoeks',
        'desc' => 'เจ้าหน้าที่ K เบลดรันเนอร์แห่ง LAPD ได้ค้นพบความลับที่ถูกฝังไว้เนิ่นนาน ความลับที่อาจนำไปสู่ความโกลาหลของสังคม และนำเขาไปสู่การตามหา Rick Deckard ที่หายสาบสูญไป 30 ปี',
        'image' => 'https://images.unsplash.com/photo-1579373903781-fd5c0c30c4cd?auto=format&fit=crop&w=800&q=80',
        'backdrop' => 'https://images.unsplash.com/photo-1579373903781-fd5c0c30c4cd?auto=format&fit=crop&w=1200&q=80'
    ],
    [
        'id' => 7,
        'title' => 'Spider-Man: Across the Spider-Verse',
        'genre' => 'animation action sci-fi',
        'badge' => 'ANIMATION / ACTION',
        'rating' => '8.7',
        'year' => '2023',
        'duration' => '2h 20m',
        'director' => 'Joaquim Dos Santos, Kemp Powers',
        'cast' => 'Shameik Moore, Hailee Steinfeld, Oscar Isaac, Daniel Kaluuya',
        'desc' => 'Miles Morales ถูกส่งข้ามพหุภพ (Multiverse) ไปพบกับสไปเดอร์-พีเพิลคนอื่นๆ และต้องตัดสินใจเลือกสิ่งที่ถูกต้องเมื่อเผชิญหน้ากับภัยคุกคามระดัยบพหุภพครั้งใหญ่',
        'image' => 'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?auto=format&fit=crop&w=800&q=80',
        'backdrop' => 'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?auto=format&fit=crop&w=1200&q=80'
    ],
    [
        'id' => 8,
        'title' => 'Avengers: Endgame',
        'genre' => 'action sci-fi fantasy',
        'badge' => 'ACTION / SCI-FI',
        'rating' => '8.4',
        'year' => '2019',
        'duration' => '3h 02m',
        'director' => 'Anthony & Joe Russo',
        'cast' => 'Robert Downey Jr., Chris Evans, Mark Ruffalo, Chris Hemsworth',
        'desc' => 'หลังการล่มสลายของจักรวาลด้วยฝีมือของ Thanos เหล่าอเวนเจอร์สที่หลงเหลืออยู่ต้องรวมตัวกันอีกครั้งเป็นครั้งสุดท้าย เพื่อย้อนเวลาและแก้ไขสิ่งที่เกิดขึ้น',
        'image' => 'https://images.unsplash.com/photo-1534447677768-be436bb09401?auto=format&fit=crop&w=800&q=80',
        'backdrop' => 'https://images.unsplash.com/photo-1534447677768-be436bb09401?auto=format&fit=crop&w=1200&q=80'
    ],
    [
        'id' => 9,
        'title' => 'John Wick: Chapter 4',
        'genre' => 'action crime thriller',
        'badge' => 'ACTION / CRIME',
        'rating' => '7.7',
        'year' => '2023',
        'duration' => '2h 49m',
        'director' => 'Chad Stahelski',
        'cast' => 'Keanu Reeves, Donnie Yen, Bill Skarsgård, Laurence Fishburne',
        'desc' => 'John Wick ค้นพบหนทางในการเอาชนะ High Table เพื่อรับอิสรภาพของเขาคืน แต่ก่อนที่จะได้รับอิสรภาพ เขาต้องเผชิญหน้ากับศัตรูคนใหม่ที่มีพันธมิตรรอบโลก',
        'image' => 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?auto=format&fit=crop&w=800&q=80',
        'backdrop' => 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?auto=format&fit=crop&w=1200&q=80'
    ],
    [
        'id' => 10,
        'title' => 'Avatar: The Way of Water',
        'genre' => 'sci-fi adventure fantasy',
        'badge' => 'SCI-FI / FANTASY',
        'rating' => '7.6',
        'year' => '2022',
        'duration' => '3h 12m',
        'director' => 'James Cameron',
        'cast' => 'Sam Worthington, Zoe Saldaña, Sigourney Weaver, Kate Winslet',
        'desc' => 'Jake Sully และ Neytiri ต้องปกป้องครอบครัวของพวกเขาในดาวแพนดอร่า เดินทางสู่น่านน้ำท้องทะเลของชนเผ่า Metkayina และต่อสู้เพื่อความอยู่รอด',
        'image' => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=800&q=80',
        'backdrop' => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=1200&q=80'
    ],
    [
        'id' => 11,
        'title' => 'The Matrix',
        'genre' => 'sci-fi action',
        'badge' => 'CYBERPUNK / ACTION',
        'rating' => '8.7',
        'year' => '1999',
        'duration' => '2h 16m',
        'director' => 'Lana & Lilly Wachowski',
        'cast' => 'Keanu Reeves, Laurence Fishburne, Carrie-Anne Moss, Hugo Weaving',
        'desc' => 'Neo โปรแกรมเมอร์คอมพิวเตอร์ ได้ค้นพบความจริงอันน่าตกใจว่าโลกที่เขาอาศัยอยู่นั้นเป็นเพียงโปรแกรมจำลองเสมือนจริงที่ถูกควบคุมโดยปัญญาประดิษฐ์',
        'image' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=800&q=80',
        'backdrop' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=1200&q=80'
    ],
    [
        'id' => 12,
        'title' => 'Fight Club',
        'genre' => 'drama thriller',
        'badge' => 'DRAMA / THRILLER',
        'rating' => '8.8',
        'year' => '1999',
        'duration' => '2h 19m',
        'director' => 'David Fincher',
        'cast' => 'Brad Pitt, Edward Norton, Helena Bonham Carter',
        'desc' => 'พนักงานออฟฟิศผู้ทรมานจากโรคนอนไม่หลับ ได้พบกับ Tyler Durden เซลส์แมนสบู่ผู้แปลกประหลาด ทั้งสองร่วมกันก่อตั้ง "Fight Club" คลับลับสำหรับการต่อสู้ด้วยมือเปล่า',
        'image' => 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=800&q=80',
        'backdrop' => 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=1200&q=80'
    ]
];
?>

<!-- Link specific Favorite & Movie stylesheet -->
<link rel="stylesheet" href="Favorite-style.css?v=<?= time() ?>">

<div class="fav-app-body">
    <div class="favorite-dashboard" style="max-width: 1540px;">

        <!-- ==================== 1. SIDEBAR NAVIGATION ==================== -->
        <aside class="fav-sidebar">
            <div>
                <!-- Brand Logo Header -->
                <div class="fav-brand">
                    <div class="fav-brand-logo"><i class="fa-solid fa-clapperboard" style="font-size: 20px;"></i></div>
                    <div class="fav-brand-title">CINEMA</div>
                </div>

                <!-- Navigation List -->
                <ul class="fav-nav-menu">
                    <li class="fav-nav-item">
                        <a href="index.php"><i class="fa-solid fa-house"></i> <span>Home</span></a>
                    </li>
                    <li class="fav-nav-item">
                        <a href="favorite.php"><i class="fa-solid fa-star"></i> <span>Dashboard</span></a>
                    </li>
                    <li class="fav-nav-item active">
                        <a href="movie.php"><i class="fa-solid fa-film"></i> <span>Movie Archive</span></a>
                    </li>
                    <li class="fav-nav-item">
                        <a href="collection.php"><i class="fa-solid fa-gem"></i> <span>Collection</span></a>
                    </li>
                    <li class="fav-nav-item">
                        <a href="favorite.php#vehicle-section"><i class="fa-solid fa-car"></i> <span>Vehicle</span></a>
                    </li>
                    <li class="fav-nav-item">
                        <a href="index.php#architect"><i class="fa-solid fa-user"></i> <span>Profile</span></a>
                    </li>
                </ul>
            </div>

            <!-- Sidebar Bottom Info -->
            <div class="fav-sidebar-bottom">
                <div style="font-size: 12px; color: var(--fav-text-muted); padding: 0 10px; line-height: 1.6;">
                    <div><i class="fa-solid fa-film" style="color: var(--fav-red);"></i> Total Movies: <strong><?= count($movies) ?></strong></div>
                    <div><i class="fa-solid fa-circle-check" style="color: #00ff66;"></i> Engine: <strong>4K Cinema Core</strong></div>
                </div>
            </div>
        </aside>


        <!-- ==================== 2. MAIN MOVIE ARCHIVE CONTENT ==================== -->
        <main class="fav-main-content">

            <!-- 2.1 FEATURED MOVIE SPOTLIGHT BANNER -->
            <div class="fav-hero-banner movie-spotlight-banner fav-interactive-card"
                 style="height: 320px; background-image: url('<?= $movies[0]['backdrop'] ?>');"
                 data-type="<?= $movies[0]['badge'] ?>"
                 data-genre="<?= $movies[0]['genre'] ?>"
                 data-title="<?= htmlspecialchars($movies[0]['title']) ?>"
                 data-rating="<?= $movies[0]['rating'] ?>"
                 data-year="<?= $movies[0]['year'] ?>"
                 data-duration="<?= $movies[0]['duration'] ?>"
                 data-director="<?= htmlspecialchars($movies[0]['director']) ?>"
                 data-cast="<?= htmlspecialchars($movies[0]['cast']) ?>"
                 data-desc="<?= htmlspecialchars($movies[0]['desc']) ?>"
                 data-image="<?= $movies[0]['backdrop'] ?>">
                <div class="fav-hero-content" style="max-width: 580px;">
                    <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(229, 9, 20, 0.25); border: 1px solid rgba(229, 9, 20, 0.6); padding: 5px 14px; border-radius: 20px; font-size: 11px; font-weight: 700; color: #ff3b44; text-transform: uppercase; margin-bottom: 12px;">
                        <i class="fa-solid fa-fire"></i> FEATURED MOVIE SPOTLIGHT
                    </div>
                    <h1 class="fav-hero-title" style="font-size: 40px; margin-bottom: 10px;">
                        <?= htmlspecialchars($movies[0]['title']) ?>
                    </h1>
                    <p class="fav-hero-desc" style="font-size: 14px; margin-bottom: 22px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                        <?= htmlspecialchars($movies[0]['desc']) ?>
                    </p>
                    <div style="display: flex; gap: 14px;">
                        <button class="btn-fav-red open-detail-btn">
                            <i class="fa-solid fa-play"></i> Watch Details & Trailer
                        </button>
                        <button class="btn-fav-outline open-detail-btn">
                            <i class="fa-solid fa-circle-info"></i> More Info
                        </button>
                    </div>
                </div>
            </div>

            <!-- 2.2 LIVE SEARCH & CATEGORY FILTER BAR -->
            <div class="fav-categories-card" style="padding: 16px 24px;">
                <div style="display: flex; justify-content: space-between; align-items: center; gap: 20px; flex-wrap: wrap;">
                    
                    <!-- Search Input Box -->
                    <div style="position: relative; flex: 1; min-width: 260px;">
                        <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--fav-text-muted); font-size: 15px;"></i>
                        <input type="text" id="movie-search-input" placeholder="ค้นหาภาพยนตร์, นักแสดง, หรือผู้กำกับ..." 
                               style="width: 100%; padding: 12px 16px 12px 46px; background: rgba(0, 0, 0, 0.4); border: 1px solid var(--fav-border); border-radius: 30px; color: #fff; font-size: 14px; outline: none; transition: border-color 0.25s ease;">
                    </div>

                    <!-- Category Pills Filter -->
                    <div class="fav-categories-list" id="movie-genre-filter" style="margin-top: 0;">
                        <div class="fav-cat-item active" data-genre-filter="all">
                            <div class="fav-cat-icon" style="width: 36px; height: 36px; font-size: 13px;"><i class="fa-solid fa-film"></i></div>
                            <span class="fav-cat-name" style="font-size: 11px;">ALL</span>
                        </div>
                        <div class="fav-cat-item" data-genre-filter="sci-fi">
                            <div class="fav-cat-icon" style="width: 36px; height: 36px; font-size: 13px;"><i class="fa-solid fa-rocket"></i></div>
                            <span class="fav-cat-name" style="font-size: 11px;">SCI-FI</span>
                        </div>
                        <div class="fav-cat-item" data-genre-filter="action">
                            <div class="fav-cat-icon" style="width: 36px; height: 36px; font-size: 13px;"><i class="fa-solid fa-bolt"></i></div>
                            <span class="fav-cat-name" style="font-size: 11px;">ACTION</span>
                        </div>
                        <div class="fav-cat-item" data-genre-filter="drama">
                            <div class="fav-cat-icon" style="width: 36px; height: 36px; font-size: 13px;"><i class="fa-solid fa-masks-theater"></i></div>
                            <span class="fav-cat-name" style="font-size: 11px;">DRAMA</span>
                        </div>
                        <div class="fav-cat-item" data-genre-filter="crime">
                            <div class="fav-cat-icon" style="width: 36px; height: 36px; font-size: 13px;"><i class="fa-solid fa-user-ninja"></i></div>
                            <span class="fav-cat-name" style="font-size: 11px;">CRIME</span>
                        </div>
                        <div class="fav-cat-item" data-genre-filter="animation">
                            <div class="fav-cat-icon" style="width: 36px; height: 36px; font-size: 13px;"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
                            <span class="fav-cat-name" style="font-size: 11px;">ANIMATION</span>
                        </div>
                    </div>

                </div>
            </div>

            <!-- 2.3 MOVIE GRID COLLECTION -->
            <div style="margin-top: 10px;">
                <div class="fav-section-header">
                    <h3>MOVIE COLLECTION (<span id="movie-count-text"><?= count($movies) ?></span> ITEMS)</h3>
                </div>

                <div class="fav-media-grid" id="movie-cards-grid" style="grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px;">
                    <?php foreach ($movies as $movie): ?>
                        <div class="fav-media-card fav-interactive-card movie-card-item" 
                             data-genre="<?= $movie['genre'] ?>"
                             data-search-match="<?= strtolower($movie['title'] . ' ' . $movie['director'] . ' ' . $movie['cast'] . ' ' . $movie['badge']) ?>"
                             data-type="<?= $movie['badge'] ?>"
                             data-title="<?= htmlspecialchars($movie['title']) ?>"
                             data-rating="<?= $movie['rating'] ?>"
                             data-year="<?= $movie['year'] ?>"
                             data-duration="<?= $movie['duration'] ?>"
                             data-director="<?= htmlspecialchars($movie['director']) ?>"
                             data-cast="<?= htmlspecialchars($movie['cast']) ?>"
                             data-desc="<?= htmlspecialchars($movie['desc']) ?>"
                             data-image="<?= $movie['image'] ?>">
                            
                            <div class="fav-media-thumb" style="aspect-ratio: 2 / 3; height: 280px;">
                                <img src="<?= $movie['image'] ?>" alt="<?= htmlspecialchars($movie['title']) ?>" loading="lazy">
                                <div style="position: absolute; top: 10px; right: 10px; background: rgba(0, 0, 0, 0.75); backdrop-filter: blur(6px); border: 1px solid rgba(255, 184, 0, 0.4); padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 700; color: #ffb800;">
                                    <i class="fa-solid fa-star"></i> <?= $movie['rating'] ?>
                                </div>
                            </div>
                            
                            <div class="fav-media-info" style="padding: 14px;">
                                <div style="font-size: 10px; font-weight: 700; color: var(--fav-red); text-transform: uppercase; margin-bottom: 4px; letter-spacing: 0.5px;">
                                    <?= $movie['badge'] ?>
                                </div>
                                <div class="fav-media-title" style="font-size: 15px; font-weight: 700; margin-bottom: 6px;">
                                    <?= htmlspecialchars($movie['title']) ?>
                                </div>
                                <div class="fav-media-meta" style="justify-content: space-between; font-size: 12px;">
                                    <span><i class="fa-regular fa-calendar"></i> <?= $movie['year'] ?></span>
                                    <span><i class="fa-regular fa-clock"></i> <?= $movie['duration'] ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Empty State Message -->
                <div id="movie-empty-state" class="fav-card-hidden" style="text-align: center; padding: 60px 20px; background: var(--fav-card-bg); border-radius: var(--fav-radius-lg); border: 1px solid var(--fav-border); margin-top: 20px;">
                    <i class="fa-solid fa-film" style="font-size: 40px; color: var(--fav-red); margin-bottom: 15px;"></i>
                    <h3 style="font-family: var(--fav-font-heading); margin-bottom: 10px;">NO MOVIES FOUND</h3>
                    <p style="color: var(--fav-text-sub); font-size: 14px;">ไม่พบภาพยนตร์ที่ตรงกับคำค้นหาของคุณ กรุณาลองค้นหาด้วยคำอื่น</p>
                </div>
            </div>

        </main>

    </div>
</div>


<!-- ==================== 3. DETAIL MODAL POPUP (3D UNPACKING ANIMATION) ==================== -->
<div class="fav-modal-overlay" id="movie-detail-modal">
    <div class="fav-modal-card">
        <!-- Close Button -->
        <button class="fav-modal-close" id="movie-modal-close-btn" aria-label="Close Modal">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <!-- Banner Header Image -->
        <div class="fav-modal-header">
            <img id="movie-modal-img" src="" alt="Movie Poster">
        </div>

        <!-- Detail Body Info -->
        <div class="fav-modal-body">
            <div class="fav-modal-badges">
                <span class="fav-modal-badge red" id="movie-modal-type">MOVIE</span>
                <span class="fav-modal-badge gold" id="movie-modal-rating-badge">⭐ 8.9</span>
            </div>

            <h2 class="fav-modal-title" id="movie-modal-title">Movie Title</h2>
            
            <div style="font-size: 12px; color: var(--fav-text-sub); margin-bottom: 14px; line-height: 1.6;">
                <div><strong style="color: #fff;">DIRECTOR:</strong> <span id="movie-modal-director">-</span></div>
                <div><strong style="color: #fff;">CAST:</strong> <span id="movie-modal-cast">-</span></div>
            </div>

            <p class="fav-modal-desc" id="movie-modal-desc">Detailed information description goes here...</p>

            <!-- Key Specs Stats -->
            <div class="fav-modal-stats">
                <div class="fav-stat-box">
                    <div class="label">IMDb RATING</div>
                    <div class="val" id="movie-modal-rating">⭐ 8.9</div>
                </div>
                <div class="fav-stat-box">
                    <div class="label">RELEASE YEAR</div>
                    <div class="val" id="movie-modal-year">2023</div>
                </div>
                <div class="fav-stat-box">
                    <div class="label">RUNTIME</div>
                    <div class="val" id="movie-modal-duration">3h 00m</div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="fav-modal-actions">
                <button class="btn-fav-red" id="movie-modal-play-btn">
                    <i class="fa-solid fa-play"></i> WATCH TRAILER / PLAY
                </button>
                <button class="btn-fav-outline" id="movie-modal-like-btn">
                    <i class="fa-solid fa-heart"></i> ADD TO FAVORITES
                </button>
            </div>
        </div>
    </div>
</div>


<!-- ==================== 4. JAVASCRIPT CONTROLLERS ==================== -->
<script>
document.addEventListener("DOMContentLoaded", () => {
    // -------------------------------------------------------------
    // A. DETAIL MODAL POPUP & 3D CARD UNPACKING
    // -------------------------------------------------------------
    const modalOverlay = document.getElementById('movie-detail-modal');
    const modalCloseBtn = document.getElementById('movie-modal-close-btn');
    const modalImg = document.getElementById('movie-modal-img');
    const modalType = document.getElementById('movie-modal-type');
    const modalTitle = document.getElementById('movie-modal-title');
    const modalDesc = document.getElementById('movie-modal-desc');
    const modalRating = document.getElementById('movie-modal-rating');
    const modalRatingBadge = document.getElementById('movie-modal-rating-badge');
    const modalYear = document.getElementById('movie-modal-year');
    const modalDuration = document.getElementById('movie-modal-duration');
    const modalDirector = document.getElementById('movie-modal-director');
    const modalCast = document.getElementById('movie-modal-cast');

    function openMovieModal(data) {
        if (!modalOverlay) return;
        modalImg.src = data.image || '';
        modalType.textContent = data.type || 'MOVIE';
        modalTitle.textContent = data.title || 'Untitled';
        modalDesc.textContent = data.desc || 'No description available.';
        modalRating.innerHTML = `<i class="fa-solid fa-star"></i> ${data.rating || '8.0'}`;
        modalRatingBadge.innerHTML = `<i class="fa-solid fa-star"></i> ${data.rating || '8.0'}`;
        modalYear.textContent = data.year || '2024';
        modalDuration.textContent = data.duration || '2h 30m';
        modalDirector.textContent = data.director || '-';
        modalCast.textContent = data.cast || '-';

        modalOverlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeMovieModal() {
        if (!modalOverlay) return;
        modalOverlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    // Attach click listeners to all movie cards
    const movieCards = document.querySelectorAll('.fav-interactive-card');
    movieCards.forEach(card => {
        card.addEventListener('click', () => {
            const data = {
                type: card.getAttribute('data-type'),
                title: card.getAttribute('data-title'),
                rating: card.getAttribute('data-rating'),
                year: card.getAttribute('data-year'),
                duration: card.getAttribute('data-duration'),
                director: card.getAttribute('data-director'),
                cast: card.getAttribute('data-cast'),
                desc: card.getAttribute('data-desc'),
                image: card.getAttribute('data-image')
            };
            openMovieModal(data);
        });
    });

    // Close on Close Button click
    if (modalCloseBtn) {
        modalCloseBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            closeMovieModal();
        });
    }

    // Close on Overlay Backdrop Click (กดที่พื้นหลังเพื่อปิด)
    if (modalOverlay) {
        modalOverlay.addEventListener('click', (e) => {
            if (e.target === modalOverlay) {
                closeMovieModal();
            }
        });
    }

    // Close on Escape Key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modalOverlay.classList.contains('active')) {
            closeMovieModal();
        }
    });


    // -------------------------------------------------------------
    // B. REAL-TIME SEARCH & GENRE FILTER SYSTEM
    // -------------------------------------------------------------
    const searchInput = document.getElementById('movie-search-input');
    const genreFilterItems = document.querySelectorAll('#movie-genre-filter .fav-cat-item');
    const movieGridCards = document.querySelectorAll('.movie-card-item');
    const emptyState = document.getElementById('movie-empty-state');
    const movieCountText = document.getElementById('movie-count-text');

    let currentGenreFilter = 'all';
    let currentSearchQuery = '';

    function filterMovies() {
        let visibleCount = 0;

        movieGridCards.forEach(card => {
            const genres = (card.getAttribute('data-genre') || '').toLowerCase();
            const searchData = (card.getAttribute('data-search-match') || '').toLowerCase();

            const matchesGenre = (currentGenreFilter === 'all' || genres.includes(currentGenreFilter));
            const matchesSearch = (currentSearchQuery === '' || searchData.includes(currentSearchQuery));

            if (matchesGenre && matchesSearch) {
                card.classList.remove('fav-card-hidden');
                card.classList.add('fav-card-fade-in');
                visibleCount++;
            } else {
                card.classList.add('fav-card-hidden');
                card.classList.remove('fav-card-fade-in');
            }
        });

        // Update count text & empty state
        if (movieCountText) movieCountText.textContent = visibleCount;

        if (emptyState) {
            if (visibleCount === 0) {
                emptyState.classList.remove('fav-card-hidden');
            } else {
                emptyState.classList.add('fav-card-hidden');
            }
        }
    }

    // Handle Live Search Input
    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            currentSearchQuery = e.target.value.trim().toLowerCase();
            filterMovies();
        });
    }

    // Handle Genre Filter Click
    genreFilterItems.forEach(item => {
        item.addEventListener('click', () => {
            currentGenreFilter = item.getAttribute('data-genre-filter').toLowerCase();

            genreFilterItems.forEach(i => i.classList.remove('active'));
            item.classList.add('active');

            filterMovies();
        });
    });
});
</script>

<?php
// โหลดส่วนท้ายปิดหน้าเว็บและเคลียร์สคริปต์
require_once 'footer.php';
?>
