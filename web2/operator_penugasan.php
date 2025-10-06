<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operator Penugasan Aritmatika</title>
</head>
<body>
    <?php
        $total = 0;
        $buah = 25000;
        $ayam = 35000;
        $sayuran = 15000;

        $total += $buah;
        $total += $ayam;
        $total += $sayuran;

        var_dump($total);
    ?>
</body>
</html>