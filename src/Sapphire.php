<?php

declare(strict_types=1);

namespace rk\PhpSword;

/**
 * Sapphire II stream cipher ported from PySword pysword/sapphire.py.
 */
class Sapphire
{
    /** @var list<int> */
    private array $initialCards = [];

    private int $initialRsum = 0;

    /** @var list<int> */
    private array $cards = [];

    private int $rotor = 0;
    private int $ratchet = 0;
    private int $avalanche = 0;
    private int $lastPlain = 0;
    private int $lastCipher = 0;

    public function __construct(string $key)
    {
        if ($key !== '') {
            $this->initialize(array_values(unpack('C*', $key)), strlen($key));
        }
    }

    public function reset(): void
    {
        if ($this->initialCards !== []) {
            $this->cards = $this->initialCards;
            $this->rotor = $this->cards[1];
            $this->ratchet = $this->cards[3];
            $this->avalanche = $this->cards[5];
            $this->lastPlain = $this->cards[7];
            $this->lastCipher = $this->cards[$this->initialRsum];
        } else {
            $this->hashInit();
        }
    }

    public function encrypt(int $byte): int
    {
        $swapTemp = 0;

        $this->ratchet = ($this->ratchet + $this->cards[$this->rotor]) & 0xFF;
        $this->rotor = ($this->rotor + 1) & 0xFF;
        $swapTemp = $this->cards[$this->lastCipher];
        $this->cards[$this->lastCipher] = $this->cards[$this->ratchet];
        $this->cards[$this->ratchet] = $this->cards[$this->lastPlain];
        $this->cards[$this->lastPlain] = $this->cards[$this->rotor];
        $this->cards[$this->rotor] = $swapTemp;
        $this->avalanche = ($this->avalanche + $this->cards[$swapTemp]) & 0xFF;

        $this->lastCipher = $byte ^ $this->cards[($this->cards[$this->ratchet] + $this->cards[$this->rotor]) & 0xFF]
            ^ $this->cards[$this->cards[($this->cards[$this->lastPlain] + $this->cards[$this->lastCipher] + $this->cards[$this->avalanche]) & 0xFF]];
        $this->lastPlain = $byte;

        return $this->lastCipher;
    }

    public function decrypt(int $byte): int
    {
        $swapTemp = 0;

        $this->ratchet = ($this->ratchet + $this->cards[$this->rotor]) & 0xFF;
        $this->rotor = ($this->rotor + 1) & 0xFF;
        $swapTemp = $this->cards[$this->lastCipher];
        $this->cards[$this->lastCipher] = $this->cards[$this->ratchet];
        $this->cards[$this->ratchet] = $this->cards[$this->lastPlain];
        $this->cards[$this->lastPlain] = $this->cards[$this->rotor];
        $this->cards[$this->rotor] = $swapTemp;
        $this->avalanche = ($this->avalanche + $this->cards[$swapTemp]) & 0xFF;

        $this->lastPlain = $byte ^ $this->cards[($this->cards[$this->ratchet] + $this->cards[$this->rotor]) & 0xFF]
            ^ $this->cards[$this->cards[($this->cards[$this->lastPlain] + $this->cards[$this->lastCipher] + $this->cards[$this->avalanche]) & 0xFF]];
        $this->lastCipher = $byte;

        return $this->lastPlain;
    }

    public function decryptBytes(string $encryptedData): string
    {
        $this->reset();
        $decrypted = [];
        foreach (array_values(unpack('C*', $encryptedData)) as $byte) {
            $decrypted[] = $this->decrypt($byte);
        }

        return pack('C*', ...$decrypted);
    }

    /**
     * @param list<int> $key
     */
    private function initialize(array $key, int $keySize): void
    {
        if ($key === []) {
            $this->hashInit();

            return;
        }

        $this->cards = range(0, 255);
        $toSwap = 0;
        $keyPos = 0;
        $rsum = 0;
        for ($i = 255; $i >= 0; --$i) {
            [$toSwap, $rsum, $keyPos] = $this->keyrand($i, $key, $keySize, $rsum, $keyPos);
            $swapTemp = $this->cards[$i];
            $this->cards[$i] = $this->cards[$toSwap];
            $this->cards[$toSwap] = $swapTemp;
        }

        $this->rotor = $this->cards[1];
        $this->ratchet = $this->cards[3];
        $this->avalanche = $this->cards[5];
        $this->lastPlain = $this->cards[7];
        $this->lastCipher = $this->cards[$rsum];
        $this->initialCards = $this->cards;
        $this->initialRsum = $rsum;
    }

    /**
     * @param list<int> $userKey
     *
     * @return array{0: int, 1: int, 2: int}
     */
    private function keyrand(int $limit, array $userKey, int $keySize, int $rsum, int $keyPos): array
    {
        $u = $limit + 1;
        $retryLimiter = 0;
        $mask = 0;

        if ($limit === 0) {
            return [0, $rsum, $keyPos];
        }

        $mask = 1;
        while ($mask < $limit) {
            $mask = ($mask << 1) + 1;
        }

        while ($u > $limit) {
            $rsum = ($this->cards[$rsum] + $userKey[$keyPos]) & 0xFF;
            ++$keyPos;
            if ($keyPos >= $keySize) {
                $keyPos = 0;
                $rsum = ($rsum + $keySize) & 0xFF;
            }
            $u = $mask & $rsum;
            ++$retryLimiter;
            if ($retryLimiter > 11) {
                $u %= $limit;
            }
        }

        return [$u, $rsum, $keyPos];
    }

    private function hashInit(): void
    {
        $this->rotor = 1;
        $this->ratchet = 3;
        $this->avalanche = 5;
        $this->lastPlain = 7;
        $this->lastCipher = 11;
        $this->cards = range(255, 0);
    }
}
