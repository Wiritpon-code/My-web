<?php
// โหลดส่วนหัวซึ่งเชื่อมโยง db.php, session และสไตล์สากลเอาไว้
require_once 'header.php';
?>

<!-- PREMIUM ANIMATED BACKGROUND CANVAS -->
<div class="cyber-grid-bg">
    <canvas id="cyber-bg-canvas"></canvas>
</div>

<!-- 1. FULLSCREEN HERO SECTION -->
<section class="hero-section">
    <div class="hero-content">
        <div class="hero-subtitle">WELCOME TO DIGITAL ARCHIVE</div>
        <h1 class="hero-title">
            I AM A <br>
            <span id="typing-text">DEVELOPER</span><span class="typing-cursor" style="color: var(--accent-primary);">|</span>
        </h1>
        <p class="hero-desc">
            ยินดีต้อนรับสู่พื้นที่รวมผลงานการออกแบบเว็บสุดล้ำและคลังสะสมการ์ดซื้อขาย (Trading Card Collection) สไตล์ Cyberpunk นีออนผสานแสงไฟ RGB ค้นหาผลงาน สร้างสรรค์การ์ดเกรดสูงสุดของคุณเอง และเข้าร่วมเป็นส่วนหนึ่งของระบบเครือข่ายดิจิทัลแห่งอนาคต
        </p>

    </div>
</section>

<!-- 1.5 TACTICAL HIGHLIGHTS (4 features row matching the home page wireframe) -->
<section class="home-section scroll-reveal" style="margin-top: -30px; margin-bottom: 50px;">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px;">
        <div class="cyber-panel" style="text-align: center; padding: 25px 20px;">
            <i class="fa-solid fa-folder-open" style="font-size: 32px; color: var(--accent-secondary); margin-bottom: 12px;"></i>
            <h4 style="font-family: var(--font-heading); font-size: 14px; margin-bottom: 8px;">100+ DIGITAL ARCHIVES</h4>
            <p style="font-size: 12px; color: var(--text-muted);">คลังการ์ดสะสมในระบบและระบบจัดเก็บข้อมูลส่วนตัว</p>
        </div>
        <div class="cyber-panel" style="text-align: center; padding: 25px 20px;">
            <i class="fa-solid fa-circle-check" style="font-size: 32px; color: var(--accent-secondary); margin-bottom: 12px;"></i>
            <h4 style="font-family: var(--font-heading); font-size: 14px; margin-bottom: 8px;">S-RANK VERIFICATION</h4>
            <p style="font-size: 12px; color: var(--text-muted);">การตรวจสอบระดับและเกรดเอเยนต์อย่างแม่นยำ</p>
        </div>
        <div class="cyber-panel" style="text-align: center; padding: 25px 20px;">
            <i class="fa-solid fa-key" style="font-size: 32px; color: var(--accent-secondary); margin-bottom: 12px;"></i>
            <h4 style="font-family: var(--font-heading); font-size: 14px; margin-bottom: 8px;">CLASSIFIED ENCRYPTION</h4>
            <p style="font-size: 12px; color: var(--text-muted);">การรักษาความลับและการป้องกันรหัสถอดรหัสสองชั้น</p>
        </div>
        <div class="cyber-panel" style="text-align: center; padding: 25px 20px;">
            <i class="fa-solid fa-cube" style="font-size: 32px; color: var(--accent-secondary); margin-bottom: 12px;"></i>
            <h4 style="font-family: var(--font-heading); font-size: 14px; margin-bottom: 8px;">RGB HOVER RENDERING</h4>
            <p style="font-size: 12px; color: var(--text-muted);">ระบบจำลองการ์ดพรีเมียมแบบเรืองแสง RGB ล้ำยุค</p>
        </div>
    </div>
</section>

<!-- 2. OWNER INTRODUCTION & PROFILE -->
<section class="home-section scroll-reveal">
    <h2 class="section-title">THE ARCHITECT</h2>
    <div class="intro-grid">
        <!-- รูปโชว์โปรไฟล์พร้อมเฟรมลอยตัว -->
        <div class="profile-container">
            <div class="profile-frame">
                <div class="profile-img-wrap">
                    <img src="img/21a3277192e4d7ed43d740a3f02ed3c4.jpg" alt="">
                </div>
            </div>
        </div>
        
        <!-- ข้อมูลแนะนำตัว -->
        <div class="intro-info">
            <div class="cyber-panel">
                <h3>DEVELOPER</h3>
                <p>
                    สวัสดีครับ! ผมคือผู้พัฒนาและนักออกแบบสื่อดิจิทัลผู้หลงใหลในความงามสไตล์ Cyberpunk, Neon RGB และโครงสร้างดีไซน์ Glassmorphism หน้าเว็บนี้ถูกสร้างขึ้นมาเพื่อทำหน้าที่เป็นพอร์ตโฟลิโอเก็บข้อมูลทักษะและคลังเก็บรูปภาพการ์ดสะสมล้ำค่า
                </p>
                <p>
                    ในฝั่งหน้าหลักนี้ เพื่อความผ่อนคลาย สบายตา และมีโครงสร้างการจัดระบบที่อ่านง่าย เหมาะสำหรับการเจรจางานพิมพ์และนำเสนอประวัติการทำงานของคุณอย่างเป็นทางการ
                </p>
                
                <!-- การ์ดทักษะความสามารถ (Portfolio Showcase Widgets) -->
                <div class="cyber-badges">
                    <div class="cyber-badge"><span></span> FULL-STACK WEB</div>
                    <div class="cyber-badge"><span></span> UI/UX DESIGN</div>
                    <div class="cyber-badge"><span></span> CARD CROPPER</div>
                    <div class="cyber-badge"><span></span> NEON RENDERING</div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Scripts เฉพาะหน้าหลัก Home (พิมพ์ข้อความ + ออนิเมชั่นพื้นหลัง) -->
<script>
    document.addEventListener("DOMContentLoaded", () => {
        // ==================== 1. TYPING TEXT EFFECT ====================
        const typingText = document.getElementById('typing-text');
        const words = ["DEVELOPER", "CYBERPUNK DESIGNER", "CREATIVE ARCHITECT", "SYSTEM ENGINEER"];
        let wordIdx = 0;
        let charIdx = 0;
        let isDeleting = false;

        function typeEffect() {
            if (!typingText) return;
            const currentWord = words[wordIdx];
            if (isDeleting) {
                typingText.textContent = currentWord.substring(0, charIdx - 1);
                charIdx--;
            } else {
                typingText.textContent = currentWord.substring(0, charIdx + 1);
                charIdx++;
            }

            let speed = 120;
            if (isDeleting) speed /= 2;

            if (!isDeleting && charIdx === currentWord.length) {
                speed = 2000;
                isDeleting = true;
            } else if (isDeleting && charIdx === 0) {
                isDeleting = false;
                wordIdx = (wordIdx + 1) % words.length;
                speed = 500;
            }

            setTimeout(typeEffect, speed);
        }
        
        if (typingText) typeEffect();

        // ==================== 2. INTERACTIVE CANVAS NODE BACKGROUND ====================
        const canvas = document.getElementById('cyber-bg-canvas');
        if (canvas) {
            const ctx = canvas.getContext('2d');
            let particles = [];
            
            function resizeCanvas() {
                canvas.width = window.innerWidth;
                canvas.height = window.innerHeight;
            }
            resizeCanvas();
            window.addEventListener('resize', resizeCanvas);

            // Particle Class
            class Particle {
                constructor() {
                    this.x = Math.random() * canvas.width;
                    this.y = Math.random() * canvas.height;
                    this.vx = (Math.random() - 0.5) * 0.6;
                    this.vy = (Math.random() - 0.5) * 0.6;
                    this.size = Math.random() * 2.5 + 1.5;
                    this.color = Math.random() > 0.5 ? 'rgba(255, 255, 255, 0.35)' : 'rgba(180, 180, 180, 0.25)';
                }
                
                update() {
                    this.x += this.vx;
                    this.y += this.vy;
                    
                    if (this.x < 0 || this.x > canvas.width) this.vx *= -1;
                    if (this.y < 0 || this.y > canvas.height) this.vy *= -1;
                }
                
                draw() {
                    ctx.beginPath();
                    ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                    ctx.fillStyle = this.color;
                    ctx.fill();
                }
            }

            // Init particles
            const count = Math.min(Math.floor((canvas.width * canvas.height) / 15000), 75);
            for (let i = 0; i < count; i++) {
                particles.push(new Particle());
            }

            // Animation Loop
            function animate() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                
                // Draw lines connecting particles
                for (let i = 0; i < particles.length; i++) {
                    const p1 = particles[i];
                    p1.update();
                    p1.draw();
                    
                    for (let j = i + 1; j < particles.length; j++) {
                        const p2 = particles[j];
                        const dx = p1.x - p2.x;
                        const dy = p1.y - p2.y;
                        const dist = Math.sqrt(dx * dx + dy * dy);
                        
                        if (dist < 130) {
                            ctx.beginPath();
                            ctx.moveTo(p1.x, p1.y);
                            ctx.lineTo(p2.x, p2.y);
                            ctx.strokeStyle = `rgba(255, 255, 255, ${0.08 * (1 - dist / 130)})`;
                            ctx.lineWidth = 0.8;
                            ctx.stroke();
                        }
                    }
                }
                
                requestAnimationFrame(animate);
            }
            animate();
        }
    });
</script>

<?php
// โหลดส่วนท้ายปิดหน้าเว็บและเคลียร์สคริปต์
require_once 'footer.php';
?>