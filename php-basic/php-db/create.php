<?php

$db = new PDO("sqlite:./dev.db");

$statement = $db->prepare("INSERT INTO users (name, email, phone, address, password, created) VALUES (?, ?, ?, ?, ?, CURRENT_TIMESTAMP)");

$statement->execute([
    'Mary', 
    'mary@gmail.com', 
    '2398420', 
    'Some\'s address',
    'password',
]);

echo $db->lastInsertId();
echo "\n";
