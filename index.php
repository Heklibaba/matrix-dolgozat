<?php
require_once "Html.php";
require_once "Matrix.php";

Html::head();
Html::body();

$matrixObj = new Matrix();
$n = 10;

echo "<h2>1. feladat</h2>";
$data = $matrixObj->getSimpleArr($n, $n);


$min = 99;
$max = 0;
$sum = 0;
$sumDiv3 = 0;

foreach ($data as $row) {
    foreach ($row as $v) {
        $sum += $v;
        if ($v % 3 == 0) $sumDiv3 += $v;
        if ($v < $min) $min = $v;
        if ($v > $max) $max = $v;
    }
}

echo "<table>";
for ($i = 0; $i < $n; $i++) {
    echo "<tr>";
    for ($j = 0; $j < $n; $j++) {
        $value = $data[$i][$j];
        $class = [];

        if ($value == $min) $class[] = "min";
        elseif ($value == $max) $class[] = "max";
        elseif (Helper::isPrime($value)) $class[] = "prime";
        elseif (Helper::isEven($value)) $class[] = "even";

        echo "<td class='".implode(" ", $class)."'>$value</td>";
    }
    echo "</tr>";
}
echo "</table>";

echo "<p>A táblázatban szereplő számok összege: <b>$sum</b></p>";
echo "<p>A táblázatban szereplő, hárommal osztható számok összege: <b>$sumDiv3</b></p>";

echo "<hr>";
echo "<h2>2. feladat</h2>";
$data = $matrixObj->getRandomArr($n, $n);

$counts = array_fill(0, 100, 0);
$all = [];

$min = 99;
$max = 0;
$sum = 0;
$sumDiv3 = 0;
$primeCount = 0;

foreach ($data as $row) {
    foreach ($row as $v) {
        $sum += $v;
        if ($v % 3 == 0) $sumDiv3 += $v;

        if ($v < $min) $min = $v;
        if ($v > $max) $max = $v;

        if (Helper::isPrime($v)) $primeCount++;

        $counts[$v]++;
        $all[] = $v;
    }
}

arsort($counts);
$mostValue = array_key_first($counts);
$mostCount = $counts[$mostValue];

sort($all);
$secondMin = $all[1];
$secondMax = $all[count($all) - 2];

$missing = [];
for ($i = 0; $i < 100; $i++) {
    if ($counts[$i] == 0) {
        $missing[] = $i;
    }
}

echo "<table>";
for ($i = 0; $i < $n; $i++) {
    echo "<tr>";
    for ($j = 0; $j < $n; $j++) {
        $value = $data[$i][$j];
        $class = [];

        if ($value == $min) $class[] = "min";
        elseif ($value == $max) $class[] = "max";
        elseif ($value == $mostValue) $class[] = "most";
        elseif (Helper::isPrime($value)) $class[] = "prime";
        elseif (Helper::isEven($value)) $class[] = "even";

        echo "<td class='".implode(" ", $class)."'>$value</td>";
    }
    echo "</tr>";
}
echo "</table>";

echo "<p><b>Összeg:</b> $sum</p>";
echo "<p><b>Hárommal oszthatók összege:</b> $sumDiv3</p>";

echo "<p><b>Legtöbbször előforduló szám:</b> $mostValue ($mostCount db)</p>";
echo "<p><b>2. legkisebb szám:</b> $secondMin</p>";
echo "<p><b>2. legnagyobb szám:</b> $secondMax</p>";

echo "<p><b>Prím számok száma:</b> $primeCount</p>";

echo "<p><b>Hiányzó számok (0–99):</b><br>";
echo implode(", ", $missing);
echo "</p>";



echo "<hr>";
echo "<h2>3. feladat</h2>";

$data = $matrixObj->getUniqueRandomArr($n, $n);

$counts = array_fill(0, 100, 0);
$all = [];

$min = 99;
$max = 0;
$sumDiv3 = 0;
$primeCount = 0;

foreach ($data as $row) {
    foreach ($row as $v) {
        if ($v % 3 == 0) $sumDiv3 += $v;

        if ($v < $min) $min = $v;
        if ($v > $max) $max = $v;

        if (Helper::isPrime($v)) $primeCount++;

        $counts[$v]++;
        $all[] = $v;
    }
}

arsort($counts);
$mostValue = array_key_first($counts);
$mostCount = $counts[$mostValue];

sort($all);
$secondMin = $all[1];
$secondMax = $all[count($all) - 2];

$missing = [];
for ($i = 0; $i < 100; $i++) {
    if ($counts[$i] == 0) $missing[] = $i;
}

echo "<table>";
for ($i = 0; $i < $n; $i++) {
    echo "<tr>";
    for ($j = 0; $j < $n; $j++) {
        $value = $data[$i][$j];
        $class = [];

        if ($value == $min) $class[] = "min";
        elseif ($value == $max) $class[] = "max";
        elseif ($value == $mostValue) $class[] = "most";
        elseif (Helper::isPrime($value)) $class[] = "prime";
        elseif (Helper::isEven($value)) $class[] = "even";

        echo "<td class='".implode(" ", $class)."'>$value</td>";
    }
    echo "</tr>";
}
echo "</table>";

echo "<p><b>Hárommal oszthatók összege:</b> $sumDiv3</p>";
echo "<p><b>Legtöbbször előforduló szám:</b> $mostValue ($mostCount db)</p>";
echo "<p><b>2. legkisebb szám:</b> $secondMin</p>";
echo "<p><b>2. legnagyobb szám:</b> $secondMax</p>";
echo "<p><b>Prím számok száma:</b> $primeCount</p>";

echo "<p><b>Hiányzó számok (0–99):</b><br>";
echo implode(", ", $missing);
echo "</p>";

echo "<h3>Soronkénti statisztika</h3>";
echo "<table border='1' cellpadding='6'>
        <tr><th>Sor</th><th>Min</th><th>Max</th><th>Összeg</th><th>Prím összeg</th></tr>";

foreach ($data as $i => $row) {
    $minRow = min($row);
    $maxRow = max($row);
    $sumRow = array_sum($row);

    $primeSum = 0;
    foreach ($row as $v) {
        if (Helper::isPrime($v)) $primeSum += $v;
    }

    echo "<tr>
            <td>".($i+1).".</td>
            <td>$minRow</td>
            <td>$maxRow</td>
            <td>$sumRow</td>
            <td>$primeSum</td>
          </tr>";
}

echo "</table>";
Html::footer();