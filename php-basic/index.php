<?php

include("vendor/autoload.php");

use Carbon\Carbon;
use Libs\Math;
use Support\Circle;

$m = new Math;
echo $m->add(1, 2);
echo "<br>";

$c = new Circle;
echo $c->area(10);
echo "<br>";

echo Carbon::now()->addDay(5);
