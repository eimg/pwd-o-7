<?php

$db = new PDO("sqlite:./dev.db");

$result = $db->query("UPDATE roles SET name='Supervisor' WHERE id=4");

echo $result->rowCount();
echo "\n";
