<?php

namespace Helpers;

class HTTP
{
    static $base = "http://localhost:8800/project";

    static function redirect(string $path, $q = "")
    {
        $url = static::$base . $path;
        if($q) $url .= "?$q";

        header("location: $url");
        exit();
    }
}
