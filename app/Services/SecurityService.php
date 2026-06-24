<?php

namespace App\Services;

class SecurityService
{
    protected $secret;
    protected $cipher = 'aes-256-cbc';
    protected $iterations = 10000;
    protected $keyLength = 32; // 256 bits

    public function __construct()
    {
        $this->secret = config('app.api_encryption_secret', 'default_secret_change_me');
    }

    /**
     * Derive key using PBKDF2
     */
    protected function deriveKey($salt)
    {
        return hash_pbkdf2('sha256', $this->secret, $salt, $this->iterations, $this->keyLength, true);
    }

    /**
     * Encrypt data
     */
    public function encrypt($data)
    {
        $json = json_encode($data);
        $salt = random_bytes(16);
        $key = $this->deriveKey($salt);
        $iv = random_bytes(openssl_cipher_iv_length($this->cipher));
        
        $encrypted = openssl_encrypt($json, $this->cipher, $key, OPENSSL_RAW_DATA, $iv);
        
        return [
            'payload' => base64_encode($encrypted),
            'iv' => base64_encode($iv),
            'salt' => base64_encode($salt)
        ];
    }

    /**
     * Decrypt data
     */
    public function decrypt($payload, $iv, $salt)
    {
        $key = $this->deriveKey(base64_decode($salt));
        $decrypted = openssl_decrypt(
            base64_decode($payload), 
            $this->cipher, 
            $key, 
            OPENSSL_RAW_DATA, 
            base64_decode($iv)
        );

        return json_decode($decrypted, true);
    }
}
