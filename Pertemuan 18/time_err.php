<?php
// Simulasi Maximum execution time exceeded (diset 2 detik agar cepat terlihat)
set_time_limit(2);

echo "Menjalankan loop > 2 detik...<br>";
flush();

while (true) {
    $x = 1 + 1;
}
?>
