<?php

class Route {
    private static $uriList = array();
    private static $uriCallback = array();

    static public function add($uri, $function)
    {
        self::$uriList[] = $uri;
        self::$uriCallback[$uri] = $function;
    }

    static public function submit()
    {
        $uri = explode('?', $_SERVER['REQUEST_URI'])[0];

        $base = '/e-commerce-master/src';
        if (strpos($uri, $base) === 0) {
            $uri = substr($uri, strlen($base));
        }

        if ($uri === '' || $uri === false) {
            $uri = '/';
        }

        $doesUriMatch = false;

        foreach (self::$uriList as $u) {
            if ($u == $uri) {
                $doesUriMatch = true;
                break;
            }
        }

        if ($doesUriMatch) {
            call_user_func(self::$uriCallback[$uri]);
        } else {
            http_response_code(404);
            require __DIR__ . '/views/404.php';
        }
    }
}