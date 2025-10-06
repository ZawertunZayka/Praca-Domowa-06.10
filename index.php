<?php
$mnoz = 5;

// 1. Liczby od 1 do 10
for ($z = 1; $z < 10; $z++) {
    echo "liczby od 1 do 10 to: " . $z . "<br>";
}
echo "<br>";

// 2. Liczby parzyste od 2 do 20
for ($x = 2; $x < 20; $x += 2) {
    echo "liczby parzysto to: " . $x . "<br>";
}
echo "<br>";

// 3. Tabliczka mnożenia na 5
for ($c = 1; $c < 11; $c++) {
    echo "tablyczka mnoznenia na 5 to: " . $c * $mnoz . "<br>";
}
echo "<br>";

// 4. Suma od 1 do 100
for ($suma = 0, $i = 1; $i <= 100; $suma += $i++);
echo "syma od 1 do 100 to: " . $suma . "<br><br>";

// 5. Liczby do kwadratu od 1 do 10
for ($b = 1; $b <= 10; $b++) {
    echo "liczby do kwadratu od 1 do 10 to: " . $b * $b . "<br>";
}
echo "<br>";

// 6. Odwrotne liczenie 10 → 1
for ($i = 10; $i >= 1; $i--) {
    echo "odwrotne liczenie: " . $i . "<br>";
}
echo "<br>";

// 7. 10 gwiazdek w jednej linii
for ($i = 1; $i <= 10; $i++) {
    echo "*";
}
echo "<br><br>";

// 8. Prostokąt z gwiazdek 4x6
for ($wiersz = 1; $wiersz <= 4; $wiersz++) {
    for ($kolumna = 1; $kolumna <= 6; $kolumna++) {
        echo "*";
    }
    echo "<br>";
}
echo "<br>";

// RZUTOWANIE

// 9. Liczba zmiennoprzecinkowa → całkowita
$liczba = 12.78;
$calkowita = (int)$liczba;
echo "rzutowanie 12.78 na int: " . $calkowita . "<br><br>";

// 10. Napis z liczbą → integer
$liczba = "123abc";
$wynik = (int)$liczba;
echo "rzutowanie '123abc' na int: " . $wynik . "<br><br>";

// 11. Napis → float
$tekst = "45.67";
$wynik = (float)$tekst;
echo "rzutowanie '45.67' na float: " . $wynik . "<br><br>";

// 12. Liczba całkowita → string
$x = 200;
$napis = (string)$x;
echo "rzutowanie 200 na string: ";
var_dump($napis);
echo "<br><br>";

// 13. Wartości logiczne → liczby
$true = (int)true;
$false = (int)false;
echo "rzutowanie true na int: " . $true . "<br>";
echo "rzutowanie false na int: " . $false . "<br><br>";

// 14. Null → różne typy
$wartosc = null;
$na_string = (string)$wartosc;
$na_int = (int)$wartosc;
$na_bool = (bool)$wartosc;

echo "null na string: ";
var_dump($na_string);
echo "<br>";

echo "null na int: ";
var_dump($na_int);
echo "<br>";

echo "null na bool: ";
var_dump($na_bool);
echo "<br>";
?>