<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $deadline = $_POST['deadline'];
    $assigned_to = $_POST['assigned_to'];

    $stmt = $conn->prepare("INSERT INTO tasks (title, description, deadline, assigned_to) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $title, $description, $deadline, $assigned_to);
    
    if ($stmt->execute()) {
        
        $result = $conn->query("SELECT email, name FROM users WHERE id = $assigned_to");
        $user = $result->fetch_assoc();
        $to = $user['email'];
        $userName = $user['name'];
        
        
        $subject = "New Task Assigned: $title";
        $message = "Hi $userName,\n\nYou have been assigned a new task:\n\nTitle: $title\nDescription: $description\nDeadline: $deadline\n\nPlease log in to update your task status.\n\n- Task Manager";
        $headers = "From: no-reply@taskmanager.com"; 

       
        mail($to, $subject, $message, $headers);
    }

    header("Location: index.php");
    exit;
}
?>
