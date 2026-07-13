<?php

class Encrypter
{
    private static $method = 'AES-256-CBC';

    private static function getKey()
    {
        $key = isset($_ENV['TOKEN_KEY']) ? $_ENV['TOKEN_KEY'] : 'F2FB68511A2DAEB1B5AC66F8FA92D';
        return hash('sha256', $key, true);
    }

    public static function encrypt($data)
    {
        if (empty($data)) return $data;
        $key = self::getKey();
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length(self::$method));
        $encrypted = openssl_encrypt($data, self::$method, $key, 0, $iv);
        return base64_encode($iv . $encrypted);
    }

    public static function decrypt($data)
    {
        if (empty($data)) return $data;
        $key = self::getKey();
        $decoded = base64_decode($data, true);
        
        // Si no es un base64 estricto, asumimos texto plano legacy
        if ($decoded === false) return $data; 
        
        $iv_len = openssl_cipher_iv_length(self::$method);
        
        // Si la longitud decodificada es menor al IV requerido, asumimos texto plano legacy
        if (strlen($decoded) < $iv_len) return $data; 
        
        $iv = substr($decoded, 0, $iv_len);
        $encrypted = substr($decoded, $iv_len);
        $decrypted = openssl_decrypt($encrypted, self::$method, $key, 0, $iv);
        
        // Si la desencriptación falla, devolvemos el original asumiendo texto plano legacy
        return $decrypted !== false ? $decrypted : $data; 
    }
}
