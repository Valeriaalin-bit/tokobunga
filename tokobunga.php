<?php 
//1. hanya satu kondisi positif
$belanja = 85000; 
if ($belanja >=70000 && $belanja <=90000) {
    $diskon = $belanja * 0.08;
    $total_bayar = $belanja - $diskon;

    echo "total belanja : Rp" . $belanja . "<br>";
    echo "diskon 8%:Rp" . $total_bayar;
}
?>

<br>
<br>

<?php
//2. hanya satu kondisi negatif 
$berlangganan = false ; //status pelanggan (true= berlangganan, false=tidak berlangganan)
if (!$berlangganan) {
    echo "pelanggan tidak berlangganan.<br>";
    echo "pelanggan tidak mendapatkan tambahan diskon langganan";
}
   ?>

<br>
<br>

<?php
//3. dua kondisi 
$belanja = 60000; //total belanja pelanggan
if ($belanja >= 50000) {
    $diskon = $belanja * 0.05;
    $total = $belanja - $diskon; 
    
    echo "total belanja : Rp" . $belanja . "<br>";
    echo "diskon 5%:Rp" . $diskon . "<br>";
    echo "total bayar: Rp" . $total;
} 
else {
    echo "total belanja : Rp" . $belanja . "<br>";
    echo "pelanggan tidak mendapatkan diskon";
}
?>

<br>
<br>

<?php
//4. lebih dari dua kondisi
$belanja = 200000; 
if ($belanja > 350000){
    $diskon = 0.25;
}

else if ($belanja > 250000) {
    $diskon = 0.20;
}
else if ($belanja > 150000) {
    $diskon = 0.15;
}
else if ($belanja > 100000) {
    $diskon = 0.10;
}
else if ($belanja > 50000) {
    $diskon = 0.05;
}
else {
    $diskon = 0;
}
$jumlah_diskon = $belanja * $diskon;
$total = $belanja - $jumlah_diskon;

echo "total belanja : Rp" . $belanja . "<br>";
echo "diskon : Rp" . $jumlah_diskon . "<br>";
echo "total bayar : Rp" . $total;
?>

<br>
<br>
<?php
//5. kondisi nested (bersarang)
$belanja = 300000;
$sering_langganan = true;

if ($sering_langganan) {
    if ($belanja > 200000) {
    echo "pelanggan mendapatkan bonus poin istimewa";
    }
    else {
        echo "pelanggan mendapatkan poin biasa";
    }
    }
?>

<br>
<br>

<?php
//6. menggunakan AND
$belanja = 350000;
$member = true; 

if ($belanja > 300000 && $member == true) {
    $diskon = $belanja * 0.15;
    $total = $belanja - $diskon;

    echo "total belanja : Rp" . $belanja . "<br>";
    echo "diskon member 15% : Rp" . $diskon . "<br>";
    echo "total bayar : Rp" . $total;
}
else {
    echo "total belanja : Rp" . $belanja . "<br>";
    echo "pelanggan tidak mendapatkan diskon member";
}
?>

<br>
<br>

<?php
//7. menggunakan OR
$hari = "sabtu";

if ($hari == "senin" || $hari == "jumat") {
   echo "pelanggan mendapatkan promo tambahan dari toko.";
} else {
    echo "tidak ada promo tambahan.";
}
?>

