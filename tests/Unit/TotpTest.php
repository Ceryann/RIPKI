<?php

namespace Tests\Unit;

use App\Services\Totp;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class TotpTest extends TestCase
{
    /**
     * Rahasia uji dari RFC 6238 ("12345678901234567890") dalam Base32.
     */
    private const RFC_SECRET = 'GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ';

    /**
     * @return array<string, array{int, string}>
     */
    public static function rfc6238Vectors(): array
    {
        // Vektor RFC 6238 (SHA-1) dipotong ke 6 digit terakhir.
        return [
            'T=59' => [59, '287082'],
            'T=1111111109' => [1111111109, '081804'],
            'T=1111111111' => [1111111111, '050471'],
            'T=1234567890' => [1234567890, '005924'],
            'T=2000000000' => [2000000000, '279037'],
            'T=20000000000' => [20000000000, '353130'],
        ];
    }

    #[DataProvider('rfc6238Vectors')]
    public function test_code_matches_rfc_6238_test_vectors(int $timestamp, string $expected): void
    {
        $this->assertSame($expected, (new Totp)->codeAt(self::RFC_SECRET, $timestamp));
    }

    public function test_generated_secret_is_base32_with_160_bits(): void
    {
        $totp = new Totp;
        $secret = $totp->generateSecret();

        $this->assertMatchesRegularExpression('/^[A-Z2-7]{32}$/', $secret);
        $this->assertNotSame($secret, $totp->generateSecret());
        $this->assertSame(6, strlen($totp->codeAt($secret, 1_700_000_000)));
    }

    public function test_verify_accepts_current_and_adjacent_steps_only(): void
    {
        $totp = new Totp;
        $now = 1_700_000_000;

        $current = $totp->stepAt($now);

        $this->assertSame($current, $totp->verify(self::RFC_SECRET, $totp->codeAt(self::RFC_SECRET, $now), $now));
        $this->assertSame($current - 1, $totp->verify(self::RFC_SECRET, $totp->codeAt(self::RFC_SECRET, $now - 30), $now));
        $this->assertSame($current + 1, $totp->verify(self::RFC_SECRET, $totp->codeAt(self::RFC_SECRET, $now + 30), $now));

        $this->assertNull($totp->verify(self::RFC_SECRET, $totp->codeAt(self::RFC_SECRET, $now - 120), $now));
        $this->assertNull($totp->verify(self::RFC_SECRET, $totp->codeAt(self::RFC_SECRET, $now + 120), $now));
    }

    public function test_verify_rejects_a_step_that_was_already_used(): void
    {
        $totp = new Totp;
        $now = 1_700_000_000;
        $code = $totp->codeAt(self::RFC_SECRET, $now);

        $step = $totp->verify(self::RFC_SECRET, $code, $now);

        $this->assertNotNull($step);
        $this->assertNull($totp->verify(self::RFC_SECRET, $code, $now, $step));
        $this->assertNull($totp->verify(self::RFC_SECRET, $code, $now + 29, $step));
    }

    public function test_verify_rejects_malformed_codes(): void
    {
        $totp = new Totp;
        $now = 1_700_000_000;
        $code = $totp->codeAt(self::RFC_SECRET, $now);

        $this->assertNull($totp->verify(self::RFC_SECRET, '', $now));
        $this->assertNull($totp->verify(self::RFC_SECRET, '12345', $now));
        $this->assertNull($totp->verify(self::RFC_SECRET, $code.'0', $now));
        $this->assertNull($totp->verify(self::RFC_SECRET, 'abcdef', $now));
    }

    public function test_verify_ignores_spaces_inside_the_code(): void
    {
        $totp = new Totp;
        $now = 1_700_000_000;
        $code = $totp->codeAt(self::RFC_SECRET, $now);

        $this->assertNotNull($totp->verify(self::RFC_SECRET, substr($code, 0, 3).' '.substr($code, 3), $now));
    }

    public function test_provisioning_uri_follows_the_google_authenticator_key_uri_format(): void
    {
        $uri = (new Totp)->provisioningUri('RIPKI Karier', 'budi@example.com', 'JBSWY3DPEHPK3PXP');

        $this->assertSame(
            'otpauth://totp/RIPKI%20Karier:budi%40example.com?secret=JBSWY3DPEHPK3PXP&issuer=RIPKI%20Karier&algorithm=SHA1&digits=6&period=30',
            $uri,
        );
    }

    public function test_format_secret_groups_characters_in_fours(): void
    {
        $this->assertSame('JBSW Y3DP EHPK 3PXP', (new Totp)->formatSecret('JBSWY3DPEHPK3PXP'));
    }

    public function test_invalid_secret_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new Totp)->codeAt('bukan-base32-!', 1_700_000_000);
    }
}
