<?php
function segitiga($x, $a, $b, $c) {
    if ($x <= $a || $x >= $c) return 0;
    if ($x == $b) return 1;
    if ($x > $a && $x < $b) return ($x - $a) / ($b - $a);
    return ($c - $x) / ($c - $b);
}

function harga_z($rule) {
    $harga = [
        1 => 80000, 2 => 70000, 3 => 60000, 4 => 40000,
        5 => 45000, 6 => 65000, 7 => 50000, 8 => 55000
    ];
    return $harga[$rule];
}

function fuzzy_sukamoto($kualitas, $berat, $permintaan) {
    $rules = [];

    $rules[3] = segitiga($kualitas, 3, 5, 7);
    $rules[6] = segitiga($kualitas, 6, 8, 10);
    $rules[8] = 0.5; // fallback

    $numerator = 0;
    $denominator = 0;

    foreach ($rules as $r => $alpha) {
        if ($alpha > 0) {
            $z = harga_z($r);
            $numerator += $alpha * $z;
            $denominator += $alpha;
        }
    }

    $hasil = $denominator > 0 ? $numerator / $denominator : 0;

    return [
        'harga' => $hasil,
        'rules' => $rules
    ];
}
