<?php

$db = new PDO("sqlite:./dev.db");

$result = $db->query("SELECT * FROM roles");

print_r( $result->fetchAll() );
