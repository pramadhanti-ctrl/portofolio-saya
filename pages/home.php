<style>
/* ============================================================
   HOME PAGE STYLES - DENGAN JARAK PINGGIR
   ============================================================ */

/* HERO SECTION - 3 KOLOM DENGAN PADDING */
.hero {
    padding-top: 10px;
    padding-bottom: 40px;
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 30px;
    align-items: center;
    width: 100%;
    min-height: calc(100vh - 120px);
    padding-left: 20px;
    padding-right: 20px;
    max-width: 1200px;
    margin: 0 auto;
}

/* KONTEN KIRI - TEKS */
.hero-left {
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding-right: 10px;
}

.badge-title {
    background: rgba(108, 92, 231, 0.08);
    color: #6C5CE7;
    padding: 5px 14px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    display: inline-block;
    margin-bottom: 12px;
    width: fit-content;
}

.hero-left h1 {
    font-size: 36px;
    font-weight: 800;
    line-height: 1.15;
    color: #0F172A;
    margin-bottom: 12px;
    letter-spacing: -1px;
}

.hero-left h1 span {
    background: linear-gradient(135deg, #EC4899, #6C5CE7, #4A9DFF);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.hero-left p {
    color: #64748B;
    font-size: 14px;
    line-height: 1.7;
    margin-bottom: 20px;
    max-width: 400px;
}

.hero-buttons {
    display: flex;
    gap: 12px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}

.btn-primary {
    background: linear-gradient(135deg, #6C5CE7, #4A9DFF);
    color: white;
    padding: 10px 24px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 4px 15px rgba(108, 92, 231, 0.2);
    transition: transform 0.3s, box-shadow 0.3s;
    border: none;
    cursor: pointer;
    text-decoration: none;
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(108, 92, 231, 0.3);
}

.btn-secondary {
    background: white;
    color: #1E1E2F;
    padding: 10px 24px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
    border: 1px solid #E2E8F0;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s;
    cursor: pointer;
    text-decoration: none;
}

.btn-secondary:hover {
    border-color: #6C5CE7;
    color: #6C5CE7;
    transform: translateY(-3px);
}

.trusted-by {
    margin-top: 5px;
}

.trusted-by p {
    font-size: 11px;
    color: #94A3B8;
    margin-bottom: 6px;
    font-weight: 500;
}

.brand-logos {
    display: flex;
    gap: 16px;
    color: #94A3B8;
    font-size: 13px;
    font-weight: 600;
    flex-wrap: wrap;
}

.brand-logos span {
    display: flex;
    align-items: center;
    gap: 5px;
}

/* KONTEN KANAN - BERBEDA DENGAN KIRI */
.hero-right {
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding-left: 10px;
}

.hero-right .badge-title {
    background: rgba(236, 72, 153, 0.08);
    color: #EC4899;
    margin-bottom: 12px;
}

.hero-right h2 {
    font-size: 28px;
    font-weight: 700;
    line-height: 1.2;
    color: #0F172A;
    margin-bottom: 12px;
    letter-spacing: -0.5px;
}

.hero-right h2 span {
    color: #6C5CE7;
}

.hero-right .highlight-box {
    background: white;
    border-radius: 16px;
    padding: 16px 20px;
    border-left: 4px solid #6C5CE7;
    margin-bottom: 20px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
}

.hero-right .highlight-box p {
    color: #64748B;
    font-size: 13px;
    line-height: 1.6;
    margin-bottom: 0;
    max-width: 100%;
}

.hero-right .highlight-box .highlight-number {
    font-size: 24px;
    font-weight: 700;
    color: #6C5CE7;
}

.hero-right .expertise-list {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 20px;
}

.hero-right .expertise-list span {
    background: rgba(108, 92, 231, 0.06);
    color: #4B3B7A;
    padding: 4px 14px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 500;
    border: 1px solid rgba(108, 92, 231, 0.05);
}

.hero-right .expertise-list span i {
    margin-right: 4px;
    font-size: 10px;
    color: #6C5CE7;
}

.hero-right .hero-buttons {
    display: flex;
    gap: 12px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.hero-right .btn-outline {
    background: transparent;
    color: #6C5CE7;
    padding: 10px 24px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
    border: 1.5px solid #6C5CE7;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s;
    cursor: pointer;
    text-decoration: none;
}

.hero-right .btn-outline:hover {
    background: #6C5CE7;
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(108, 92, 231, 0.2);
}

.hero-right .testimonial-small {
    font-size: 12px;
    color: #94A3B8;
    font-style: italic;
    padding: 12px 16px;
    background: rgba(255, 255, 255, 0.5);
    border-radius: 12px;
    border: 1px solid #F1F5F9;
}

.hero-right .testimonial-small strong {
    color: #0F172A;
    font-style: normal;
}

/* KONTEN TENGAH - FOTO TANPA BACKGROUND DENGAN GRADASI */
.hero-center {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    position: relative;
}

.hero-image-wrapper {
    position: relative;
    width: 100%;
    max-width: 340px;
    aspect-ratio: 1/1.2;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* EFEK GRADASI DI BELAKANG FOTO */
.hero-glow {
    position: absolute;
    width: 120%;
    height: 120%;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: radial-gradient(circle at 30% 40%, rgba(108, 92, 231, 0.3), rgba(74, 157, 255, 0.15), transparent 70%);
    border-radius: 50%;
    z-index: 0;
    animation: pulse 4s ease-in-out infinite;
}

.hero-glow-2 {
    position: absolute;
    width: 100%;
    height: 100%;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: radial-gradient(circle at 70% 60%, rgba(236, 72, 153, 0.2), rgba(108, 92, 231, 0.1), transparent 60%);
    border-radius: 50%;
    z-index: 0;
    animation: pulse 5s ease-in-out infinite reverse;
}

@keyframes pulse {
    0%, 100% { transform: translate(-50%, -50%) scale(1); opacity: 0.8; }
    50% { transform: translate(-50%, -50%) scale(1.1); opacity: 1; }
}

.hero-img {
    width: 100%;
    max-width: 300px;
    height: auto;
    aspect-ratio: 1/1.2;
    object-fit: cover;
    border-radius: 30px;
    z-index: 1;
    position: relative;
    background: transparent;
    box-shadow: 0 30px 80px rgba(108, 92, 231, 0.15);
    border: 3px solid rgba(255, 255, 255, 0.5);
    backdrop-filter: blur(2px);
}

.floating-badge {
    position: absolute;
    bottom: 15px;
    right: -10px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    padding: 8px 16px;
    border-radius: 14px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
    display: flex;
    align-items: center;
    gap: 8px;
    z-index: 3;
    font-size: 10px;
    font-weight: 600;
    white-space: nowrap;
    border: 1px solid rgba(255, 255, 255, 0.8);
}

.floating-badge .dot {
    width: 6px;
    height: 6px;
    background-color: #10B981;
    border-radius: 50%;
    flex-shrink: 0;
    animation: blink 2s ease-in-out infinite;
}

@keyframes blink {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.3; }
}

/* Social Icons - Di Bawah Foto */
.social-icons {
    display: flex;
    gap: 16px;
    margin-top: 20px;
    justify-content: center;
}

.social-icons a {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: white;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #64748B;
    font-size: 15px;
    transition: all 0.3s ease;
    border: 1px solid #F1F5F9;
    text-decoration: none;
}

.social-icons a:hover {
    color: #6C5CE7;
    border-color: #6C5CE7;
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(108, 92, 231, 0.1);
}

/* ============================================================
   STATS BAR
   ============================================================ */
.stats-bar {
    background: white;
    border-radius: 20px;
    padding: 20px 30px;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.02);
    border: 1px solid #F1F5F9;
    margin: 0 20px 50px 20px;
    width: calc(100% - 40px);
    box-sizing: border-box;
    max-width: 1160px;
    margin-left: auto;
    margin-right: auto;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 0 15px;
    border-right: 1px solid #F1F5F9;
}

.stat-item:last-child {
    border-right: none;
}

.stat-icon {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
}

.stat-item:nth-child(1) .stat-icon {
    background: rgba(108, 92, 231, 0.1);
    color: #6C5CE7;
}
.stat-item:nth-child(2) .stat-icon {
    background: rgba(236, 72, 153, 0.1);
    color: #EC4899;
}
.stat-item:nth-child(3) .stat-icon {
    background: rgba(74, 157, 255, 0.1);
    color: #4A9DFF;
}
.stat-item:nth-child(4) .stat-icon {
    background: rgba(245, 158, 11, 0.1);
    color: #F59E0B;
}

.stat-info h3 {
    font-size: 20px;
    font-weight: 700;
    color: #0F172A;
    line-height: 1.2;
}

.stat-info p {
    font-size: 11px;
    color: #64748B;
    font-weight: 500;
    margin-bottom: 1px;
}

.stat-info span {
    font-size: 9px;
    color: #94A3B8;
    display: block;
    line-height: 1.3;
}

/* ============================================================
   ABOUT SECTION
   ============================================================ */
.about-section {
    display: flex;
    gap: 40px;
    margin-bottom: 50px;
    align-items: flex-start;
    width: 100%;
    padding: 0 20px;
    max-width: 1160px;
    margin-left: auto;
    margin-right: auto;
}

.about-text {
    flex: 1;
}

.about-text h2 {
    font-size: 26px;
    font-weight: 700;
    line-height: 1.3;
    margin-top: 8px;
    margin-bottom: 12px;
    color: #0F172A;
}

.about-text h2 span {
    color: #6C5CE7;
}

.about-text p {
    color: #64748B;
    font-size: 13px;
    line-height: 1.7;
    margin-bottom: 20px;
}

.skills-card {
    flex: 1;
    background: white;
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.02);
    border: 1px solid #F1F5F9;
    width: 100%;
}

.skill-item {
    margin-bottom: 15px;
}
.skill-item:last-child {
    margin-bottom: 0;
}

.skill-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 5px;
    font-size: 12px;
    font-weight: 600;
}

.skill-label {
    display: flex;
    align-items: center;
    gap: 8px;
}

.skill-label i {
    font-size: 13px;
}

.progress-bar {
    width: 100%;
    height: 5px;
    background: #F1F5F9;
    border-radius: 10px;
    overflow: hidden;
}

.progress {
    height: 100%;
    border-radius: 10px;
    width: 0%;
}

/* ============================================================
   RESPONSIVE
   ============================================================ */
@media (max-width: 1024px) {
    .hero {
        gap: 25px;
        padding-left: 15px;
        padding-right: 15px;
    }
    
    .hero-left h1 {
        font-size: 32px;
    }
    
    .hero-right h2 {
        font-size: 24px;
    }
    
    .hero-left p {
        max-width: 350px;
    }
}

@media (max-width: 992px) {
    .hero {
        grid-template-columns: 1fr 1fr;
        gap: 30px;
        min-height: auto;
        padding-top: 5px;
        padding-left: 20px;
        padding-right: 20px;
    }
    
    .hero-right {
        display: none;
    }
    
    .hero-left {
        padding-right: 0;
    }
    
    .hero-left h1 {
        font-size: 32px;
    }
    
    .hero-left p {
        max-width: 100%;
    }
    
    .hero-image-wrapper {
        max-width: 280px;
    }
    
    .hero-img {
        max-width: 260px;
    }
    
    .stats-bar {
        margin: 0 20px 50px 20px;
        width: calc(100% - 40px);
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
        padding: 20px 25px;
    }
    .stat-item {
        border-right: none;
        padding: 8px 0;
    }
    .about-section {
        flex-direction: column;
        gap: 30px;
        padding: 0 20px;
    }
    .floating-badge {
        right: 0;
        bottom: 10px;
        font-size: 10px;
        padding: 6px 12px;
        white-space: normal;
    }
}

@media (max-width: 768px) {
    .hero {
        grid-template-columns: 1fr;
        gap: 25px;
        padding-top: 0;
        text-align: center;
        padding-left: 16px;
        padding-right: 16px;
    }
    
    .hero-left {
        align-items: center;
        padding-right: 0;
    }
    
    .hero-left h1 {
        font-size: 28px;
    }
    
    .hero-left p {
        max-width: 100%;
    }
    
    .hero-buttons {
        justify-content: center;
    }
    
    .badge-title {
        align-self: center;
    }
    
    .brand-logos {
        justify-content: center;
    }
    
    .hero-image-wrapper {
        max-width: 240px;
    }
    
    .hero-img {
        max-width: 220px;
    }
    
    .social-icons {
        gap: 12px;
    }
    
    .social-icons a {
        width: 36px;
        height: 36px;
        font-size: 13px;
    }
    
    .stats-bar {
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        padding: 18px 20px;
        margin: 0 16px 40px 16px;
        width: calc(100% - 32px);
    }
    .stat-item {
        padding: 6px 0;
    }
    .about-section {
        padding: 0 16px;
    }
}

@media (max-width: 576px) {
    .hero {
        gap: 20px;
        padding-bottom: 25px;
        padding-left: 12px;
        padding-right: 12px;
    }
    
    .hero-left h1 {
        font-size: 22px;
    }
    
    .hero-left p {
        font-size: 12px;
    }
    
    .hero-buttons {
        flex-direction: column;
        align-items: center;
        gap: 8px;
    }
    
    .btn-primary,
    .btn-secondary {
        width: 100%;
        justify-content: center;
        padding: 10px 18px;
        font-size: 12px;
    }
    
    .hero-image-wrapper {
        max-width: 200px;
    }
    
    .hero-img {
        max-width: 180px;
        border-radius: 20px;
    }
    
    .hero-glow {
        width: 150%;
        height: 150%;
    }
    
    .floating-badge {
        bottom: 8px;
        right: 5px;
        font-size: 8px;
        padding: 4px 10px;
        gap: 5px;
    }
    
    .floating-badge .dot {
        width: 5px;
        height: 5px;
    }
    
    .social-icons {
        gap: 10px;
        margin-top: 14px;
    }
    
    .social-icons a {
        width: 32px;
        height: 32px;
        font-size: 12px;
    }
    
    .brand-logos {
        gap: 10px;
        font-size: 11px;
        justify-content: center;
    }
    
    .stats-bar {
        grid-template-columns: 1fr;
        padding: 15px 20px;
        margin-bottom: 30px;
        margin: 0 12px 30px 12px;
        width: calc(100% - 24px);
        gap: 5px;
    }
    
    .stat-item {
        padding: 8px 0;
        border-bottom: 1px solid #F1F5F9;
    }
    .stat-item:last-child {
        border-bottom: none;
    }
    
    .stat-info h3 {
        font-size: 18px;
    }
    
    .stat-info span {
        font-size: 9px;
    }
    
    .about-text h2 {
        font-size: 20px;
    }
    
    .about-text p {
        font-size: 12px;
    }
    
    .skills-card {
        padding: 16px;
    }
    
    .about-section {
        gap: 20px;
        margin-bottom: 30px;
        padding: 0 12px;
    }
}
</style>

<!-- ===== CONTENT HOME - 3 KOLOM ===== -->
<div class="hero">
    <!-- KOLOM KIRI - TEKS -->
    <div class="hero-left">
        <span class="badge-title">✨ UI/UX Designer &amp; Frontend Developer</span>
        <h1>I Design <br /><span>Digital Experiences</span></h1>
        <p>I create beautiful, functional, and user-centered digital experiences that make an impact.</p>

        <div class="hero-buttons">
            <a href="?page=projects" class="btn-primary">View My Work <i class="fa-solid fa-arrow-right"></i></a>
            <a href="?page=contact" class="btn-secondary">Let's Talk <i class="fa-regular fa-comment-dots"></i></a>
        </div>

        <div class="trusted-by">
            <p>Trusted by</p>
            <div class="brand-logos">
                <span><i class="fa-brands fa-slack"></i> slack</span>
                <span><i class="fa-solid fa-box"></i> Notion</span>
                <span><i class="fa-brands fa-figma"></i> Figma</span>
                <span><i class="fa-solid fa-w"></i> Webflow</span>
            </div>
        </div>
    </div>

    <!-- KOLOM TENGAH - FOTO TANPA BACKGROUND DENGAN GRADASI -->
    <div class="hero-center">
        <div class="hero-image-wrapper">
            <!-- Efek Gradasi di belakang foto -->
            <div class="hero-glow"></div>
            <div class="hero-glow-2"></div>
            
            <img src="assets/images/putri.png" alt="<?= $siteData['name'] ?>" class="hero-img" />
            
            <div class="floating-badge">
                <span class="dot"></span> Available <i class="fa-solid fa-arrow-up-right-from-square" style="color: #6C5CE7; margin-left: 4px; font-size: 9px;"></i>
            </div>
        </div>

        <!-- Social Icons -->
        <div class="social-icons">
            <a href="#"><i class="fa-brands fa-instagram"></i></a>
            <a href="#"><i class="fa-brands fa-dribbble"></i></a>
            <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="#"><i class="fa-brands fa-github"></i></a>
        </div>
    </div>

    <!-- KOLOM KANAN - KONTEN BERBEDA -->
    <div class="hero-right">
        <span class="badge-title">🚀 Why Choose Me</span>
        <h2>Turning Ideas Into <span>Reality</span></h2>
        
        <div class="highlight-box">
            <p><span class="highlight-number">50+</span> Projects Delivered</p>
            <p style="margin-top: 4px; font-size: 12px; color: #94A3B8;">With 100% client satisfaction rate</p>
        </div>

        <div class="expertise-list">
            <span><i class="fa-solid fa-check"></i> UI/UX Design</span>
            <span><i class="fa-solid fa-check"></i> Frontend Dev</span>
            <span><i class="fa-solid fa-check"></i> Branding</span>
            <span><i class="fa-solid fa-check"></i> Mobile Design</span>
            <span><i class="fa-solid fa-check"></i> Prototyping</span>
            <span><i class="fa-solid fa-check"></i> User Research</span>
        </div>

        <div class="hero-buttons">
            <a href="?page=services" class="btn-primary">Explore Services <i class="fa-solid fa-arrow-right"></i></a>
            <a href="?page=about" class="btn-outline">About Me <i class="fa-regular fa-user"></i></a>
        </div>

        <div class="testimonial-small">
            "Working with Adrian was a game-changer for our product. Highly recommended!" <br>
            <strong>— Sarah Johnson, CEO of TechStart</strong>
        </div>
    </div>
</div>

<!-- STATS BAR -->
<section class="stats-bar">
    <div class="stat-item">
        <div class="stat-icon"><i class="fa-regular fa-smile"></i></div>
        <div class="stat-info">
            <h3>3+</h3>
            <p>Years Experience</p>
            <span>Working in web development and UI/UX design</span>
        </div>
    </div>
    <div class="stat-item">
        <div class="stat-icon"><i class="fa-solid fa-briefcase"></i></div>
        <div class="stat-info">
            <h3>20+</h3>
            <p>Projects Completed</p>
            <span>Successfully delivered projects for clients worldwide</span>
        </div>
    </div>
    <div class="stat-item">
        <div class="stat-icon"><i class="fa-regular fa-heart"></i></div>
        <div class="stat-info">
            <h3>15+</h3>
            <p>Happy Clients</p>
            <span>Building long-term relationships with amazing clients</span>
        </div>
    </div>
    <div class="stat-item">
        <div class="stat-icon"><i class="fa-regular fa-star"></i></div>
        <div class="stat-info">
            <h3>100%</h3>
            <p>Client Satisfaction</p>
            <span>Committed to delivering high-quality work</span>
        </div>
    </div>
</section>

<section class="about-section" style="margin-bottom:0;">
    <div class="about-text">
        <span class="badge-title">👤 About Me</span>
        <h2>Passionate about design.<br />Focused on <span>solutions.</span></h2>
        <p>I'm a UI/UX Designer &amp; Frontend Developer with a passion for creating intuitive, responsive, and visually stunning digital products. I specialize in turning ideas into meaningful experiences through clean design and efficient code.</p>
        <a href="?page=about" class="btn-secondary" style="display: inline-flex; width: auto;">More About Me <i class="fa-regular fa-user"></i></a>
    </div>

    <div class="skills-card">
        <div class="skill-item">
            <div class="skill-info">
                <div class="skill-label"><i class="fa-solid fa-layer-group" style="color:#6C5CE7"></i> UI/UX Design</div>
                <div>95%</div>
            </div>
            <div class="progress-bar">
                <div class="progress" style="width: 95%; background: #6C5CE7;"></div>
            </div>
        </div>
        <div class="skill-item">
            <div class="skill-info">
                <div class="skill-label"><i class="fa-solid fa-code" style="color:#EC4899"></i> Frontend Development</div>
                <div>90%</div>
            </div>
            <div class="progress-bar">
                <div class="progress" style="width: 90%; background: #EC4899;"></div>
            </div>
        </div>
        <div class="skill-item">
            <div class="skill-info">
                <div class="skill-label"><i class="fa-solid fa-bullhorn" style="color:#4A9DFF"></i> Branding</div>
                <div>85%</div>
            </div>
            <div class="progress-bar">
                <div class="progress" style="width: 85%; background: #4A9DFF;"></div>
            </div>
        </div>
        <div class="skill-item">
            <div class="skill-info">
                <div class="skill-label"><i class="fa-solid fa-lightbulb" style="color:#10B981"></i> Problem Solving</div>
                <div>90%</div>
            </div>
            <div class="progress-bar">
                <div class="progress" style="width: 90%; background: #10B981;"></div>
            </div>
        </div>
    </div>
</section>