<?php
require 'config/db.php';
$pageTitle='Contact'; $activePage='contact'; include 'header.php';
$sent = isset($_GET['sent']);
?>
<main class="page-main">
    <section class="page-intro">
        <p class="eyebrow">WE'RE ALL EARS</p>
        <h1>Have a little <em>question?</em></h1>
        <p>Send us a note using the form below. Your message will be saved in our database.</p>
    </section>
    <section class="contact-layout">
        <form class="contact-form" action="process_contact.php" method="post">
            <div class="form-heading">
                <p class="eyebrow">DROP US A LINE</p>
                <h2>Let's talk.</h2>
            </div>
            <?php if($sent): ?><p class="success-message">Thank you! Your message has been saved successfully.</p>
            <?php endif; ?>
            <?php if(isset($_GET['error'])): ?><p class="error-message"><?= e($_GET['error']) ?></p><?php endif; ?>
            <div class="form-row">
                <div class="form-field"><label for="full-name">Full name *</label><input id="full-name" name="full_name"
                        type="text" maxlength="120" required></div>
                <div class="form-field"><label for="email">Email address *</label><input id="email" name="email"
                        type="email" maxlength="160" required></div>
            </div>
            <div class="form-row">
                <div class="form-field"><label for="phone">Phone number</label><input id="phone" name="phone" type="tel"
                        maxlength="30"></div>
                <div class="form-field"><label for="subject">Subject *</label><input id="subject" name="subject"
                        type="text" maxlength="180" required></div>
            </div>
            <div class="form-field"><label for="message">Message *</label><textarea id="message" name="message" rows="5"
                    required></textarea></div>
            <div class="form-actions"><button class="button button-dark" type="submit">Send message ↗</button><button
                    class="button button-soft" type="reset">Start again</button></div>
        </form>
        <aside class="contact-aside">
            <div class="contact-aside-image"><img
                    src="https://images.unsplash.com/photo-1524758631624-e2822e304c36?auto=format&fit=crop&w=800&q=85"
                    alt="Workspace"></div>
            <p class="eyebrow">THE PRACTICAL BITS</p>
            <h2>SAY HELLO</h2>
            <div class="contact-detail"><span>✉</span>
                <div><small>Email</small><strong>hello@shopease.com</strong></div>
            </div>
            <div class="contact-detail"><span>⌖</span>
                <div><small>Address</small><strong>12 Market Lane, Jammu, India</strong></div>
            </div>
            <div class="contact-detail"><span>◷</span>
                <div><small>Hours</small><strong>Monday – Friday, 10 am – 5 pm</strong></div>
            </div>
            <p class="aside-note">Fictional details for a student project.</p>
        </aside>
    </section>
</main>
<?php include 'footer.php'; ?>