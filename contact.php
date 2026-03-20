<?php
$pageTitle = "Contact – Syed Mominul Islam";
$metaDescription = "Get in touch with Syed Mominul Islam – phone, email, or contact form.";

// Initialize variables
$name = $phone = $email = $address = $subject = $message = '';
$success_msg = $error_msg = '';

// Server-side validation and email sending
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    $errors = [];
    if (empty($name)) $errors[] = 'Name is required.';
    if (empty($phone)) $errors[] = 'Phone is required.';
    if (empty($email)) $errors[] = 'Email is required.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email format.';
    if (empty($subject)) $errors[] = 'Subject is required.';
    if (empty($message)) $errors[] = 'Message is required.';

    if (empty($errors)) {
        // Sanitize data
        $name = htmlspecialchars($name);
        $email = htmlspecialchars($email);
        $subject = htmlspecialchars($subject);
        $message = htmlspecialchars($message);
        $phone = htmlspecialchars($phone);
        $address = htmlspecialchars($address);

        $to = "mominulbu56@gmail.com"; // Change to your email
        $headers = "From: " . $email . "\r\n";
        $headers .= "Reply-To: " . $email . "\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();
        $fullMessage = "Name: $name\nPhone: $phone\nAddress: $address\n\nMessage:\n$message";

        if (mail($to, $subject, $fullMessage, $headers)) {
            $success_msg = "Your message has been sent. Thank you!";
            // Clear form
            $name = $phone = $email = $address = $subject = $message = '';
        } else {
            $error_msg = "Failed to send email. Please try again later.";
        }
    } else {
        $error_msg = implode('<br>', $errors);
    }
}

include 'include/header.php';
?>

<section class="py-5">
    <!-- Full width banner with overlay picture -->
    <div class="bg-primary text-white py-5 mb-5" style="background: linear-gradient(135deg, #0d6efd, #0b5ed7);">
        <div class="container text-center">
            <img src="assets/images/profile.jpg" alt="Syed Mominul" class="rounded-circle border border-4 border-white" width="120" height="120">
            <h2 class="mt-3">Get in Touch</h2>
            <p>I'll respond as soon as possible.</p>
        </div>
    </div>

    <div class="container">
        <div class="row g-5">
            <!-- Contact Information -->
            <div class="col-md-4">
                <div class="bg-light p-4 rounded">
                    <h5><i class="fas fa-phone-alt me-2"></i>Phone</h5>
                    <p><a href="tel:+8801310940121">+8801310940121</a></p>
                    
                    <h5><i class="fab fa-whatsapp me-2"></i>WhatsApp</h5>
                    <p><a href="https://wa.me/8801310940121">Chat on WhatsApp</a></p>
                    
                    <h5><i class="fas fa-envelope me-2"></i>Email</h5>
                    <p><a href="mailto:mominulbu56@gmail.com">mominulbu56@gmail.com</a><br>
                    <a href="mailto:ceo@globix.tech">ceo@globix.tech</a></p>
                    
                    <h5><i class="fas fa-map-marker-alt me-2"></i>Address</h5>
                    <p>Mirpur-12, Dhaka · Bagerhat, Khulna<br>Bangladesh</p>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-md-8">
                <?php if ($success_msg): ?>
                    <div class="alert alert-success"><?php echo $success_msg; ?></div>
                <?php elseif ($error_msg): ?>
                    <div class="alert alert-danger"><?php echo $error_msg; ?></div>
                <?php endif; ?>

                <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" onsubmit="return validateContactForm()">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="name" id="name" class="form-control" value="<?php echo htmlspecialchars($name); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number *</label>
                            <input type="tel" name="phone" id="phone" class="form-control" value="<?php echo htmlspecialchars($phone); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" id="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($address); ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Subject *</label>
                            <input type="text" name="subject" id="subject" class="form-control" value="<?php echo htmlspecialchars($subject); ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Message *</label>
                            <textarea name="message" id="message" rows="5" class="form-control" required><?php echo htmlspecialchars($message); ?></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary px-5">Send Message</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Google Map Embed -->
        <div class="mt-5">
            <h4>Find me here</h4>
            <div class="ratio ratio-21x9">
                <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d7299.502027941115!2d90.36038027581999!3d23.827451352165152!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sbd!4v1772641016784!5m2!1sen!2sbd" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                <!-- <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d233668.38703692666!2d90.27923991459042!3d23.78057325803581!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b8d8f2e1f8f1%3A0x9787a7b4f3b3b3b!2sMirpur%2C%20Dhaka!5e0!3m2!1sen!2sbd!4v1647894567890!5m2!1sen!2sbd" style="border:0;" allowfullscreen="" loading="lazy"></iframe> -->
            </div>
        </div>
    </div>
</section>

<?php include 'include/footer.php'; ?>