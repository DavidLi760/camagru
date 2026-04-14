<!DOCTYPE html>
<html>
    <body>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Sign Up</button>
        </form>
    </body>
</html>

<?php
$pdo = new PDO("mysql:host=localhost;dbname=app", "david", "password123");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $email = $_POST["email"];
    $token = bin2hex(random_bytes(16));
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $create = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        password VARCHAR(255) NOT NULL,
        verify_token VARCHAR(255),
        is_verified TINYINT(1) DEFAULT 0
    )";
    $pdo->exec($create);
    $sql = "INSERT INTO users (username, email, password, verify_token, is_verified) VALUES (?, ?, ?, ?, 0)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$username, $email, $password, $token]);

    $link = "http://localhost/verify.php?token=$token";
    mail($email, "Verify Your Account", "Click the link to verify: $link");

    echo "User registered successfully!";
}
?>