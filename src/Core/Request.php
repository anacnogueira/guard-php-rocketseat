<?php

declare(strict_types = 1);

namespace Core;

class Request
{
    public function get($key, $default = null, $prefix = null)
    {
        return isset($_GET[$key])
            ? ($prefix ?: null) . $_GET[$key]
            : $default;
    }

    public function post($key, $default = null, $prefix = null)
    {
        return isset($_POST[$key])
            ? ($prefix ?: null) . $_POST[$key]
            : $default;
    }

    public function file($key)
    {
        $files = $_FILES;

        if (is_null($key)) {
            return $files;
        }

        foreach (explode('.', $key) as $segment) {
            if (isset($files[$segment])) {
                $files = $files[$segment];
            } else {
                return null;
            }
        }

        return $files;
      
    }

    public function all()
    {
        return $_POST;
    }
}
