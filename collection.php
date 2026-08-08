<?php
// โหลดส่วนหัว เชื่อมต่อฐานข้อมูลและตั้งค่าเซสชัน
require_once 'header.php';

// ตรวจสอบการส่งรหัสผ่าน
$error_msg = '';
if (isset($_POST['action']) && $_POST['action'] === 'login') {
    $entered_code = isset($_POST['passcode']) ? trim($_POST['passcode']) : '';
    if ($entered_code === '48261793') {
        $_SESSION['auth_collection'] = true;
        // ป้องกันการยื่นฟอร์มซ้ำโดยรีไดเรค
        echo "<script>window.location.replace('collection.php');</script>";
        exit;
    } else {
        $error_msg = 'ACCESS DENIED: SECURITY DECRYPTION KEY MISMATCH';
    }
}

// ตรวจสอบสถานะการเข้าระบบ
$is_authenticated = isset($_SESSION['auth_collection']) && $_SESSION['auth_collection'] === true;
?>

<?php if (!$is_authenticated): ?>
    <!-- ==================== SECURITY ACCESS PORTAL (KEYPAD) ==================== -->
    <div class="security-portal-container">
        <div class="passcode-card cyber-panel">
            <div class="lock-icon">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <h2 style="font-family: var(--font-heading); font-size: 20px; font-weight: 800; letter-spacing: 1px; margin-bottom: 8px;">
                DATABASE LOCKED
            </h2>
            <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 20px;">
                ระบุรหัสความปลอดภัย 8 หลักเพื่อถอดรหัสเข้าชมฐานข้อมูลคลังการ์ด
            </p>

            <!-- กล่องแสดงตัวเลขที่ป้อน -->
            <div class="passcode-display" id="passcode-display">_ _ _ _ _ _ _ _</div>

            <!-- ฟอร์มป้อนรหัสแฝง -->
            <form id="keypad-form" method="post" action="collection.php">
                <input type="hidden" name="action" value="login">
                <input type="hidden" name="passcode" id="passcode-input">
                
                <!-- แผงปุ่มคีย์แพดไซไฟ -->
                <div class="keypad-grid">
                    <button type="button" class="keypad-btn num-btn" data-val="1">1</button>
                    <button type="button" class="keypad-btn num-btn" data-val="2">2</button>
                    <button type="button" class="keypad-btn num-btn" data-val="3">3</button>
                    <button type="button" class="keypad-btn num-btn" data-val="4">4</button>
                    <button type="button" class="keypad-btn num-btn" data-val="5">5</button>
                    <button type="button" class="keypad-btn num-btn" data-val="6">6</button>
                    <button type="button" class="keypad-btn num-btn" data-val="7">7</button>
                    <button type="button" class="keypad-btn num-btn" data-val="8">8</button>
                    <button type="button" class="keypad-btn num-btn" data-val="9">9</button>
                    <button type="button" class="keypad-btn action-clear" id="keypad-clear">CLEAR</button>
                    <button type="button" class="keypad-btn num-btn" data-val="0">0</button>
                    <button type="button" class="keypad-btn action-enter" id="keypad-enter">ENTER</button>
                </div>
            </form>

            <!-- ข้อความแสดงผลเตือน -->
            <div class="passcode-msg <?= !empty($error_msg) ? 'error' : '' ?>" id="passcode-msg">
                <?= !empty($error_msg) ? htmlspecialchars($error_msg) : 'WAITING FOR SECURITY DECRYPTION KEY...' ?>
            </div>
        </div>
    </div>

    <!-- สคริปต์ควบคุมคีย์แพดป้อนรหัสผ่าน -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const display = document.getElementById('passcode-display');
            const input = document.getElementById('passcode-input');
            const form = document.getElementById('keypad-form');
            const numButtons = document.querySelectorAll('.num-btn');
            const clearBtn = document.getElementById('keypad-clear');
            const enterBtn = document.getElementById('keypad-enter');
            const msgBox = document.getElementById('passcode-msg');

            let currentCode = '';
            const maxLen = 8;

            // ฟังก์ชันอัปเดตหน้าจอแผงคีย์แพด
            function updateDisplay() {
                let maskStr = '';
                for (let i = 0; i < maxLen; i++) {
                    if (i < currentCode.length) {
                        maskStr += '* '; // ซ่อนรหัสด้วยสัญลักษณ์ดอกจัน
                    } else {
                        maskStr += '_ ';
                    }
                }
                display.textContent = maskStr.trim();
                input.value = currentCode;
            }

            // จัดการเมื่อคลิกตัวเลข
            numButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    if (currentCode.length < maxLen) {
                        currentCode += btn.getAttribute('data-val');
                        updateDisplay();
                        
                        // ล้างข้อความปฏิเสธหากเริ่มพิมพ์ใหม่
                        msgBox.textContent = 'DECRYPTING CORRELATION KEY...';
                        msgBox.className = 'passcode-msg';
                    }
                });
            });

            // ล้างข้อมูลทั้งหมด
            clearBtn.addEventListener('click', () => {
                currentCode = '';
                updateDisplay();
                msgBox.textContent = 'WAITING FOR SECURITY DECRYPTION KEY...';
                msgBox.className = 'passcode-msg';
            });

            // ส่งข้อมูล
            enterBtn.addEventListener('click', () => {
                if (currentCode.length === maxLen) {
                    form.submit();
                } else {
                    msgBox.textContent = 'ERROR: CODE MUST BE 8 DIGITS';
                    msgBox.className = 'passcode-msg error';
                }
            });
        });
    </script>

<?php else: ?>
    <!-- ==================== CARD COLLECTION CONTENT ==================== -->
    <div class="collection-wrapper">
        <h2 class="section-title">CARD COLLECTION</h2>
        
        <?php
        // ดึงการ์ดสะสมทั้งหมดในระบบ
        $cards = [];
        $counts = [
            'All' => 0,
            'Gray' => 0,
            'Green' => 0,
            'Blue' => 0,
            'Purple' => 0,
            'Gold' => 0,
            'SSS' => 0 // เกรด SSS Rainbow RGB
        ];

        $query = "SELECT * FROM cards WHERE is_secret = 0 ORDER BY id DESC";
        $result = $conn->query($query);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $cards[] = $row;
                $counts['All']++;
                
                // คัดแยกเกรดเพื่อบวกยอดสะสม
                $grade_str = strtolower($row['grade']);
                if (strpos($grade_str, 'gray') !== false) $counts['Gray']++;
                elseif (strpos($grade_str, 'green') !== false) $counts['Green']++;
                elseif (strpos($grade_str, 'blue') !== false) $counts['Blue']++;
                elseif (strpos($grade_str, 'purple') !== false) $counts['Purple']++;
                elseif (strpos($grade_str, 'gold') !== false) $counts['Gold']++;
                elseif (strpos($grade_str, 'sss') !== false) $counts['SSS']++;
            }
        }
        ?>

        <!-- แผนผังแค็ตตาล็อก (Catalog Layout: Sidebar on Left, Grid on Right) -->
        <div class="catalog-layout">
            
            <!-- 1. Sidebar คอนโทรลฟิลเตอร์ทางซ้าย -->
            <aside class="catalog-sidebar">
                <!-- วิดเจ็ตค้นหา -->
                <div class="sidebar-widget cyber-panel">
                    <h4>Search Agent</h4>
                    <div class="search-box" style="max-width: 100%; min-width: auto; margin-bottom: 0;">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="gallery-search" placeholder="ค้นหาตามชื่อเอเยนต์..." style="padding: 12px 15px 12px 45px; font-size: 14px;">
                    </div>
                </div>
                
                <!-- วิดเจ็ตระดับการ์ด (Rarity Categories Checklist) -->
                <div class="sidebar-widget cyber-panel">
                    <h4>Agent Rank / Rarity</h4>
                    <div class="vertical-filters" id="grade-filters">
                        <button class="filter-btn active" data-grade="all">ALL AGENTS <span><?= $counts['All'] ?></span></button>
                        <button class="filter-btn" data-grade="gray">COMMON GRAY <span><?= $counts['Gray'] ?></span></button>
                        <button class="filter-btn" data-grade="green">UNCOMMON GREEN <span><?= $counts['Green'] ?></span></button>
                        <button class="filter-btn" data-grade="blue">RARE BLUE <span><?= $counts['Blue'] ?></span></button>
                        <button class="filter-btn" data-grade="purple">EPIC PURPLE <span><?= $counts['Purple'] ?></span></button>
                        <button class="filter-btn" data-grade="gold">LEGENDARY GOLD <span><?= $counts['Gold'] ?></span></button>
                        <button class="filter-btn" data-grade="sss">SSS RAINBOW <span><?= $counts['SSS'] ?></span></button>
                    </div>
                </div>

                <!-- วิดเจ็ตสถิติระบบ -->
                <div class="sidebar-widget cyber-panel" style="font-size: 12px; line-height: 1.8;">
                    <h4>System Stats</h4>
                    <div style="color: var(--text-muted);">
                        <div>🟢 Database Status: <span style="color: #00ff66; font-weight: bold;">ONLINE</span></div>
                        <div>📂 Total Records: <span style="font-weight: bold; color: var(--text-color);"><?= $counts['All'] ?> Agents</span></div>
                        <div>📊 Visual Engine: <span style="color: var(--accent-secondary); font-weight: bold;">ZZZ Core V1.6</span></div>
                    </div>
                </div>

                <!-- วิดเจ็ตปุ่มอัปโหลด -->
                <div class="sidebar-widget">
                    <a href="upload.php" class="btn-cyber" style="width: 100%; text-align: center; padding: 14px 20px;">
                        <i class="fa-solid fa-arrow-up-from-bracket"></i> UPLOAD CARD
                    </a>
                </div>
            </aside>
            
            <!-- 2. พื้นที่แสดงกริดผลลัพธ์ทางขวา -->
            <main class="catalog-main">
                <div class="card-grid" id="gallery-grid">
                    <?php if (count($cards) > 0): ?>
                        <?php 
                        foreach ($cards as $card): 
                            $grade_class = strtolower(explode(' ', $card['grade'])[0]);
                            if (strpos(strtolower($card['grade']), 'sss') !== false) {
                                $grade_class = 'sss';
                            }
                        ?>
                            <div class="card-container gallery-card" 
                                 data-title-match="<?= strtolower(htmlspecialchars($card['title'])) ?>"
                                 data-grade-match="<?= $grade_class ?>">
                                
                                <div class="trading-card grade-<?= $grade_class ?>" 
                                     data-id="<?= $card['id'] ?>"
                                     data-title="<?= htmlspecialchars($card['title']) ?>"
                                     data-image="<?= htmlspecialchars($card['image']) ?>"
                                     data-grade="<?= htmlspecialchars($card['grade']) ?>"
                                     data-views="<?= $card['views'] ?>"
                                     data-date="<?= date('d M Y - H:i', strtotime($card['upload_date'])) ?>"
                                     data-faction="<?= htmlspecialchars($card['faction'] ?? 'Yunkui Summit') ?>"
                                     data-reference="<?= htmlspecialchars($card['reference_id'] ?? 'Yixuan') ?>"
                                     data-birthday="<?= htmlspecialchars($card['birthday'] ?? '1/20') ?>"
                                     data-height="<?= htmlspecialchars($card['height'] ?? '5\' 4"') ?>"
                                     data-gender="<?= htmlspecialchars($card['gender'] ?? 'Female') ?>"
                                     data-attribute="<?= htmlspecialchars($card['attribute'] ?? 'Honed Edge') ?>"
                                     data-rank="<?= htmlspecialchars($card['rank_val'] ?? 'S') ?>">
                                    
                                    <div class="card-img-wrapper">
                                        <img src="<?= htmlspecialchars($card['image']) ?>" alt="<?= htmlspecialchars($card['title']) ?>" loading="lazy">
                                    </div>
                                    
                                    <div class="card-hud-info">
                                        <div class="card-hud-title"><?= htmlspecialchars($card['title']) ?></div>
                                        <div class="card-hud-footer">
                                            <span class="card-hud-badge bg-<?= $grade_class ?>"><?= htmlspecialchars($card['grade']) ?></span>
                                            <span class="card-hud-views">
                                                <i class="fa-regular fa-eye"></i> <span class="view-count-text"><?= $card['views'] ?></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- แสดงเมื่อไม่มีรูปการ์ดเลยในคลัง -->
                        <div class="cyber-panel" style="grid-column: 1 / -1; text-align: center; padding: 60px 20px;">
                            <i class="fa-solid fa-box-open" style="font-size: 40px; color: var(--accent-primary); margin-bottom: 15px;"></i>
                            <p style="font-family: var(--font-heading); font-weight: 700; margin-bottom: 15px;">EMPTY STORAGE</p>
                            <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 20px;">ยังไม่พบการ์ดใดๆ ในคลังจัดเก็บส่วนกลาง</p>
                            <a href="upload.php" class="btn-cyber" style="width: auto;">UPLOAD FIRST CARD</a>
                        </div>
                    <?php endif; ?>
                </div>
            </main>
            
        </div>
    </div>

    <!-- PREMIUM MODAL OVERLAY (รายละเอียดป๊อปอัป) -->
    <div class="cyber-modal" id="card-modal">
        <!-- The modal panel itself is styled as the horizontal ZZZ Agent Card -->
        <div class="zzz-agent-card" id="modal-card-container">
            
            <!-- Left vertical ZNZ strip -->
            <div class="zzz-left-strip">
                <div class="zzz-strip-badge"></div>
                <div class="zzz-strip-text">Z · N · Z</div>
                <div class="zzz-strip-sub">ZENLESS ZONE ZERO</div>
                <div class="zzz-strip-barcode">
                    <span></span><span></span><span></span><span></span><span></span>
                </div>
            </div>
            
            <!-- Main Card Content Area -->
            <div class="zzz-main-content">
                <!-- Close button on top-right -->
                <button class="modal-close-btn" id="modal-close" aria-label="Close Info">
                    <i class="fa-solid fa-xmark"></i>
                </button>
                
                <!-- Top Header Row -->
                <div class="zzz-header-row">
                    <span class="zzz-header-title">AGENT CARD</span>
                    <span class="zzz-header-decor">>>>>>>>>>>>></span>
                    <span class="zzz-header-serial" id="modal-serial">25123005</span>
                </div>
                
                <!-- Grid Layout: Left Stats Column & Right Artwork Column -->
                <div class="zzz-card-grid">
                    
                    <!-- Left Stats Column -->
                    <div class="zzz-stats-col">
                        <!-- Upper Box: Name & Faction -->
                        <div class="zzz-upper-box">
                            <div class="zzz-agent-name" id="modal-agent-name">Ye Shunguanguang</div>
                            <div class="zzz-stat-line">
                                <span class="lbl">FACTION  :</span>
                                <span class="val" id="modal-faction">Yunkui Summit</span>
                            </div>
                            <div class="zzz-stat-line">
                                <span class="lbl">REF ID   :</span>
                                <span class="val" id="modal-reference">Yixuan</span>
                            </div>
                            <div class="zzz-faction-icon">ZZZ</div>
                        </div>
                        
                        <!-- Binder Rings decoration -->
                        <div class="zzz-binder-rings">
                            <span></span><span></span><span></span>
                        </div>
                        
                        <!-- Lower Box: Tactical Attributes -->
                        <div class="zzz-lower-box">
                            <div class="zzz-stat-line">
                                <span class="lbl">BIRTHDAY</span>
                                <span class="val" id="modal-birthday">1/20</span>
                            </div>
                            <div class="zzz-stat-line">
                                <span class="lbl">HEIGHT</span>
                                <span class="val" id="modal-height">5' 4"</span>
                            </div>
                            <div class="zzz-stat-line">
                                <span class="lbl">GENDER</span>
                                <span class="val" id="modal-gender">Female</span>
                            </div>
                            <div class="zzz-stat-line">
                                <span class="lbl">ATTRIBUTE</span>
                                <span class="val" id="modal-attribute">Honed Edge</span>
                            </div>
                            <div class="zzz-stat-line">
                                <span class="lbl">RANK</span>
                                <span class="val" id="modal-rank">S RANK</span>
                            </div>
                            
                            <!-- Certified stamp -->
                            <div class="zzz-certified-stamp">■ CERTIFIED NETWORK ■</div>
                            
                            <!-- Mini IC chip deco -->
                            <div class="zzz-chip-deco"></div>
                        </div>
                    </div>
                    
                    <!-- Right Artwork Column -->
                    <div class="zzz-artwork-col">
                        <!-- Rarity glow frame wrapper -->
                        <div class="zzz-artwork-frame" id="modal-artwork-frame">
                            <img id="modal-img" src="" alt="Agent Artwork">
                        </div>
                        
                        <!-- Bottom Name Tag Banner -->
                        <div class="zzz-name-tag-banner" id="modal-name-tag-banner">
                            <div class="zzz-signature-overlay" id="modal-signature-overlay">Ye Shunguanguang</div>
                            <div class="zzz-name-text" id="modal-name-text">YE SHUNGUANG</div>
                        </div>
                    </div>
                    
                </div>
                
                <!-- Bottom Control Action Bar (Delete and Close options) -->
                <div class="zzz-action-bar">
                    <span class="zzz-views-label" id="modal-views">0 VIEWS</span>
                    <span class="zzz-date-label" id="modal-date">00/00/0000</span>
                    <div class="zzz-action-buttons">
                        <button class="btn-cyber btn-cyber-sec" id="modal-close-btn">
                            CLOSE
                        </button>
                        <button class="btn-cyber" id="modal-delete-btn" style="border-color: #ff3355; color: #ff5573; box-shadow: 0 0 10px rgba(255, 51, 85, 0.15); padding: 8px 18px; font-size: 11px;">
                            <i class="fa-solid fa-trash-can"></i> DELETE
                        </button>
                    </div>
                </div>
                
            </div>
        </div>
    </div>

    <!-- สคริปต์ควบคุมการประมวลผลระบบคลัง ค้นหา กรอง และเมาส์ขยับ 3D -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            init3DTilt();
            initSearchAndFilters();
            initModalSystem();
        });

        // ==================== 1. 3D HOVER CARD TILT EFFECT ====================
        function init3DTilt() {
            const cards = document.querySelectorAll('.trading-card');
            
            cards.forEach(card => {
                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    
                    const centerX = rect.width / 2;
                    const centerY = rect.height / 2;
                    
                    const rotateX = ((centerY - y) / centerY) * 15;
                    const rotateY = ((x - centerX) / centerX) * 15;
                    
                    card.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.03)`;
                });
                
                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'rotateX(0deg) rotateY(0deg) scale(1)';
                    card.style.transition = 'transform 0.5s ease';
                });
                
                card.addEventListener('mouseenter', () => {
                    card.style.transition = 'none';
                });
            });
        }

        // ==================== 2. REAL-TIME SEARCH & FILTER SYSTEM ====================
        function initSearchAndFilters() {
            const searchInput = document.getElementById('gallery-search');
            const filterBtns = document.querySelectorAll('.filter-btn');
            const galleryCards = document.querySelectorAll('.gallery-card');

            let currentSearchTerm = '';
            let currentGradeFilter = 'all';

            function applyFilters() {
                galleryCards.forEach(card => {
                    const title = card.getAttribute('data-title-match');
                    const grade = card.getAttribute('data-grade-match');

                    const matchesSearch = title.includes(currentSearchTerm);
                    const matchesGrade = (currentGradeFilter === 'all') || (grade === currentGradeFilter);

                    if (matchesSearch && matchesGrade) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            }

            // ค้นหาเรียลไทม์
            if (searchInput) {
                searchInput.addEventListener('input', (e) => {
                    currentSearchTerm = e.target.value.toLowerCase().trim();
                    applyFilters();
                });
            }

            // ปลุกฟังก์ชันกรอง
            filterBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    filterBtns.forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');

                    currentGradeFilter = btn.getAttribute('data-grade');
                    applyFilters();
                });
            });
        }

        // ==================== 3. MODAL DETAIL POPUP & AJAX VIEW ====================
        function initModalSystem() {
            const modal = document.getElementById('card-modal');
            const cards = document.querySelectorAll('.trading-card');
            const closeBtn = document.getElementById('modal-close');
            const closeBtn2 = document.getElementById('modal-close-btn');
            const deleteBtn = document.getElementById('modal-delete-btn');
            
            let currentCardId = null;

            cards.forEach(card => {
                card.addEventListener('click', () => {
                    const id = card.getAttribute('data-id');
                    const title = card.getAttribute('data-title');
                    const img = card.getAttribute('data-image');
                    const grade = card.getAttribute('data-grade');
                    const date = card.getAttribute('data-date');

                    // ดึงข้อมูลเอเยนต์เพิ่มเติมจาก data-attributes
                    const faction = card.getAttribute('data-faction') || 'Yunkui Summit';
                    const reference = card.getAttribute('data-reference') || 'Yixuan';
                    const birthday = card.getAttribute('data-birthday') || '1/20';
                    const height = card.getAttribute('data-height') || '5\' 4"';
                    const gender = card.getAttribute('data-gender') || 'Female';
                    const attribute = card.getAttribute('data-attribute') || 'Honed Edge';
                    const rank = card.getAttribute('data-rank') || 'S';

                    currentCardId = id;

                    // เติมข้อมูลลงโครงสร้าง ZZZ Agent Card
                    document.getElementById('modal-img').src = img;
                    document.getElementById('modal-agent-name').textContent = title;
                    document.getElementById('modal-name-text').textContent = title.toUpperCase();
                    document.getElementById('modal-signature-overlay').textContent = title;
                    
                    document.getElementById('modal-faction').textContent = faction;
                    document.getElementById('modal-reference').textContent = reference;
                    document.getElementById('modal-birthday').textContent = birthday;
                    document.getElementById('modal-height').textContent = height;
                    document.getElementById('modal-gender').textContent = gender;
                    document.getElementById('modal-attribute').textContent = attribute;
                    document.getElementById('modal-rank').textContent = rank + ' RANK';
                    
                    document.getElementById('modal-serial').textContent = '00' + (title.length * 77 + 25123005);
                    document.getElementById('modal-date').textContent = date;

                    // ปรับสีกรอบตามเกรด
                    const gradeClass = grade.toLowerCase().split(' ')[0];
                    const artworkFrame = document.getElementById('modal-artwork-frame');
                    const nameTagBanner = document.getElementById('modal-name-tag-banner');
                    
                    artworkFrame.className = `zzz-artwork-frame grade-${gradeClass}`;
                    nameTagBanner.className = `zzz-name-tag-banner grade-${gradeClass}`;

                    modal.classList.add('active');
                    
                    // เรียกใช้งาน AJAX บวกยอดวิวในระบบ
                    const modalViews = document.getElementById('modal-views');
                    incrementViews(id, card, modalViews);
                });
            });

            const closeModal = () => {
                modal.classList.remove('active');
                currentCardId = null;
            };

            if (closeBtn) closeBtn.addEventListener('click', closeModal);
            if (closeBtn2) closeBtn2.addEventListener('click', closeModal);

            // จัดการส่งคำร้องขอ AJAX ลบข้อมูลการ์ดหลังบ้าน
            if (deleteBtn) {
                deleteBtn.addEventListener('click', () => {
                    if (!currentCardId) return;

                    if (confirm('คุณต้องการลบการ์ดใบนี้ออกจากระบบอย่างถาวรใช่หรือไม่?\n(ไฟล์รูปภาพจริงในระบบจะถูกลบออกทันที)')) {
                        const formData = new FormData();
                        formData.append('id', currentCardId);

                        fetch('delete_card.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.status === 'success') {
                                alert(data.message);
                                closeModal();
                                
                                // ลบตัวการ์ดจากหน้าจอแบบไร้รอยต่อแอนิเมชัน
                                const cardElement = document.querySelector(`.trading-card[data-id="${currentCardId}"]`);
                                if (cardElement) {
                                    const cardContainer = cardElement.closest('.card-container');
                                    if (cardContainer) {
                                        cardContainer.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                                        cardContainer.style.opacity = '0';
                                        cardContainer.style.transform = 'scale(0.8)';
                                        setTimeout(() => {
                                            cardContainer.remove();
                                        }, 500);
                                    }
                                } else {
                                    window.location.reload();
                                }
                            } else {
                                alert('ไม่สามารถลบการ์ดได้: ' + data.message);
                            }
                        })
                        .catch(err => {
                            console.error('AJAX Card Delete Error:', err);
                            alert('เกิดข้อผิดพลาดในการเชื่อมโยงสัญญาณลบข้อมูล');
                        });
                    }
                });
            }

            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeModal();
            });
        }

        // ฟังก์ชัน AJAX ส่งข้อมูล
        function incrementViews(cardId, cardElement, modalViewsElement) {
            fetch(`increment_views.php?id=${cardId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        cardElement.setAttribute('data-views', data.new_views);
                        const viewSpan = cardElement.querySelector('.view-count-text');
                        if (viewSpan) viewSpan.textContent = data.new_views;
                        modalViewsElement.textContent = `${data.new_views} VIEWS`;
                    }
                })
                .catch(err => {
                    console.error("AJAX View Counter Error:", err);
                });
        }
    </script>
<?php endif; ?>

<?php
// โหลดส่วนท้ายปิดเซสชันและฐานข้อมูล
require_once 'footer.php';
?>
