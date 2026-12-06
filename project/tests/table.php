<?php

include("../vendor/autoload.php");

use Libs\Database\MySQL;
use Libs\Database\UsersTable;

$table = new UsersTable(new MySQL);
$id = $table->insert([
    "name" => "Frank",
    "email" => "frank@gmail.com",
    "phone" => "238904284903",
    "address" => "Some Address",
    "password" => "password",
]);

echo $id;
