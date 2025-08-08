<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include '../includes/db.php';

$success = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $stmt = $pdo->prepare("INSERT INTO contact_messages (user_id, name, email, subject, message) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $name, $email, $subject, $message]);

    $success = "Message sent successfully!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Contact Us</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
    :root {
        --primary: #2d2b2a;
        --accent: #d97e1a;
        --background: #ffffff;
        --divider: #D6D6D6;
        --input-bg: #f5f3f1;
        --input-focus: #ffe5c7;
        --section-bg: #f7f6f4;
    }
    body {
        background: var(--section-bg);
        min-height: 100vh;
        font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
    }
    .contact-section {
        display: flex;
        justify-content: center;
        align-items: stretch;
        gap: 48px;
        max-width: 1500px;
        margin: 60px auto 0 auto;
        padding: 0 24px;
    }
    .get-in-touch, .contact-card {
        background: var(--background);
        border-radius: 22px;
        box-shadow: 0 8px 32px 0 rgba(44, 62, 80, 0.13);
        border: 2px solid var(--divider);
        padding: 2.8rem 3rem 2.2rem 3rem;
        min-width: 520px;
        max-width: 600px;
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 1.7rem;
        justify-content: flex-start;
        transition: box-shadow 0.2s, border-color 0.2s;
    }
    .get-in-touch:hover, .contact-card:hover {
        box-shadow: 0 12px 36px 0 rgba(217, 126, 26, 0.18);
        border-color: var(--accent);
    }
    .get-in-touch h2, .contact-card h2 {
        font-weight: 900;
        color: var(--primary);
        margin-bottom: 1.2rem;
        letter-spacing: 1px;
        text-align: left;
        font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
        position: relative;
        display: inline-block;
    }
    .get-in-touch h2::after, .contact-card h2::after {
        content: "";
        display: block;
        width: 38px;
        height: 3px;
        background: var(--accent);
        border-radius: 2px;
        margin-top: 7px;
        margin-left: 1px;
    }
    .get-in-touch .info-list {
        display: flex;
        flex-direction: column;
        gap: 1.1rem;
        width: 100%;
    }
    .get-in-touch .info-card {
        display: flex;
        align-items: center;
        gap: 1.1rem;
        background: #fff;
        border: 1.5px solid var(--divider);
        border-radius: 12px;
        padding: 0.9rem 1.1rem;
        box-shadow: 0 1px 4px 0 rgba(217, 126, 26, 0.05);
        transition: border-color 0.18s, box-shadow 0.18s, background 0.18s, transform 0.12s;
        cursor: pointer;
        min-height: 56px;
        position: relative;
        font-weight: 400;
    }
    .get-in-touch .info-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, var(--accent) 60%, #ffb463 100%);
        border-radius: 50%;
        width: 38px;
        height: 38px;
        min-width: 38px;
        min-height: 38px;
        box-shadow: 0 2px 8px 0 rgba(217, 126, 26, 0.13);
        font-size: 1.45rem;
        color: #fff;
        border: 2px solid #fff;
        transition: background 0.2s, color 0.2s, box-shadow 0.2s;
    }
    .get-in-touch .info-card:hover .info-icon {
        background: linear-gradient(135deg, var(--primary) 60%, var(--accent) 100%);
        color: var(--accent);
        box-shadow: 0 4px 16px 0 rgba(44, 62, 80, 0.13);
        border-color: var(--accent);
    }
    .get-in-touch .info-card:hover {
        border-color: var(--accent);
        background: #fff;
        box-shadow: 0 4px 16px 0 rgba(217, 126, 26, 0.08);
        transform: translateY(-1px) scale(1.01);
    }
    .get-in-touch .info-details {
        flex: 1;
        color: var(--primary);
        font-size: 1.18rem;
        font-weight: 400; /* thinner font */
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .get-in-touch .info-details .label {
        color: var(--accent);
        font-size: 1.13rem;
        font-weight: 500; /* thinner label */
        letter-spacing: 0.5px;
        margin-bottom: 2px;
        text-transform: uppercase;
    }
    .form-control {
        border-radius: 12px;
        font-size: 1.18rem;
        margin-bottom: 1.3rem;
        padding: 1.1rem 1.3rem;
        background: var(--input-bg);
        border: 1.8px solid var(--divider);
        color: var(--primary);
        width: 100%;
        min-height: 54px;
        box-shadow: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-control:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 2px var(--input-focus);
        background: #fff;
        color: var(--primary);
    }
    textarea.form-control {
        min-height: 120px;
        resize: vertical;
    }
    .btn-primary {
        background: linear-gradient(90deg, var(--primary) 60%, var(--accent) 100%);
        border: none;
        font-weight: 700;
        font-size: 1.18rem;
        border-radius: 10px;
        padding: 0.9rem 0;
        margin-top: 0.9rem;
        color: #fff;
        transition: background 0.2s, box-shadow 0.2s, transform 0.1s;
        box-shadow: 0 2px 8px 0 rgba(44, 62, 80, 0.07);
        letter-spacing: 1px;
        text-transform: uppercase;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.7rem;
        outline: none;
    }
    .btn-primary i {
        font-size: 1.3rem;
        margin-right: 4px;
        transition: transform 0.2s;
    }
    .btn-primary:hover, .btn-primary:focus {
        background: var(--accent);
        color: #fff;
        box-shadow: 0 8px 28px 0 rgba(217, 126, 26, 0.18);
        transform: translateY(-3px) scale(1.05);
        letter-spacing: 2px;
        border: 2px solid var(--accent);
    }
    .btn-primary:hover i, .btn-primary:focus i {
        transform: translateX(7px) scale(1.18);
    }
    @media (max-width: 1200px) {
        .contact-section {
            flex-direction: column;
            align-items: center;
            gap: 32px;
        }
        .contact-card, .get-in-touch {
            max-width: 100%;
            min-width: 0;
        }
    }
    </style>
</head>
<body>
<?php include_once __DIR__ . '/../includes/header_manufacturer.php'; ?>
<section class="contact-section">
    <div class="get-in-touch">
        <h2>Get in Touch</h2>
        <div class="info-list">
            <div class="info-card">
                <span class="info-icon"><i class="bi bi-envelope-at-fill"></i></span>
                <div class="info-details">
                    <span class="label">Email</span>
                    <span>support@example.com</span>
                </div>
            </div>
            <div class="info-card">
                <span class="info-icon"><i class="bi bi-telephone-outbound-fill"></i></span>
                <div class="info-details">
                    <span class="label">Contact</span>
                    <span>+92 123 4567890</span>
                </div>
            </div>
            <div class="info-card">
                <span class="info-icon"><i class="bi bi-clock-history"></i></span>
                <div class="info-details">
                    <span class="label">Business Hours</span>
                    <span>Mon - Fri: 9:00 AM - 6:00 PM</span>
                    <span>Sat: 10:00 AM - 2:00 PM</span>
                </div>
            </div>
            <div class="info-card">
                <span class="info-icon"><i class="bi bi-geo-alt-fill"></i></span>
                <div class="info-details">
                    <span class="label">Address</span>
                    <span>Plot 123, Industrial Area, Karachi</span>
                </div>
            </div>
        </div>
    </div>
    <div class="contact-card">
        <h2>Contact Us</h2>
        <?php if ($success) echo "<div class='alert alert-success'>$success</div>"; ?>
        <form method="post">
            <input type="text" name="name" class="form-control" placeholder="Your Name" required>
            <input type="email" name="email" class="form-control" placeholder="Your Email" required>
            <input type="text" name="subject" class="form-control" placeholder="Subject" required>
            <textarea name="message" class="form-control" placeholder="Your Message" required></textarea>
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-send"></i> Send</button>
        </form>
    </div>
</section>
</body>
</html>
