    </div> <!-- สิ้นสุด app-container -->

    <!-- Premium Footer & Contact Section -->
    <footer class="footer" id="footer-contact">
        <div class="footer-content">
            <div class="footer-logo">CYBER<span>PORTFOLIO</span></div>
            <div class="footer-contact-title">CONNECT WITH ME</div>
            
            <!-- โซเชียลมีเดียไอคอนเรืองแสงนีออน -->
            <div class="social-links">
                <a href="https://www.instagram.com/folk_di.rek/ " target="_blank" class="social-btn instagram" aria-label="Instagram">
                    <i class="fa-brands fa-instagram"></i>
                </a>
                <a href="https://facebook.com" target="_blank" class="social-btn facebook" aria-label="Facebook">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>
                <a href="https://github.com/Wiritpon-code" target="_blank" class="social-btn github" aria-label="GitHub">
                    <i class="fa-brands fa-github"></i>
                </a>
            </div>

            <div class="footer-copy">
                &copy; <?= date("Y") ?> CYBER CREATOR & CARD COLLECTION. ALL RIGHTS RESERVED.
            </div>
        </div>
    </footer>

    <!-- Global JavaScript Controls -->
    <script>
        // ==================== 1. LOADING SCREEN ====================
        window.addEventListener('load', () => {
            const loader = document.getElementById('loading-screen');
            if (loader) {
                // รอให้อลหม่านเรียบร้อยก่อนเฟด
                setTimeout(() => {
                    loader.classList.add('fade-out');
                }, 500);
            }
        });

        // ==================== 2. MOBILE NAVBAR TOGGLE ====================
        const navToggle = document.getElementById('navbar-toggle');
        const navLinks = document.getElementById('navbar-links');
        if (navToggle && navLinks) {
            navToggle.addEventListener('click', () => {
                navLinks.classList.toggle('active');
            });
        }

        // ==================== 3. CUSTOM CURSOR ====================
        const cursor = document.getElementById('custom-cursor');
        const cursorGlow = document.getElementById('custom-cursor-glow');
        
        let mouseX = 0, mouseY = 0;
        let glowX = 0, glowY = 0;
        let isMoving = false;

        document.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
            
            if (cursor) {
                cursor.style.left = mouseX + 'px';
                cursor.style.top = mouseY + 'px';
            }
            isMoving = true;
        });

        // Lerp effect สำหรับวงกลมเรืองแสงรอบนอก (Lagging follow)
        function animateCursorGlow() {
            glowX += (mouseX - glowX) * 0.15;
            glowY += (mouseY - glowY) * 0.15;

            if (cursorGlow) {
                cursorGlow.style.left = glowX + 'px';
                cursorGlow.style.top = glowY + 'px';
            }
            requestAnimationFrame(animateCursorGlow);
        }
        animateCursorGlow();

        // เอฟเฟกต์ย่อ/ขยายของเมาส์เวลาชี้ลิงก์หรือปุ่ม
        const interactiveElements = document.querySelectorAll('a, button, .keypad-btn, .trading-card, .drop-zone');
        interactiveElements.forEach(el => {
            el.addEventListener('mouseenter', () => {
                if (cursorGlow) {
                    cursorGlow.style.width = '60px';
                    cursorGlow.style.height = '60px';
                    cursorGlow.style.borderColor = 'var(--accent-primary)';
                    cursorGlow.style.boxShadow = '0 0 20px var(--accent-primary)';
                }
            });
            el.addEventListener('mouseleave', () => {
                if (cursorGlow) {
                    cursorGlow.style.width = '40px';
                    cursorGlow.style.height = '40px';
                    cursorGlow.style.borderColor = 'var(--accent-secondary)';
                    cursorGlow.style.boxShadow = '0 0 12px var(--neon-glow)';
                }
            });
        });

        // ==================== 4. LIGHTWEIGHT PARTICLE SYSTEM ====================
        const canvas = document.getElementById('particle-canvas');
        if (canvas) {
            const ctx = canvas.getContext('2d');
            let particles = [];
            const isDarkTheme = document.body.classList.contains('theme-dark');
            
            // ปรับขนาดแคนวาสตามจอ
            function resizeCanvas() {
                canvas.width = window.innerWidth;
                canvas.height = window.innerHeight;
            }
            window.addEventListener('resize', resizeCanvas);
            resizeCanvas();

            // สีของพาร์ทิเคิลตามธีม
            const particleColors = isDarkTheme 
                ? ['#84B3CE', '#16587B', '#F5EEDD', '#ffaa00'] // Rock Blue, Venice Blue, Merino, Gold highlight
                : ['rgba(255, 255, 255, 0.30)', 'rgba(180, 180, 180, 0.25)', 'rgba(120, 120, 120, 0.35)']; // Monochrome B&W

            class Particle {
                constructor() {
                    this.reset();
                }
                reset() {
                    this.x = Math.random() * canvas.width;
                    this.y = Math.random() * canvas.height;
                    this.size = Math.random() * 2.5 + 0.5;
                    this.speedX = Math.random() * 0.4 - 0.2;
                    this.speedY = Math.random() * 0.4 - 0.2;
                    this.color = particleColors[Math.floor(Math.random() * particleColors.length)];
                    this.alpha = Math.random() * 0.5 + 0.3;
                    this.fadeSpeed = Math.random() * 0.005 + 0.002;
                }
                update() {
                    this.x += this.speedX;
                    this.y += this.speedY;

                    // วิ่งทะลุขอบจอ
                    if (this.x < 0 || this.x > canvas.width || this.y < 0 || this.y > canvas.height) {
                        this.reset();
                    }
                }
                draw() {
                    ctx.save();
                    ctx.globalAlpha = this.alpha;
                    ctx.beginPath();
                    ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                    ctx.fillStyle = this.color;
                    ctx.shadowBlur = isDarkTheme ? 8 : 0;
                    ctx.shadowColor = this.color;
                    ctx.fill();
                    ctx.restore();
                }
            }

            // สร้างพาร์ทิเคิลเริ่มต้น
            const maxParticles = Math.min(60, Math.floor((canvas.width * canvas.height) / 25000));
            for (let i = 0; i < maxParticles; i++) {
                particles.push(new Particle());
            }

            function animateParticles() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                particles.forEach(p => {
                    p.update();
                    p.draw();
                });
                requestAnimationFrame(animateParticles);
            }
            animateParticles();
        }

        // ==================== 5. SCROLL REVEAL ANIMATION ====================
        const revealElements = document.querySelectorAll('.scroll-reveal');
        
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    // เมื่อแอนิเมทเสร็จสามารถหยุดตรวจจับเพื่อประหยัดหน่วยความจำได้
                    revealObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        revealElements.forEach(el => revealObserver.observe(el));
    </script>
</body>
</html>
<?php
// ปิดการเชื่อมต่อ SQL เพื่อความสะอาดของระบบ
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
?>
