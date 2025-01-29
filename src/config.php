<?php
require_once(__DIR__ . "/dbconnect.php");
$conn = new DBConnect();
$pdo = $conn->pdo();

$stmt = $pdo->prepare("SELECT * FROM `api_key` where `name` = :name");
$stmt->bindValue(':name', 'openai');
$stmt->execute();

$api_key = $stmt->fetch(PDO::FETCH_ASSOC)['api_key'];

// API key configuration
define("API_KEY", $api_key);