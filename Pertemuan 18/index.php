<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pertemuan 18 - Error Handling 3</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 850px; margin: 30px auto; padding: 0 20px; background: #f5f7fa; color: #222; }
        h1 { color: #1a365d; border-bottom: 2px solid #2b6cb0; padding-bottom: 10px; }
        .card { background: #fff; border: 1px solid #d9e2ec; border-radius: 8px; padding: 14px 18px; margin-bottom: 14px; }
        .card h2 { margin-top: 0; font-size: 1.1rem; color: #2b6cb0; }
        ul { margin: 6px 0 0; padding-left: 20px; }
        li { margin: 5px 0; }
        a { text-decoration: none; color: #2b6cb0; font-weight: bold; }
        a:hover { text-decoration: underline; }
        .err { background: #fed7d7; color: #9b2c2c; padding: 2px 6px; border-radius: 4px; font-size: 0.8rem; margin-left: 6px; }
        .ok { background: #c6f6d5; color: #22543d; padding: 2px 6px; border-radius: 4px; font-size: 0.8rem; margin-left: 6px; }
        .info { background: #bee3f8; color: #2a4365; padding: 2px 6px; border-radius: 4px; font-size: 0.8rem; margin-left: 6px; }
    </style>
</head>
<body>
    <h1>Pertemuan 18: Error Handling 3</h1>

    <div class="card">
        <h2>1. Unexpected T_ELSE</h2>
        <ul>
            <li><a href="else_err.php" target="_blank">else_err.php</a> <span class="err">Error</span></li>
            <li><a href="else_ok1.php" target="_blank">else_ok1.php</a> <span class="ok">Solusi 1</span></li>
            <li><a href="else_ok2.php" target="_blank">else_ok2.php</a> <span class="ok">Solusi 2</span></li>
        </ul>
    </div>

    <div class="card">
        <h2>2. Call to Undefined Function</h2>
        <ul>
            <li><a href="func_err.php" target="_blank">func_err.php</a> <span class="err">Error</span></li>
            <li><a href="func_ok1.php" target="_blank">func_ok1.php</a> <span class="ok">Solusi Include (function.php)</span></li>
            <li><a href="func_ok2.php" target="_blank">func_ok2.php</a> <span class="ok">Solusi 1 File</span></li>
        </ul>
    </div>

    <div class="card">
        <h2>3. Unexpected $end</h2>
        <ul>
            <li><a href="end_if.php" target="_blank">end_if.php</a> <span class="err">Error IF tanpa }</span></li>
            <li><a href="end_while.php" target="_blank">end_while.php</a> <span class="err">Error WHILE tanpa }</span></li>
            <li><a href="end_tag.php" target="_blank">end_tag.php</a> <span class="err">Error Tag &lt;?php vs &lt;?</span></li>
            <li><a href="end_ok.php" target="_blank">end_ok.php</a> <span class="ok">Solusi</span></li>
        </ul>
    </div>

    <div class="card">
        <h2>4. Notice: Undefined Variable / Index</h2>
        <ul>
            <li><a href="var_err.php" target="_blank">var_err.php</a> <span class="err">Undefined Variable</span></li>
            <li><a href="idx_err.php" target="_blank">idx_err.php</a> <span class="err">Undefined Index ($_GET)</span></li>
            <li><a href="var_ok1.php?test=0" target="_blank">var_ok1.php</a> <span class="ok">Solusi Definisi &amp; isset</span></li>
            <li><a href="var_ok2.php" target="_blank">var_ok2.php</a> <span class="ok">Solusi error_reporting</span></li>
        </ul>
    </div>

    <div class="card">
        <h2>5. Maximum Execution Time Exceeded</h2>
        <ul>
            <li><a href="time_err.php" target="_blank">time_err.php</a> <span class="err">Simulasi Error (2 detik)</span></li>
            <li><a href="time_ok.php" target="_blank">time_ok.php</a> <span class="ok">Solusi</span></li>
        </ul>
    </div>

    <div class="card">
        <h2>6. Upload File &amp; php.ini</h2>
        <ul>
            <li><a href="upload.php" target="_blank">upload.php</a> <span class="info">Form Upload &amp; Cek Batas</span></li>
            <li><a href="panduan.txt" target="_blank">panduan.txt</a> <span class="info">Panduan php.ini</span></li>
        </ul>
    </div>
</body>
</html>
