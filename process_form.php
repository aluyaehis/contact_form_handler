<?php
require_once "includes/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = htmlspecialchars(trim($_POST["name"]));
    $email = htmlspecialchars(trim($_POST["email"]));
    $message = htmlspecialchars(trim($_POST["message"]));

    if (!empty($name) && !empty($email) && !empty($message)) {
        try {
            $sql = "INSERT INTO contacts (name, email, message) VALUES(:name, :email, :message);";
            $stmt = $pdo->prepare($sql);

            $stmt->bindParam(":name", $name);
            $stmt->bindParam(":email", $email);
            $stmt->bindParam(":message", $message);

            $stmt->execute();

            header("Location: success.php");
            exit;
        } catch (PDOException $e) {
            die("Error:" . $e->getMessage());
        }
    } else {
        echo "⚠️ All Fields are required.";
    }
}
