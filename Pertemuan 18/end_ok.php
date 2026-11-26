<?php
// Solusi: tutup semua kurung kurawal } dan konsisten pakai <?php
$a = 5;
if ($a > 1)
{
    echo "Nilai A lebih dari 1 <br>";
}

echo "<hr>";

$syarat = true;
if ($syarat)
{
    echo "Statement 1 <br>";
    echo "Statement 2 <br>";
?>

<?php
    echo "Statement 3 <br>";
    echo "Statement 4 <br>";
}
?>
