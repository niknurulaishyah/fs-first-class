<?php
/*
Full Stack Web Development
NIK NURUL AISHYAH BINTI NIK MOHD JAFRI 

Activity : My first PHP project

*/

// This line prints a message to the browser
echo "Hello World!";

# You can also include HTML tags inside echo
echo "<h1>Welcome to PHP Programming</h1>";
echo "<br>";
echo "<h2>Selamat Datang</h2>";

echo "<hr>";

$nama = "AISHYAH";
$umur = 19;
$berat = 20.9;
$isStudent = true;

//Display output
echo $nama . "<br>";
echo $umur . "<br>";
echo $berat . "<br>";
echo $isStudent;

echo "<hr>";

$nama = "NIK";

echo "Name$nama";
echo 'Name$nama';

echo "<hr>";

// Defining costant
define ("SITE_URL","http://pkt.mypolycc.edu.my") . "<br>";

//Using costant
echo 'Thank you for visiting - ' . SITE_URL;

echo "<hr>";

// 1.Defining a Constant (fixed value)
define("TAX_RATE", 0.06); //6% Sales Tax

// 2.Declaring Variable (Can change)
$itemName = "Laptop";
$price = 2500;

// 3.Calculation
$totalTax = $price * TAX_RATE;
$totalPrice = $price + $totalTax;

// 4.Output
echo "Item: " . $itemName . "<br>";
echo "Base Price: RM " . $price . "<br>";
echo "Total with Tax: RM " . $totalPrice;

?>

