<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'contact_form_db';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
} catch (PDOException $e) {
    die("connection failed: " . $e->getMEssage());
}
