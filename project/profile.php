<?php
    session_start();
    $login = isset($_SESSION['user']);
    if(!$login) {
        header("location: index.php");
        exit();
    }
?> 
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container" style="max-width: 600px">
        <h1 class="h3 mt-4">Profile</h1>
        <ul class="list-group mt-4 mb-3">
            <li class="list-group-item">Name: Alice</li>
            <li class="list-group-item">Email: alice@gmail.com</li>
            <li class="list-group-item">Phone: 238920432</li>
            <li class="list-group-item">Address: Some Address</li>
        </ul>

        <a href="actions/logout.php" class="text-danger">Logout</a>
    </div>
</body>
</html>