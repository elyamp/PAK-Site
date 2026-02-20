<?php
// Optional: PHP DB saving (same as before)
$host = 'localhost';
$db   = 'your_database';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';
$port = 3307;

$dsn = "mysql:host=$host;dbname=$db;charset=$charset;port=$port";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Database connection failed");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['name']) && !empty($_POST['email']) && !empty($_POST['message'])) {
        $stmt = $pdo->prepare(
            "INSERT INTO contact_messages (name, email, subject, message)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([
            htmlspecialchars($_POST['name']),
            htmlspecialchars($_POST['email']),
            htmlspecialchars($_POST['subject']),
            htmlspecialchars($_POST['message'])
        ]);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Me</title>

<style>
/* Base Reset */
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

/* Body */
body {
    font-family: Arial, sans-serif;
    background: #f9f9f9;
    color: #333;
    line-height: 1.5;
}

/* Container */
.contact-container {
    max-width: 600px;
    width: 90%;
    margin: 80px auto;
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

/* Heading */
.contact-container h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #a52d0c;
    font-size: 2rem;
}

/* Form inputs */
input, textarea, button {
    width: 100%;
    padding: 12px 15px;
    margin-bottom: 15px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 1rem;
}

/* Textarea */
textarea {
    resize: vertical;
}

/* Button */
button {
    background: #FF7A59;
    color: #fff;
    border: none;
    cursor: pointer;
    font-size: 1.1rem;
    transition: background 0.3s ease;
}

button:hover {
    background: #FF5733;
}

/* Responsive tweaks */
@media (max-width: 768px) {
    .contact-container {
        padding: 20px;
    }

    .contact-container h2 {
        font-size: 1.75rem;
    }
}

@media (max-width: 480px) {
    .contact-container {
        margin: 50px auto;
        padding: 15px;
    }

    input, textarea, button {
        padding: 10px;
        font-size: 0.95rem;
    }

    .contact-container h2 {
        font-size: 1.5rem;
    }
}
</style>
</head>
<body>

<div class="contact-container">
    <h2>Contact Me</h2>

    <!-- Formspree form -->
    <form action="https://formspree.io/f/xeelggbl" method="POST">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <input type="text" name="subject" placeholder="Subject" required>
        <textarea name="message" placeholder="Your Message" rows="5" required></textarea>

        <!-- Formspree hidden fields -->
        <input type="hidden" name="_subject" value="index.html">
        <input type="hidden" name="_next" value="thank-you.html">

        <button type="submit">Send Message</button>
    </form>
</div>

</body>
</html>
