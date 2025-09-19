<section id="contact-us" class="contact-section">
    <div class="contact-container">
        <h2 class="section-title">Get In Touch</h2>
        <p class="section-subtitle">We’d love to hear from you. Send us a message!</p>

        <!-- Message Feedback -->
        <div id="contact-msg" class="hidden"></div>

        <form id="contactForm" class="contact-form">
            @csrf
            <div class="form-group">
                <input type="text" name="name" class="form-control" placeholder="Your Name" required>
            </div>
            <div class="form-group">
                <input type="email" name="email" class="form-control" placeholder="Your Email" required>
            </div>
            <div class="form-group">
                <input type="text" name="subject" class="form-control" placeholder="Subject" required>
            </div>
            <div class="form-group">
                <textarea name="message" class="form-control" rows="5" placeholder="Your Message" required></textarea>
            </div>
            <button type="submit" class="btn-submit">Send Message</button>
        </form>
    </div>
</section>
