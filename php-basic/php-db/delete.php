<?php

$db = new PDO("sqlite:./dev.db");

$result = $db->query("DELETE FROM users WHERE id=2");

echo $result->rowCount();
echo "\n";
