<?php
/**
 * Helper JWT buatan sendiri untuk endpoint API mobile SIMPEG.
 *
 * SENGAJA RENTAN (baseline lab) — mendemonstrasikan tiga kelemahan JWT klasik
 * sekaligus di satu tempat (lihat langkah_pengujian_kerentanan_dan_patching.md §13):
 *   - CWE-347 Improper Verification of Cryptographic Signature  -> decode() mempercayai
 *     klaim "alg" dari token, termasuk "none" yang membuat tanda tangan tidak diperiksa.
 *   - CWE-321 Hard-coded Cryptographic Key                      -> SECRET ditanam di kode & lemah.
 *   - CWE-613 Insufficient Session/Token Expiration             -> tidak ada klaim exp sama sekali.
 *
 * JANGAN dipakai di produksi. Versi aman ada di §13.5 dokumen.
 */

class Jwt
{
    /** CWE-321: kunci HMAC ditanam di kode sumber dan sangat lemah/mudah ditebak. */
    private const SECRET = 'secret';

    private static function b64urlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private static function b64urlDecode(string $data): string
    {
        return base64_decode(strtr($data, '-_', '+/'));
    }

    /**
     * Terbitkan token untuk klien API. CWE-613: tidak menambahkan klaim `exp`,
     * sehingga token berlaku selamanya sekali diterbitkan.
     */
    public static function issue(array $payload): string
    {
        $header = ['typ' => 'JWT', 'alg' => 'HS256'];

        $segments = [
            self::b64urlEncode(json_encode($header)),
            self::b64urlEncode(json_encode($payload)),
        ];

        $signingInput = implode('.', $segments);
        $signature = hash_hmac('sha256', $signingInput, self::SECRET, true);
        $segments[] = self::b64urlEncode($signature);

        return implode('.', $segments);
    }

    /**
     * CWE-347: algoritma diambil dari header token (dikendalikan penyerang).
     * Bila alg = "none", payload dikembalikan TANPA verifikasi tanda tangan apa pun.
     * Tidak ada pemeriksaan `exp` (CWE-613).
     */
    public static function decode(string $token): array|false
    {
        $parts = explode('.', $token);
        if (count($parts) < 2) {
            return false;
        }

        [$h, $p] = $parts;
        $header = json_decode(self::b64urlDecode($h), true);
        $payload = json_decode(self::b64urlDecode($p), true);

        if (!is_array($header) || !is_array($payload)) {
            return false;
        }

        $alg = $header['alg'] ?? 'none';

        // RENTAN: "none" lolos tanpa verifikasi -> token bisa dipalsukan bebas.
        if ($alg === 'none') {
            return $payload;
        }

        $signingInput = $h . '.' . $p;
        $expected = self::b64urlEncode(hash_hmac('sha256', $signingInput, self::SECRET, true));
        $given = $parts[2] ?? '';

        if ($expected === $given) {
            return $payload;
        }

        return false;
    }
}
