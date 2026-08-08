<?php
// โหลดส่วนหัว เชื่อมต่อฐานข้อมูลและตั้งค่าเซสชัน
require_once 'header.php';

// ตรวจสอบการส่งรหัสลับระดับ 2
$error_msg = '';
if (isset($_POST['action']) && $_POST['action'] === 'login_secret') {
    $entered_code = isset($_POST['passcode']) ? trim($_POST['passcode']) : '';
    if ($entered_code === '1234') {
        $_SESSION['auth_secret'] = true;
        // หลีกเลี่ยงหน้าว่างประวัติบราวเซอร์ย้อนกลับ
        echo "<script>window.location.replace('secret.php');</script>";
        exit;
    } else {
        $error_msg = 'ACCESS DENIED: ENCRYPTED KEY CODE MISMATCH';
    }
}

// ตรวจสอบสถานะการปลดล็อกระบบลับ
$is_authenticated = isset($_SESSION['auth_secret']) && $_SESSION['auth_secret'] === true;
?>

<?php if (!$is_authenticated): ?>
    <!-- ==================== CLASSIFIED PORTAL (KEYPAD) ==================== -->
    <div class="security-portal-container">
        <div class="passcode-card cyber-panel" style="border-color: #ff3355; box-shadow: 0 10px 40px rgba(255, 51, 85, 0.2);">
            <div class="lock-icon" style="color: #ff3355;">
                <i class="fa-solid fa-radiation"></i>
            </div>
            <h2 style="font-family: var(--font-heading); font-size: 20px; font-weight: 800; letter-spacing: 2px; margin-bottom: 8px; color: #ff3355;">
                LEVEL 2 SECURITY BLOCK
            </h2>
            <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 20px;">
                ระบุรหัสถอดรหัสความลับระดับ 2 (4 หลัก) เพื่อสอดแนมไฟล์คลังส่วนตัว
            </p>

            <!-- แถบแสดงหลักรหัส -->
            <div class="passcode-display" id="passcode-display" style="border-color: #ff3355; color: #ff5573; text-shadow: 0 0 8px rgba(255, 51, 85, 0.5);">_ _ _ _</div>

            <!-- ฟอร์มส่งคีย์แพด -->
            <form id="keypad-form" method="post" action="secret.php">
                <input type="hidden" name="action" value="login_secret">
                <input type="hidden" name="passcode" id="passcode-input">
                
                <!-- แผงจิ้มคีย์แพด -->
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
                    <button type="button" class="keypad-btn action-enter" id="keypad-enter" style="color: #ff3355; border-color: rgba(255, 51, 85, 0.3);">ENTER</button>
                </div>
            </form>

            <!-- แสดงสถานะกรอกผิด/รอ -->
            <div class="passcode-msg <?= !empty($error_msg) ? 'error' : '' ?>" id="passcode-msg">
                <?= !empty($error_msg) ? htmlspecialchars($error_msg) : 'ESTABLISHING SECURE INTERLINK ARCHIVE...' ?>
            </div>
        </div>
    </div>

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
            const maxLen = 4; // ล็อกแบบ 4 หลักตามกำหนด

            function updateDisplay() {
                let maskStr = '';
                for (let i = 0; i < maxLen; i++) {
                    if (i < currentCode.length) {
                        maskStr += '* ';
                    } else {
                        maskStr += '_ ';
                    }
                }
                display.textContent = maskStr.trim();
                input.value = currentCode;
            }

            numButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    if (currentCode.length < maxLen) {
                        currentCode += btn.getAttribute('data-val');
                        updateDisplay();
                        msgBox.textContent = 'CHECKING CRYPTO MATRIX KEY...';
                        msgBox.className = 'passcode-msg';
                    }
                });
            });

            clearBtn.addEventListener('click', () => {
                currentCode = '';
                updateDisplay();
                msgBox.textContent = 'ESTABLISHING SECURE INTERLINK ARCHIVE...';
                msgBox.className = 'passcode-msg';
            });

            enterBtn.addEventListener('click', () => {
                if (currentCode.length === maxLen) {
                    form.submit();
                } else {
                    msgBox.textContent = 'ERROR: ENCRYPTION CODE MUST BE 4 DIGITS';
                    msgBox.className = 'passcode-msg error';
                }
            });
        });
    </script>

<?php else: ?>
    <!-- ==================== CLASSIFIED CARD COLLECTION ==================== -->
    <div class="collection-wrapper">
        <h2 class="section-title" style="color: #ff3355; text-shadow: 0 0 15px rgba(255, 51, 85, 0.4);">
            🔒 CLASSIFIED GALLERY
        </h2>
        
        <?php
        // ดึงเฉพาะข้อมูลการ์ดที่เป็นความลับ (is_secret = 1)
        $cards = [];
        $counts = [
            'All' => 0,
            'Gray' => 0,
            'Green' => 0,
            'Blue' => 0,
            'Purple' => 0,
            'Gold' => 0,
            'SSS' => 0
        ];

        $query = "SELECT * FROM cards WHERE is_secret = 1 ORDER BY id DESC";
        $result = $conn->query($query);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $cards[] = $row;
                $counts['All']++;
                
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

        <!-- แผงควบคุมดีไซน์ Classified ส้ม/แดงนีออน -->
        <div class="gallery-control-panel cyber-panel" style="border-color: rgba(255, 51, 85, 0.2);">
            <div class="search-box">
                <i class="fa-solid fa-mask"></i>
                <input type="text" id="gallery-search" placeholder="ค้นหาการ์ดลับเฉพาะตัว..." style="border-color: rgba(255, 51, 85, 0.25);">
            </div>

            <div class="filters-wrapper">
                <button class="filter-btn active" data-grade="all" style="border-color: rgba(255, 51, 85, 0.25);">ALL (<?= $counts['All'] ?>)</button>
                <button class="filter-btn" data-grade="gray">GRAY (<?= $counts['Gray'] ?>)</button>
                <button class="filter-btn" data-grade="green">GREEN (<?= $counts['Green'] ?>)</button>
                <button class="filter-btn" data-grade="blue">BLUE (<?= $counts['Blue'] ?>)</button>
                <button class="filter-btn" data-grade="purple">PURPLE (<?= $counts['Purple'] ?>)</button>
                <button class="filter-btn" data-grade="gold">GOLD (<?= $counts['Gold'] ?>)</button>
                <button class="filter-btn" data-grade="sss" style="border-color: #ff3355; color: #ff5573;">SSS (<?= $counts['SSS'] ?>)</button>
            </div>
        </div>

        <!-- รายการจัดเก็บคลาสการ์ดความลับ -->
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
                             data-date="<?= date('d M Y - H:i', strtotime($card['upload_date'])) ?>">
                            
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
                <!-- แสดงเมื่อไม่มีรูปการ์ดลับเลย -->
                <div class="cyber-panel" style="grid-column: 1 / -1; text-align: center; padding: 60px 20px; border-color: rgba(255,51,85,0.25);">
                    <i class="fa-solid fa-ghost" style="font-size: 40px; color: #ff3355; margin-bottom: 15px;"></i>
                    <p style="font-family: var(--font-heading); font-weight: 700; margin-bottom: 15px; color: #ff3355;">NO CLASSIFIED DATA</p>
                    <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 20px;">ห้องเก็บภาพความลับยังไม่มีรูปภาพการ์ดใดๆ บันทึกไว้เลย</p>
                    <a href="upload.php" class="btn-cyber btn-cyber-sec" style="width: auto;">UPLOAD PRIVATE CARD</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- PREMIUM MODAL OVERLAY (ป๊อปอัปความลับ) -->
    <div class="cyber-modal" id="card-modal">
        <div class="modal-card-wrapper cyber-panel" style="border-color: #ff3355;">
            <div class="modal-img-container">
                <img id="modal-img" src="" alt="Card Display">
            </div>
            
            <div class="modal-info-panel">
                <button class="modal-close-btn" id="modal-close" aria-label="Close Info">
                    <i class="fa-solid fa-xmark"></i>
                </button>
                <h3 class="modal-title" id="modal-title" style="color: #ff3355; text-shadow: 0 0 10px rgba(255, 51, 85, 0.3);">CARD_ARCHIVE_TITLE</h3>
                
                <div class="modal-grade">
                    <span class="card-hud-badge" id="modal-grade-badge">GRADE_LABEL</span>
                </div>
                
                <ul class="modal-meta-list">
                    <li class="modal-meta-item">
                        <span class="modal-meta-label">CARD SYSTEM ID</span>
                        <span class="modal-meta-value" id="modal-id">#0000</span>
                    </li>
                    <li class="modal-meta-item">
                        <span class="modal-meta-label">METADATA DATE</span>
                        <span class="modal-meta-value" id="modal-date">00/00/0000</span>
                    </li>
                    <li class="modal-meta-item">
                        <span class="modal-meta-label">VISUAL VIEWS</span>
                        <span class="modal-meta-value" id="modal-views">0 VIEWS</span>
                    </li>
                </ul>
                
                <div style="text-align: center; display: flex; flex-direction: column; gap: 10px;">
                    <button class="btn-cyber btn-cyber-sec" id="modal-close-btn" style="width: 100%;">
                        CLOSE ARCHIVE
                    </button>
                    <button class="btn-cyber" id="modal-delete-btn" style="width: 100%; border-color: #ff3355; color: #ff5573; box-shadow: 0 0 10px rgba(255, 51, 85, 0.15);">
                        <i class="fa-solid fa-trash-can"></i> DELETE CARD
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- สคริปต์ควบคุมการใช้งานภายในห้องลับ คล้ายคลังปกติแต่รองรับการลบแบบ AJAX -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            init3DTilt();
            initSearchAndFilters();
            initModalSystem();
        });

        // 1. หมุนการ์ด 3D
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

        // 2. ค้นหาและกรองเกรด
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

            if (searchInput) {
                searchInput.addEventListener('input', (e) => {
                    currentSearchTerm = e.target.value.toLowerCase().trim();
                    applyFilters();
                });
            }

            filterBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    filterBtns.forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');

                    currentGradeFilter = btn.getAttribute('data-grade');
                    applyFilters();
                });
            });
        }

        // 3. ป๊อปอัป Modal และ AJAX ลบการ์ดความลับ
        function initModalSystem() {
            const modal = document.getElementById('card-modal');
            const cards = document.querySelectorAll('.trading-card');
            const closeBtn = document.getElementById('modal-close');
            const closeBtn2 = document.getElementById('modal-close-btn');
            const deleteBtn = document.getElementById('modal-delete-btn');
            
            const modalImg = document.getElementById('modal-img');
            const modalTitle = document.getElementById('modal-title');
            const modalGrade = document.getElementById('modal-grade-badge');
            const modalId = document.getElementById('modal-id');
            const modalDate = document.getElementById('modal-date');
            const modalViews = document.getElementById('modal-views');

            let currentCardId = null;

            cards.forEach(card => {
                card.addEventListener('click', () => {
                    const id = card.getAttribute('data-id');
                    const title = card.getAttribute('data-title');
                    const img = card.getAttribute('data-image');
                    const grade = card.getAttribute('data-grade');
                    const date = card.getAttribute('data-date');
                    let views = parseInt(card.getAttribute('data-views'));

                    currentCardId = id;

                    modalImg.src = img;
                    modalTitle.textContent = title;
                    modalGrade.textContent = grade;
                    modalId.textContent = `#${id.padStart(4, '0')}`;
                    modalDate.textContent = date;
                    
                    const gradeClass = grade.toLowerCase().split(' ')[0];
                    modalGrade.className = `card-hud-badge bg-${gradeClass}`;
                    if (gradeClass.includes('sss')) {
                        modalGrade.className = 'card-hud-badge bg-sss';
                    }

                    modal.classList.add('active');
                    
                    // เรียกใช้งาน AJAX บวกยอดวิว
                    incrementViews(id, card, modalViews);
                });
            });

            const closeModal = () => {
                modal.classList.remove('active');
                currentCardId = null;
            };

            if (closeBtn) closeBtn.addEventListener('click', closeModal);
            if (closeBtn2) closeBtn2.addEventListener('click', closeModal);

            // ฟังก์ชันลบการ์ดความลับจากฐานข้อมูลและลบรูปในเครื่องจริง
            if (deleteBtn) {
                deleteBtn.addEventListener('click', () => {
                    if (!currentCardId) return;

                    if (confirm('คุณต้องการลบการ์ดลับใบนี้ออกอย่างถาวรใช่หรือไม่?\n(ไฟล์รูปภาพจริงในระบบจะถูกลบออกทันที)')) {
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
                            console.error('AJAX Secret Delete Error:', err);
                            alert('เกิดข้อผิดพลาดในการเชื่อมโยงสัญญาณลบข้อมูล');
                        });
                    }
                });
            }

            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeModal();
            });
        }

        // ฟังก์ชันบวกวิวความลับ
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
