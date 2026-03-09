<?php

namespace App\Services;

use ParagonIE\ConstantTime\Base32;

/**
 * TOTP (Time-based One-Time Password) Service
 * Implements RFC 6238 for generating and validating TOTP codes
 */
class TwoFactorService
{
    private const INTERVAL = 30; // seconds
    private const DIGITS = 6; // code length

    /**
     * Generate a new TOTP secret
     */
    public static function generateSecret(): string
    {
        // Generate 20 random bytes (160 bits)
        $randomBytes = random_bytes(20);

        // For Base32, we use a simple implementation if ParagonIE not available
        return Base32::encode($randomBytes);
    }

    /**
     * Get the current TOTP code for a secret
     */
    public static function getCurrentCode(string $secret): string
    {
        $time = floor(now()->timestamp / self::INTERVAL);
        return static::generateCode($secret, $time);
    }

    /**
     * Verify a TOTP code
     * Allows for time drift (±1 interval) to account for clock skew
     */
    public static function verifyCode(string $secret, string $code, int $timeDrift = 1): bool
    {
        $time = floor(now()->timestamp / self::INTERVAL);

        // Check current interval
        if (static::generateCode($secret, $time) === $code) {
            return true;
        }

        // Check previous intervals (for clock skew tolerance)
        for ($i = 1; $i <= $timeDrift; $i++) {
            if (static::generateCode($secret, $time - $i) === $code) {
                return true;
            }
            if (static::generateCode($secret, $time + $i) === $code) {
                return true;
            }
        }

        return false;
    }

    /**
     * Generate a recovery code for backup
     */
    public static function generateRecoveryCodes(int $count = 8): array
    {
        $codes = [];
        for ($i = 0; $i < $count; $i++) {
            $codes[] = strtoupper(bin2hex(random_bytes(4)));
        }
        return $codes;
    }

    /**
     * Generate a QR code URL for Google Authenticator
     */
    public static function getQrCodeUrl(
        string $secret,
        string $email,
        string $appName = 'Klinik App'
    ): string {
        $label = urlencode("{$appName} ({$email})");
        $encodedSecret = urlencode($secret);

        return "otpauth://totp/{$label}?secret={$encodedSecret}&issuer=" . urlencode($appName);
    }

    /**
     * Generate TOTP code using HMAC-SHA1
     */
    private static function generateCode(string $secret, int $time): string
    {
        // Decode the secret from Base32
        $secretBytes = Base32::decode($secret);

        // Pack time into 8 bytes (big-endian)
        $timeBytes = pack('N2', 0, $time);

        // Generate HMAC-SHA1
        $hmac = hash_hmac('sha1', $timeBytes, $secretBytes, true);

        // Extract dynamic binary code
        $offset = ord($hmac[19]) & 0x0f;
        $code = (
            ((ord($hmac[$offset]) & 0x7f) << 24) |
            ((ord($hmac[$offset + 1]) & 0xff) << 16) |
            ((ord($hmac[$offset + 2]) & 0xff) << 8) |
            (ord($hmac[$offset + 3]) & 0xff)
        );

        // Generate 6-digit code
        return str_pad($code % pow(10, self::DIGITS), self::DIGITS, '0', STR_PAD_LEFT);
    }
}
