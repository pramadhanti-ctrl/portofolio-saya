<span class="badge-title">📬 Contact</span>
<h2>Let's <span>Connect</span></h2>
<p>Have a project in mind or just want to say hello? Feel free to reach out—I'm always open to discussing new opportunities and ideas.</p>

<div style="display: flex; flex-wrap: wrap; gap: 40px;">
    <div class="contact-form">
        <form method="POST" action="">
            <input type="text" name="name" placeholder="Your Name" required />
            <input type="email" name="email" placeholder="Email Address" required />
            <input type="text" name="subject" placeholder="Subject" />
            <textarea name="message" placeholder="Your Message..." required></textarea>
            <button type="submit" class="btn-primary" style="display: inline-flex; border: none; cursor: pointer; font-family: 'Poppins', sans-serif; font-size: 14px; font-weight: 600; padding: 14px 28px;">
                Send Message <i class="fa-regular fa-paper-plane"></i>
            </button>
        </form>
        <?php
        // Proses form jika ada POST
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            echo '<div style="margin-top: 15px; padding: 15px; background: #e8f5e9; border-radius: 10px; color: #2e7d32;">';
            echo '✅ Thank you for your message! I will get back to you soon.';
            echo '</div>';
        }
        ?>
    </div>
    <div>
        <div style="margin-bottom: 20px;"><i class="fa-regular fa-envelope" style="color:#6C5CE7; width:30px;"></i> <?= $siteData['email'] ?></div>
        <div style="margin-bottom: 20px;"><i class="fa-regular fa-phone" style="color:#6C5CE7; width:30px;"></i> <?= $siteData['phone'] ?></div>
        <div style="margin-bottom: 20px;"><i class="fa-regular fa-location-dot" style="color:#6C5CE7; width:30px;"></i> <?= $siteData['location'] ?></div>
        <div style="display: flex; gap: 15px; margin-top: 20px;">
            <a href="#" style="color:#64748B; font-size:20px; transition: color 0.3s;"><i class="fa-brands fa-instagram"></i></a>
            <a href="#" style="color:#64748B; font-size:20px; transition: color 0.3s;"><i class="fa-brands fa-dribbble"></i></a>
            <a href="#" style="color:#64748B; font-size:20px; transition: color 0.3s;"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="#" style="color:#64748B; font-size:20px; transition: color 0.3s;"><i class="fa-brands fa-github"></i></a>
        </div>
    </div>
</div>