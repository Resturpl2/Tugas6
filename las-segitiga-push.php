<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hitung Luas Segitiga</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f6fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background: white;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 300px;
            text-align: center;
        }
        h2 {
            margin-bottom: 15px;
            color: #333;
        }
        input[type="text"] {
            width: 90%;
            padding: 8px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        input[type="submit"] {
            background: #4CAF50;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
        }
        input[type="submit"]:hover {
            background: #45a049;
        }
        .result {
            margin-top: 15px;
            padding: 10px;
            background: #eafbea;
            border: 1px solid #b6e2b6;
            border-radius: 6px;
            color: #2e7d32;
            font-weight: bold;
        }
        .error {
            margin-top: 15px;
            padding: 10px;
            background: #ffebee;
            border: 1px solid #ef9a9a;
            border-radius: 6px;
            color: #c62828;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Hitung Luas Segitiga</h2>
        <form method="POST">
            <input type="text" name="alas" placeholder="Masukkan alas"><br>
            <input type="text" name="tinggi" placeholder="Masukkan tinggi"><br>
            <input type="submit" value="Hitung">
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $alas = $_POST['alas'];
            $tinggi = $_POST['tinggi'];

            if (is_numeric($alas) && is_numeric($tinggi)) {
                $luas = 0.5 * $alas * $tinggi;
                echo "<div class='result'>Luas segitiga dengan alas $alas dan tinggi $tinggi adalah: <br><b>$luas</b></div>";
            } else {
                echo "<div class='error'>Harap masukkan angka yang valid.</div>";
            }
        }
        ?>
    </div>
</body>
</html>
