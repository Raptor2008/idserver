<?php
class EnvLoader {
    private static $loaded = false;
    
    public static function load($path) {
        if (self::$loaded) return;
        
        if (!file_exists($path)) return;

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);

            if ($line === '' || $line[0] === '#') continue;

            if (strpos($line, '=') !== false) {
                list($key, $value) = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value, " \t\n\r\0\x0B\"'");
                $_ENV[$key] = $value;
            }
        }
        
        self::$loaded = true;
    }
}
?>