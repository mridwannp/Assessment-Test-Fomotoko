<?php

// define map
$map = [
    "########",
    "#......#",
    "#.###..#",
    "#...#.##",
    "#X#....#",
    "########"
];

// cari posisi awal x
$startY = 0;
$startX = 0;

foreach ($map as $rowIndex => $row) {
    $colIndex = strpos($row, 'X');
    if ($colIndex !== false) {
        $startY = $rowIndex;
        $startX = $colIndex;
        break;
    }
}

$A = 1;
$B = 2;
$C = 1;

function cariLokasiItem($map, $startX, $startY, $A, $B, $C) {
    // navigasi a, b, c
    $currY = $startY - $A;
    $currX = $startX + $B;
    $currY = $currY + $C;

    $kemungkinan = [];

    // cek titik akhir
    if (isset($map[$currY][$currX]) && $map[$currY][$currX] === '.') {
        $kemungkinan[] = ["row" => $currY, "col" => $currX];
        
        $map[$currY][$currX] = '$';
    }

    return [$map, $kemungkinan];
}

list($updatedMap, $hasil) = cariLokasiItem($map, $startX, $startY, $A, $B, $C);

// probabilitas lokasi titik
echo "Koordinat Probabilitas Item:\n";
print_r($hasil);

// visualisasi map
echo "\nVisualisasi Grid:\n";
foreach ($updatedMap as $row) {
    echo $row . "\n";
}
?>