<?php


if (!function_exists('app_env')) {
    function app_env(string $key, ?string $default = null): ?string
    {
        $value = $_ENV[$key] ?? getenv($key);

        if ($value === false || $value === null) {
            return $default;
        }

        return (string) $value;
    }
}

$envFile = __DIR__ . '/.env';

if (is_file($envFile)) {
    $settings = parse_ini_file($envFile, false, INI_SCANNER_RAW);

    if ($settings === false) {
        throw new RuntimeException('Unable to read the .env configuration file.');
    }

    foreach ($settings as $key => $value) {
        $key = (string) $key;
        $value = (string) $value;

        // Do not overwrite environment variables configured by the server.
        if (getenv($key) === false) {
            putenv($key . '=' . $value);
            $_ENV[$key] = $value;
        } else {
            $_ENV[$key] = (string) getenv($key);
        }
    }
}
