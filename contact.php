<?php include 'includes/header.php'; ?>
<div class="container mt-4" style="min-height: 60vh;">
    <h1 class="text-center">Contact Us</h1>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px; margin-top: 30px;">
        <div style="background: var(--light); padding: 30px; border-radius: 10px; box-shadow: var(--shadow);">
            <h3>Send us a message</h3>
            <?php 
            if($_SERVER['REQUEST_METHOD'] == 'POST'){
                echo '<div class="alert alert-success mt-2">Thank you! Your message has been sent.</div>';
            }
            ?>
            <form action="contact.php" method="POST" style="margin-top: 20px;">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea name="message" class="form-control" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn">Send Message</button>
            </form>
        </div>
        <div>
            <div style="background: var(--light); padding: 30px; border-radius: 10px; box-shadow: var(--shadow); margin-bottom: 20px;">
                <h3>Get in Touch</h3>
                <p class="mt-2"><i class="fa-solid fa-location-dot" style="color: var(--primary);"></i> Surat, Gujarat, India</p>
                <p class="mt-2"><i class="fa-solid fa-phone" style="color: var(--primary);"></i> +91 99744 39123</p>
                <p class="mt-2"><i class="fa-solid fa-envelope" style="color: var(--primary);"></i> info@backerscollection.com</p>
                <div class="mt-4" style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="https://wa.me/919974439123" target="_blank" class="btn" style="background: #25D366;"><i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp</a>
                    <a href="https://www.instagram.com/bakerscollection_surat?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank" class="btn" style="background: #E1306C;"><i class="fa-brands fa-instagram"></i> Follow on Instagram</a>
                </div>
            </div>
            <!-- Google Maps Embed Placeholder -->
            <div style="width: 100%; height: 250px; background: #eee; border-radius: 10px; overflow: hidden;">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d119066.41709405615!2d72.73989481498188!3d21.159340298811884!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be04e59411d1563%3A0xfe4558290938b042!2sSurat%2C%20Gujarat!5e0!3m2!1sen!2sin!4v1711516000000!5m2!1sen!2sin" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
