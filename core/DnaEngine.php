<?php

class DnaEngine {

    private const VALID_BASES = ['A', 'T', 'G', 'C'];

    private const COMPLEMENT_MAP = [
        'A' => 'T',
        'T' => 'A',
        'G' => 'C',
        'C' => 'G'
    ];

    public static function validate(string $sequence): bool {

        if (empty($sequence)) {
            return false;
        }

        $sequence = strtoupper($sequence);

        for ($i = 0; $i < strlen($sequence); $i++) {
            if (!in_array($sequence[$i], self::VALID_BASES)) {
                return false;
            }
        }

        return true;
    }

    public static function complement(string $sequence): string {

        $sequence = strtoupper($sequence);
        $result = '';

        foreach (str_split($sequence) as $base) {
            $result .= self::COMPLEMENT_MAP[$base];
        }

        return $result;
    }

    public static function transcription(string $sequence): string {

        return str_replace('T', 'U', strtoupper($sequence));
    }

    public static function mutation(string $sequence): string {

        $sequence = strtoupper($sequence);

        $index = rand(0, strlen($sequence) - 1);
        $currentBase = $sequence[$index];

        $possibleBases = array_diff(self::VALID_BASES, [$currentBase]);
        $newBase = $possibleBases[array_rand($possibleBases)];

        $sequence[$index] = $newBase;

        return $sequence;
    }
}