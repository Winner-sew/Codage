<?php

const VALID_BASES = ['A','T','G','C'];

function mutateDNA($sequence) {

    if (empty($sequence)) {
        return $sequence;
    }

    $position = rand(0, strlen($sequence) - 1);

    $currentBase = $sequence[$position];

    do {
        $newBase = VALID_BASES[array_rand(VALID_BASES)];
    } while ($newBase === $currentBase);

    $sequence[$position] = $newBase;

    return $sequence;
}
function isValidDNA($sequence) {
    return preg_match('/^[ATGC]+$/', $sequence);
}

function synthesizeComplement($sequence) {

    $complement = "";

    for ($i = 0; $i < strlen($sequence); $i++) {

        switch ($sequence[$i]) {

            case 'A':
                $complement .= 'T';
                break;

            case 'T':
                $complement .= 'A';
                break;

            case 'G':
                $complement .= 'C';
                break;

            case 'C':
                $complement .= 'G';
                break;
        }
    }

    return $complement;
}
function transcribeDNA($sequence) {
    
    // Vérifier si c'est déjà de l'ARN (contient U)
    if (strpos($sequence, 'U') !== false) {
        return false; // Indique que ce n'est pas possible
    }
    
    $arn = "";
    
    for ($i = 0; $i < strlen($sequence); $i++) {
        if ($sequence[$i] === 'T') {
            $arn .= 'U';
        } else {
            $arn .= $sequence[$i];
        }
    }
    
    return $arn;
}
function calculateGCContent($sequence) {

    if (empty($sequence)) {
        return 0;
    }

    $gCount = substr_count($sequence, 'G');
    $cCount = substr_count($sequence, 'C');
    $length = strlen($sequence);

    $gcContent = (($gCount + $cCount) / $length) * 100;

    return round($gcContent, 2);
}