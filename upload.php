<?php
// ตรวจสอบว่าเป็นคำร้องขออัปโหลดการ์ดผ่าน AJAX (POST) หรือไม่
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    require_once 'db.php'; // โหลดเฉพาะระบบฐานข้อมูล ไม่โหลดหน้าเว็บ HTML
    
    $response = ['status' => 'error', 'message' => 'เกิดข้อผิดพลาดในการประมวลผล'];
    
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $grade = isset($_POST['grade']) ? trim($_POST['grade']) : '';
    $is_secret = isset($_POST['is_secret']) ? intval($_POST['is_secret']) : 0;
    
    if (empty($title) || empty($grade)) {
        $response['message'] = 'กรุณากรอกชื่อการ์ดและเลือกระดับการ์ดให้ครบถ้วน';
        echo json_encode($response);
        exit;
    }
    
    // ตรวจสอบการส่งรูปภาพการ์ดสำเร็จรูป (Merged Blob)
    if (isset($_FILES['card_image']) && $_FILES['card_image']['error'] === UPLOAD_ERR_OK) {
        // สร้างโฟลเดอร์เก็บไฟล์หากยังไม่มี
        $upload_dir = 'uploads/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_extension = 'png'; // บังคับเซฟเป็น PNG เพื่อรักษาความโปร่งใสและคุณภาพ
        $new_filename = 'card_' . uniqid() . '_' . time() . '.' . $file_extension;
        $dest_path = $upload_dir . $new_filename;
        
        // ย้ายไฟล์รูปการ์ดไปยังปลายทาง
        if (move_uploaded_file($_FILES['card_image']['tmp_name'], $dest_path)) {
            // บันทึกข้อมูลลง MySQL
            $stmt = $conn->prepare("INSERT INTO cards (title, image, grade, views, is_secret) VALUES (?, ?, ?, 0, ?)");
            if ($stmt) {
                $stmt->bind_param("sssi", $title, $dest_path, $grade, $is_secret);
                if ($stmt->execute()) {
                    $response = [
                        'status' => 'success',
                        'message' => 'สร้างการ์ดและอัปโหลดเข้าคลังสะสมเรียบร้อยแล้ว!'
                    ];
                } else {
                    $response['message'] = 'ไม่สามารถบันทึกข้อมูลเข้าฐานข้อมูลได้: ' . $stmt->error;
                }
                $stmt->close();
            } else {
                $response['message'] = 'ระบบฐานข้อมูลขัดข้อง: ' . $conn->error;
            }
        } else {
            $response['message'] = 'ไม่สามารถย้ายไฟล์ภาพไปยังไดเรกทอรีจัดเก็บได้';
        }
    } else {
        $response['message'] = 'ไม่พบรูปภาพการ์ดหรือไฟล์การ์ดเกิดข้อผิดพลาด';
    }
    
    echo json_encode($response);
    exit;
}

// หากไม่ใช่คำร้องขอแบบ POST (เป็นการเข้าหน้าเว็บแบบปกติ) ค่อยโหลดเทมเพลตส่วนหัวของหน้าเว็บ
require_once 'header.php';
?>

<!-- ==================== UPLOAD CARD PAGE LAYOUT ==================== -->
<div class="upload-wrapper theme-dark">
    <h2 class="section-title">CREATOR HUB</h2>
    <p style="text-align: center; color: var(--text-muted); margin-top: -30px; margin-bottom: 50px;">
        ออกแบบและสร้างสรรค์การ์ดสะสมไซเบอร์ของคุณด้วยระบบวิเคราะห์สัดส่วนอัตโนมัติ
    </p>

    <div class="upload-grid">
        <!-- 1. ฝั่งซ้าย: ฟอร์มตั้งค่าข้อมูลการ์ด -->
        <div class="upload-form-panel cyber-panel">
            <h3 style="font-family: var(--font-heading); font-size: 18px; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 10px;">
                CARD SPECIFICATION
            </h3>
            
            <form id="upload-card-form" enctype="multipart/form-data">
                <!-- ตั้งชื่อการ์ด -->
                <div class="form-group">
                    <label for="card-title">CARD TITLE (ชื่อการ์ด)</label>
                    <input type="text" id="card-title" class="form-control" placeholder="ระบุชื่อการ์ดสะสม..." required maxlength="30">
                </div>

                <!-- เลือกระดับเกรด -->
                <div class="form-group">
                    <label for="card-grade">CARD GRADE (ระดับการ์ด)</label>
                    <select id="card-grade" class="form-control" required>
                        <option value="Common Gray">COMMON GRAY (ทั่วไป)</option>
                        <option value="Uncommon Green">UNCOMMON GREEN (พิเศษ)</option>
                        <option value="Rare Blue">RARE BLUE (หายาก)</option>
                        <option value="Epic Purple">EPIC PURPLE (มหากาพย์)</option>
                        <option value="Legendary Gold">LEGENDARY GOLD (ตำนาน)</option>
                        <option value="SSS Rainbow RGB">SSS RAINBOW RGB (มายาหลากสี)</option>
                    </select>
                </div>

                <!-- ตั้งค่าเป็นรูปส่วนตัว (Classified 18+) -->
                <div class="form-group" style="flex-direction: row; align-items: center; gap: 10px; margin-top: 10px;">
                    <input type="checkbox" id="card-secret" style="width: 18px; height: 18px; cursor: pointer; accent-color: var(--accent-primary);">
                    <label for="card-secret" style="cursor: pointer; margin-bottom: 0; color: #ff5573; font-family: var(--font-heading); font-size: 13px; font-weight: 700; letter-spacing: 1px;">
                        <i class="fa-solid fa-user-shield"></i> CLASSIFIED ARTWORK (การ์ดลับส่วนตัว 18+)
                    </label>
                </div>

                <!-- พื้นที่เลือก/ลากวางรูปภาพอาร์ตเวิร์ก -->
                <div class="form-group" style="margin-top: 10px;">
                    <label>ARTWORK UPLOAD (อัปโหลดรูปภาพ)</label>
                    <div class="drop-zone" id="drop-zone">
                        <div class="drop-zone-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                        <div class="drop-zone-text">คลิกเพื่อเลือกไฟล์ หรือลากรูปภาพมาวางที่นี่</div>
                        <div style="font-size: 11px; color: var(--text-muted); margin-top: 8px;">(รองรับไฟล์ PNG, JPG, WEBP)</div>
                        <input type="file" id="artwork-file" accept="image/*" style="display: none;" required>
                    </div>
                </div>

                <!-- ปุ่มควบคุมการส่งระบบ -->
                <button type="submit" class="btn-cyber" id="submit-btn" style="margin-top: 15px; width: 100%;">
                    <i class="fa-solid fa-microchip"></i> INITIALIZE & UPLOAD CARD
                </button>
            </form>

            <!-- แถบประมวลผลความคืบหน้าการโหลด (Progress Bar) -->
            <div class="upload-progress-container" id="progress-container">
                <div class="progress-label-wrap">
                    <span style="color: var(--accent-secondary);">UPLOADING TO CYBER GRID...</span>
                    <span id="progress-percent">0%</span>
                </div>
                <div class="progress-bar-bg">
                    <div class="progress-bar-fill" id="progress-bar"></div>
                </div>
            </div>

            <!-- ข้อความตอบกลับของระบบ -->
            <div id="upload-status-msg" style="font-size: 14px; text-align: center; font-weight: 600; min-height: 20px; transition: var(--transition-fast);"></div>
        </div>

        <!-- 2. ฝั่งขวา: พรีวิว Canvas การ์ดจริง -->
        <div class="preview-panel">
            <div class="preview-title">LIVE HOLOGRAM PREVIEW</div>
            
            <!-- ตัวควบคุมจัดตำแหน่งรูป -->
            <div id="canvas-controls" style="display:none; background: rgba(0,0,0,0.4); border: 1px solid rgba(0,240,255,0.15); border-radius: 10px; padding: 12px 16px; margin-bottom: 10px;">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                    <i class="fa-solid fa-magnifying-glass-plus" style="color: var(--accent-secondary); font-size: 13px; width: 18px;"></i>
                    <label style="font-size: 11px; color: var(--text-muted); letter-spacing: 1px; text-transform: uppercase; white-space: nowrap;">ZOOM</label>
                    <input type="range" id="zoom-slider" min="50" max="300" value="100"
                        style="flex: 1; accent-color: var(--accent-secondary); cursor: pointer;">
                    <span id="zoom-label" style="font-size: 11px; color: var(--accent-secondary); min-width: 36px; text-align: right;">100%</span>
                </div>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-hand" style="color: var(--accent-primary); font-size: 12px;"></i>
                    <span style="font-size: 11px; color: var(--text-muted);">ลากรูปใน Canvas เพื่อจัดตำแหน่ง</span>
                    <button type="button" id="reset-pos-btn"
                        style="margin-left: auto; font-size: 11px; background: transparent; border: 1px solid rgba(0,240,255,0.3); color: var(--accent-secondary); padding: 3px 10px; border-radius: 5px; cursor: pointer; letter-spacing: 1px;">
                        RESET
                    </button>
                </div>
            </div>

            <div class="canvas-wrapper">
                <!-- แคนวาสจำลองขนาดจริง 800x1000 (cursor: grab เมื่อมีรูป) -->
                <canvas id="preview-canvas" width="800" height="1000"></canvas>
                
                <!-- ข้อความแนะนำกรณีไม่ได้เลือกไฟล์ภาพ -->
                <div class="canvas-placeholder" id="canvas-placeholder">
                    <i class="fa-solid fa-qrcode"></i>
                    <p style="font-family: var(--font-heading); font-size: 13px; font-weight: 700; text-transform: uppercase; margin-bottom: 8px;">
                        NO ARTWORK DETECTED
                    </p>
                    <p style="font-size: 12px;">อัปโหลดรูปภาพฝั่งซ้ายเพื่อจำลองการ์ดโฮโลแกรมสามมิติ</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- สคริปต์ควบคุมการพรีวิว Canvas ตัด 4:5 และส่งไฟล์อัปโหลดหลังบ้านด้วย AJAX -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const canvas = document.getElementById('preview-canvas');
        const ctx = canvas.getContext('2d');
        const placeholder = document.getElementById('canvas-placeholder');
        
        const cardTitleInput = document.getElementById('card-title');
        const cardGradeSelect = document.getElementById('card-grade');
        const fileInput = document.getElementById('artwork-file');
        const dropZone = document.getElementById('drop-zone');
        const form = document.getElementById('upload-card-form');
        const submitBtn = document.getElementById('submit-btn');
        
        const progressContainer = document.getElementById('progress-container');
        const progressBar = document.getElementById('progress-bar');
        const progressPercent = document.getElementById('progress-percent');
        const statusMsg = document.getElementById('upload-status-msg');

        let userImage = null;

        // ตัวแปรควบคุมตำแหน่งรูป
        let offsetX = 0, offsetY = 0;
        let zoomScale = 1.0;
        let isDragging = false;
        let lastMouseX = 0, lastMouseY = 0;

        // Elements ควบคุม
        const canvasControls = document.getElementById('canvas-controls');
        const zoomSlider = document.getElementById('zoom-slider');
        const zoomLabel = document.getElementById('zoom-label');
        const resetPosBtn = document.getElementById('reset-pos-btn');
        
        // 1. โหลดไฟล์กรอบการ์ด frame.png ไว้ล่วงหน้า
        const frameImg = new Image();
        frameImg.src = 'frame.png';
        frameImg.onload = () => {
            if (userImage) renderCard();
        };

        // 2. ควบคุมพื้นที่ Drag & Drop (Zone อัปโหลด)
        dropZone.addEventListener('click', () => fileInput.click());
        
        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.classList.add('dragover');
        });
        
        ['dragleave', 'drop'].forEach(event => {
            dropZone.addEventListener(event, () => dropZone.classList.remove('dragover'));
        });
        
        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            if (e.dataTransfer.files.length > 0) {
                fileInput.files = e.dataTransfer.files;
                handleFileSelect(e.dataTransfer.files[0]);
            }
        });

        fileInput.addEventListener('change', () => {
            if (fileInput.files.length > 0) {
                handleFileSelect(fileInput.files[0]);
            }
        });

        // จัดการและแปลงรูปภาพ
        function handleFileSelect(file) {
            const reader = new FileReader();
            reader.onload = (e) => {
                userImage = new Image();
                userImage.onload = () => {
                    // รีเซ็ตตำแหน่งเมื่อเลือกไฟล์ใหม่
                    offsetX = 0; offsetY = 0;
                    zoomScale = 1.0;
                    zoomSlider.value = 100;
                    zoomLabel.textContent = '100%';
                    placeholder.style.display = 'none';
                    canvasControls.style.display = 'block';
                    canvas.style.cursor = 'grab';
                    renderCard();
                };
                userImage.src = e.target.result;
            };
            reader.readAsDataURL(file);
            dropZone.querySelector('.drop-zone-text').innerHTML = `📄 <strong>${file.name}</strong>`;
        }

        // ==================== Zoom Slider ====================
        zoomSlider.addEventListener('input', () => {
            zoomScale = parseInt(zoomSlider.value) / 100;
            zoomLabel.textContent = zoomSlider.value + '%';
            if (userImage) renderCard();
        });

        // ==================== Reset Position ====================
        resetPosBtn.addEventListener('click', () => {
            offsetX = 0; offsetY = 0;
            zoomScale = 1.0;
            zoomSlider.value = 100;
            zoomLabel.textContent = '100%';
            if (userImage) renderCard();
        });

        // ==================== Canvas Drag to Pan ====================
        canvas.addEventListener('mousedown', (e) => {
            if (!userImage) return;
            isDragging = true;
            // คำนวณ scale จาก canvas CSS vs actual size
            const rect = canvas.getBoundingClientRect();
            const scaleRatio = canvas.width / rect.width;
            lastMouseX = e.clientX * scaleRatio;
            lastMouseY = e.clientY * scaleRatio;
            canvas.style.cursor = 'grabbing';
        });

        canvas.addEventListener('mousemove', (e) => {
            if (!isDragging || !userImage) return;
            const rect = canvas.getBoundingClientRect();
            const scaleRatio = canvas.width / rect.width;
            const mouseX = e.clientX * scaleRatio;
            const mouseY = e.clientY * scaleRatio;
            offsetX += mouseX - lastMouseX;
            offsetY += mouseY - lastMouseY;
            lastMouseX = mouseX;
            lastMouseY = mouseY;
            renderCard();
        });

        ['mouseup', 'mouseleave'].forEach(ev => {
            canvas.addEventListener(ev, () => {
                isDragging = false;
                if (userImage) canvas.style.cursor = 'grab';
            });
        });

        // Touch support สำหรับ Mobile
        canvas.addEventListener('touchstart', (e) => {
            if (!userImage) return;
            e.preventDefault();
            const touch = e.touches[0];
            const rect = canvas.getBoundingClientRect();
            const scaleRatio = canvas.width / rect.width;
            isDragging = true;
            lastMouseX = touch.clientX * scaleRatio;
            lastMouseY = touch.clientY * scaleRatio;
        }, { passive: false });

        canvas.addEventListener('touchmove', (e) => {
            if (!isDragging || !userImage) return;
            e.preventDefault();
            const touch = e.touches[0];
            const rect = canvas.getBoundingClientRect();
            const scaleRatio = canvas.width / rect.width;
            const mouseX = touch.clientX * scaleRatio;
            const mouseY = touch.clientY * scaleRatio;
            offsetX += mouseX - lastMouseX;
            offsetY += mouseY - lastMouseY;
            lastMouseX = mouseX;
            lastMouseY = mouseY;
            renderCard();
        }, { passive: false });

        canvas.addEventListener('touchend', () => { isDragging = false; });

        // คอยอัปเดตข้อมูลพรีวิวเมื่อผู้ใช้พิมพ์หรือเปลี่ยนเกรด
        cardTitleInput.addEventListener('input', () => { if (userImage) renderCard(); });
        cardGradeSelect.addEventListener('change', () => { if (userImage) renderCard(); });

        // ==================== 3. การวาดเรนเดอร์ภาพการ์ดลงแคนวาส ====================
        function renderCard() {
            if (!userImage) return;

            // ก. เคลียร์แคนวาสเป็นพื้นดำ
            ctx.fillStyle = '#050508';
            ctx.fillRect(0, 0, canvas.width, canvas.height);

            // ข. คำนวณขนาดรูป zoom+fit แล้วเอา offset จากการลาก
            const targetW = 800;
            const targetH = 1000;

            // หาขนาด fit ที่เต็มพื้นที่ canvas ก่อน (cover mode)
            const imgRatio = userImage.width / userImage.height;
            const canvasRatio = targetW / targetH;

            let baseW, baseH;
            if (imgRatio > canvasRatio) {
                // รูปกว้างกว่า — fit ตามความสูง
                baseH = targetH;
                baseW = baseH * imgRatio;
            } else {
                // รูปสูงกว่า — fit ตามความกว้าง
                baseW = targetW;
                baseH = baseW / imgRatio;
            }

            // คูณ zoom scale
            const drawW = baseW * zoomScale;
            const drawH = baseH * zoomScale;

            // จุดเริ่มต้นกลาง canvas + offset ที่ผู้ใช้ลาก
            const drawX = (targetW - drawW) / 2 + offsetX;
            const drawY = (targetH - drawH) / 2 + offsetY;
            
            // วาดรูปภาพอาร์ตเวิร์กตามตำแหน่งที่ผู้ใช้กำหนด
            ctx.drawImage(userImage, drawX, drawY, drawW, drawH);

            // ค. โหลดกรอบรูป ซ้อนทับพร้อมตัดช่องใสตรงกลาง (40px margin, bottom 160px)
            if (frameImg.complete) {
                const tempCanvas = document.createElement('canvas');
                tempCanvas.width = 800;
                tempCanvas.height = 1000;
                const tempCtx = tempCanvas.getContext('2d');
                
                tempCtx.drawImage(frameImg, 0, 0, 800, 1000);
                // ตัดช่องสี่เหลี่ยมด้านในของกรอบรูปออกให้โปร่งใส: x=40, y=40, w=720, h=800
                tempCtx.clearRect(40, 40, 720, 800);
                
                ctx.drawImage(tempCanvas, 0, 0);
            }

            // ง. วาดขอบแสงเรืองแสงนีออน (Grade Borders & Glows)
            const grade = cardGradeSelect.value;
            let badgeColor = '#8e9aaf';
            let borderColor = '#8e9aaf';
            let glowColor = 'rgba(142, 154, 175, 0.4)';
            let isSSS = false;

            if (grade.includes('Green')) {
                badgeColor = '#00ff66';
                borderColor = '#00ff66';
                glowColor = 'rgba(0, 255, 102, 0.5)';
            } else if (grade.includes('Blue')) {
                badgeColor = '#00f0ff';
                borderColor = '#00f0ff';
                glowColor = 'rgba(0, 240, 255, 0.6)';
            } else if (grade.includes('Purple')) {
                badgeColor = '#bd00ff';
                borderColor = '#bd00ff';
                glowColor = 'rgba(189, 0, 255, 0.6)';
            } else if (grade.includes('Gold')) {
                badgeColor = '#ffaa00';
                borderColor = '#ffaa00';
                glowColor = 'rgba(255, 170, 0, 0.7)';
            } else if (grade.includes('SSS')) {
                isSSS = true;
                // สร้าง Gradient สีรุ้งสำหรับ SSS Rainbow RGB
                const rainbowGrad = ctx.createLinearGradient(40, 40, 760, 840);
                rainbowGrad.addColorStop(0, '#ff007f');
                rainbowGrad.addColorStop(0.2, '#00f0ff');
                rainbowGrad.addColorStop(0.4, '#00ff66');
                rainbowGrad.addColorStop(0.6, '#ffb703');
                rainbowGrad.addColorStop(0.8, '#bd00ff');
                rainbowGrad.addColorStop(1, '#ff007f');
                
                borderColor = rainbowGrad;
                badgeColor = '#ff007f';
                glowColor = 'rgba(255, 0, 127, 0.75)';
            }

            // วาดขอบแสงนีออนตรงขอบกรอบรูปด้านใน (x=40, y=40, w=720, h=800)
            ctx.save();
            ctx.strokeStyle = borderColor;
            ctx.lineWidth = 4;
            ctx.shadowColor = glowColor;
            ctx.shadowBlur = 18;
            ctx.strokeRect(40, 40, 720, 800);
            ctx.restore();

            // จ. พิมพ์ชื่อการ์ดลงด้านล่าง (Center aligned)
            const titleText = cardTitleInput.value.trim().toUpperCase() || 'CARD SPECIMEN';
            ctx.save();
            ctx.textAlign = 'center';
            ctx.fillStyle = '#ffffff';
            ctx.font = 'bold 30px "Orbitron", "Kanit"';
            ctx.fillText(titleText, 400, 905);
            ctx.restore();

            // ฉ. วาดป้ายแคปซูลเกรดการ์ด (Grade Badge Capsule)
            ctx.save();
            ctx.beginPath();
            // วาดป้ายแคปซูลมนที่พิกเซล x=280, y=930, w=240, h=36, รัศมีมุม=10
            ctx.roundRect(280, 930, 240, 36, [10]);
            
            if (isSSS) {
                const badgeGrad = ctx.createLinearGradient(280, 930, 520, 930);
                badgeGrad.addColorStop(0, '#ff007f');
                badgeGrad.addColorStop(0.5, '#bd00ff');
                badgeGrad.addColorStop(1, '#00f0ff');
                ctx.fillStyle = badgeGrad;
                ctx.shadowColor = 'rgba(255, 0, 127, 0.5)';
                ctx.shadowBlur = 10;
            } else {
                ctx.fillStyle = badgeColor;
            }
            ctx.fill();
            ctx.restore();

            // ช. พิมพ์ระดับเกรดการ์ดลงในแคปซูล
            ctx.save();
            ctx.textAlign = 'center';
            ctx.fillStyle = '#ffffff';
            ctx.font = 'bold 15px "Orbitron", "Kanit"';
            ctx.fillText(grade.toUpperCase(), 400, 954);
            ctx.restore();
        }

        // ==================== 4. อัปโหลดผ่าน AJAX พร้อม Progress Bar ====================
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            
            if (!userImage) {
                statusMsg.textContent = 'กรุณาทำการเลือกรูปภาพอาร์ตเวิร์กก่อนสร้างการ์ด';
                statusMsg.style.color = '#ff3355';
                return;
            }

            submitBtn.disabled = true;
            statusMsg.textContent = 'กำลังประมวลผลสัญญาณการ์ดโฮโลแกรม...';
            statusMsg.style.color = 'var(--text-color)';
            
            // ดึงข้อมูลรูปภาพจาก Canvas เป็น Blob แบบดิบ
            canvas.toBlob((blob) => {
                if (!blob) {
                    statusMsg.textContent = 'เกิดข้อผิดพลาดในการรวมภาพจาก Canvas';
                    statusMsg.style.color = '#ff3355';
                    submitBtn.disabled = false;
                    return;
                }

                // รวบรวมข้อมูลจัดทำแบบฟอร์ม
                const formData = new FormData();
                formData.append('title', cardTitleInput.value.trim());
                formData.append('grade', cardGradeSelect.value);
                const isSecret = document.getElementById('card-secret').checked ? 1 : 0;
                formData.append('is_secret', isSecret);
                formData.append('card_image', blob, 'final_card.png');

                // เริ่มกระบวนการส่งแบบ AJAX ผ่าน XMLHttpRequest เพื่อเอา Progress Bar
                const xhr = new XMLHttpRequest();
                xhr.open('POST', 'upload.php', true);
                
                progressContainer.style.display = 'block';
                
                // ติดตามความคืบหน้าการส่งสัญญาณไฟล์
                xhr.upload.addEventListener('progress', (event) => {
                    if (event.lengthComputable) {
                        const percent = Math.round((event.loaded / event.total) * 100);
                        progressBar.style.width = percent + '%';
                        progressPercent.textContent = percent + '%';
                        
                        if (percent === 100) {
                            statusMsg.textContent = 'บันทึกข้อมูลเข้าสู่กริดเครือข่ายฐานข้อมูล...';
                        }
                    }
                });

                // การตอบรับเมื่อเสร็จงาน
                xhr.onreadystatechange = () => {
                    if (xhr.readyState === XMLHttpRequest.DONE) {
                        submitBtn.disabled = false;
                        progressContainer.style.display = 'none';
                        progressBar.style.width = '0%';
                        progressPercent.textContent = '0%';

                        try {
                            const response = JSON.parse(xhr.responseText);
                            if (response.status === 'success') {
                                statusMsg.innerHTML = `<i class="fa-solid fa-circle-check"></i> ${response.message}`;
                                statusMsg.style.color = '#00ff66';
                                
                                // ล้างฟอร์ม
                                form.reset();
                                dropZone.querySelector('.drop-zone-text').textContent = 'คลิกเพื่อเลือกไฟล์ หรือลากรูปภาพมาวางที่นี่';
                                userImage = null;
                                placeholder.style.display = 'flex';
                                ctx.clearRect(0, 0, canvas.width, canvas.height);
                                
                                // รีไดเรคไปยังคลังสะสมหลังสร้างการ์ดสำเร็จใน 1.5 วินาที
                                setTimeout(() => {
                                    window.location.replace('collection.php');
                                }, 1500);
                            } else {
                                statusMsg.textContent = `ข้อผิดพลาด: ${response.message}`;
                                statusMsg.style.color = '#ff3355';
                            }
                        } catch (error) {
                            statusMsg.textContent = 'เกิดข้อผิดพลาดในการแปลความหมายคำตอบจากเซิร์ฟเวอร์';
                            statusMsg.style.color = '#ff3355';
                            console.error(xhr.responseText);
                        }
                    }
                };

                xhr.send(formData);
            }, 'image/png');
        });
    });
</script>

<?php
// โหลดส่วนท้าย
require_once 'footer.php';
?>