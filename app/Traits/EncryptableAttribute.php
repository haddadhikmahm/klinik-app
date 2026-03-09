<?php

namespace App\Traits;

use Illuminate\Support\Facades\Crypt;

/**
 * EncryptableAttribute Trait
 * Automatically encrypt/decrypt sensitive attributes like diagnosis
 */
trait EncryptableAttribute
{
    /**
     * List of attributes to encrypt
     * Should be overridden in models
     */
    protected $encrypted = [];

    /**
     * Get an encrypted attribute
     */
    public function getAttribute($key)
    {
        $value = parent::getAttribute($key);

        if ($value && in_array($key, $this->encrypted)) {
            try {
                return Crypt::decryptString($value);
            } catch (\Exception $e) {
                // If decryption fails, return as is
                return $value;
            }
        }

        return $value;
    }

    /**
     * Set an encrypted attribute
     */
    public function setAttribute($key, $value)
    {
        if ($value && in_array($key, $this->encrypted)) {
            try {
                $value = Crypt::encryptString($value);
            } catch (\Exception $e) {
                // If encryption fails, store as is
            }
        }

        return parent::setAttribute($key, $value);
    }
}
