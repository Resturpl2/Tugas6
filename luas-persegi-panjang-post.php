<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hitung Luas Persegi Panjang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: white;
            padding: 25px 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            width: 320px;
            text-align: center;
            animation: fadeIn 0.8s ease;
        }
        h2 {
            margin-bottom: 15px;
            color: #333;
        }
        input[type="text"] {
            width: 90%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
        }
        input[type="submit"] {
            background: #4CAF50;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            font-weight: bold;
        }
        input[type="submit"]:hover {
            background: #43a047;
        }
        .result {
            margin-top: 15px;
            padding: 12px;
            background: #e3fbe3;
            border: 1px solid #a5d6a7;
            border-radius: 8px;
            color: #2e7d32;
            font-weight: bold;
        }
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(-20px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Hitung Luas Persegi Panjang</h2>
        <form method="POST">
            <input type="text" name="angka1" placeholder="Masukkan panjang"><br>
            <input type="text" name="angka2" placeholder="Masukkan lebar"><br>
            <input type="submit" value="Hitung">
        </form>

        <?php
        if (isset($_POST['angka2']) && isset($_POST['angka1'])) {
            $panjang = $_POST['angka1'];
            $lebar = $_POST['angka2'];
            if (is_numeric($panjang) && is_numeric($lebar)) {
                $luas = $panjang * $lebar;
                echo "<div class='result'>Luas Persegi Panjang = <br><b>$luas</b></div>";
            } else {
                echo "<div class='result' style='color:#c62828; background:#ffebee; border:1px solid #ef9a9a;'>Harap masukkan angka yang valid.</div>";
            }
        }
        ?>
    </div>
</body>
</html>
