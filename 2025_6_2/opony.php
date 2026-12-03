<?php
    header("refresh: 10;");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OPONY</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <main>
        <aside>
            <?php 
                $conn = mysqli_connect("localhost", "root", "", "opony");
                $sql1 = "SELECT * FROM `opony` ORDER BY cena ASC LIMIT 10;";
                $result1 = mysqli_query($conn, $sql1);
                while($row = mysqli_fetch_array($result1)) {
                    echo "<div class='opona'>";
                    if ($row['sezon'] == 'letnia') {
                        echo "<img src='lato.png'>";
                    } else if ($row['sezon'] == 'zimowa') {
                        echo "<img src='zima.png'>";
                    } else if ($row['sezon'] == 'uniwersalna') {
                        echo "<img src='uniwer.png'>";
                    }
                    echo "<h4>Opona: {$row['producent']} {$row['model']}</h4>";
                    echo "<h3>Cena: {$row['cena']}</h3>";
                    echo "</div>";
                }
            ?>

            <p><a href="https://opona.pl/">więcej ofert</a></p>
        </aside>
        <div class="container">
            <section id="sect1">
                <img src="opona.png" alt="Opona">
                <h2>Opona dnia</h2>
                <?php 
                    $sql2 = "SELECT `producent`, `model`, `sezon`, `cena` FROM `opony` WHERE `nr_kat` = 9;";
                    $result2 = mysqli_query($conn, $sql2);
                    while($row = mysqli_fetch_array($result2)) {
                        echo "<h2>{$row['producent']} model {$row['model']}</h2>";
                        echo "<h2>Sezon {$row['sezon']}</h2>";
                        echo "<h2>Tylko {$row['cena']} zł!</h2>";
                    }
                ?>
            </section>
            <section id="sect2">
                <h2>Najnowsze zamówienie</h2>
                <?php 
                    $sql3 = "SELECT id_zam, ilosc, opony.model, opony.cena FROM `zamowienie` JOIN opony ON zamowienie.nr_kat = opony.nr_kat ORDER BY RAND() LIMIT 1;";
                    $result3 = mysqli_query($conn, $sql3);
                    $row = mysqli_fetch_array($result3);
                    $value = $row['ilosc'] * $row['cena'];
                    echo "<h2>{$row['id_zam']} {$row['ilosc']} sztuki modelu {$row['model']}</h2>";
                    echo "<h2>Wartość zamówienia $value zł</h2>";
                    mysqli_close($conn);
                ?>
            </section>
        </div>
    </main>
    <footer>
        <p>Stronę wykonał: 00000000000</p>
    </footer>
</body>
</html>