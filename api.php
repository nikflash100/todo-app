<?php
$db = new mysqli("localhost", "root", "");
$db->query("CREATE DATABASE IF NOT EXISTS todo_app");
$db->select_db("todo_app");
$db->query("CREATE TABLE IF NOT EXISTS tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  priority ENUM('low','medium','high') DEFAULT 'medium',
  done TINYINT(1) DEFAULT 0
)");
header("Content-Type: application/json");
$a = $_REQUEST["action"] ?? "list";

if ($a == "add" && trim($_POST["title"] ?? "") != "") {
  $s = $db->prepare("INSERT INTO tasks (title, priority) VALUES (?, ?)");
  $s->bind_param("ss", $_POST["title"], $_POST["priority"]);
  $s->execute();
} elseif ($a == "toggle") {
  $s = $db->prepare("UPDATE tasks SET done = 1 - done WHERE id = ?");
  $s->bind_param("i", $_POST["id"]);
  $s->execute();
} elseif ($a == "delete") {
  $s = $db->prepare("DELETE FROM tasks WHERE id = ?");
  $s->bind_param("i", $_POST["id"]);
  $s->execute();
}

$r = $db->query("SELECT * FROM tasks ORDER BY done, FIELD(priority,'high','medium','low'), id DESC");
echo json_encode($r->fetch_all(MYSQLI_ASSOC));
