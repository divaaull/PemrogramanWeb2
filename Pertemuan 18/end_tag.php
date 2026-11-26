<?php
// Contoh salah 3: beda tanda pembuka <?php dan <?
$syarat = true;
if ($syarat)
{
    echo "Statement 1 <br>";
    echo "Statement 2 <br>";
?>

<?
    echo "Statement 3 <br>";
    echo "Statement 4 <br>";
}
?>
