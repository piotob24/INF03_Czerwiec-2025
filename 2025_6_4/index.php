<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biuro turystyczne</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <nav>
        <ul>
            <li><a href="wczasy.html">Wczasy</a></li>
            <li><a href="wycieczki.html">Wycieczki</a></li>
            <li><a href="allinclusive.html">All inclusive</a></li>
        </ul>
    </nav>
    <main>
        <aside>
            <h3>Twój cel wyprawy</h3>
            <form action="index.php" method="POST">
                <label>
                    Miejsce wycieczki:<br>
                    <select name="miejsceWycieczki">
                    <?php
                        $conn = mysqli_connect("localhost", "root", "", "wyprawy");
                        $sql1 = "SELECT nazwa FROM `miejsca` ORDER BY nazwa ASC;";
                        $result1 = mysqli_query($conn, $sql1);
                        while ($row = mysqli_fetch_array($result1)) {
                            echo "<option value='{$row['nazwa']}'>{$row['nazwa']}</option>";
                        }
                    ?>
                    </select>
                </label>
                <br>
                <label>
                    Ile dorosłych?<br>
                    <input type="number" name="ileDoroslych">
                </label>
                <br>
                <label>
                    Ile dzieci?<br>
                    <input type="number" name="ileDzieci">
                </label>
                <br>
                <label>
                    Termin<br>
                    <input type="date" name="termin">
                </label>
                <br>
                <button name="submit">Symulacja ceny</button>
            </form>
            <h4>Koszt wycieczki</h4>
            <?php
                if (isset($_POST["submit"])) {
                    $miejsceWycieczki = $_POST["miejsceWycieczki"];
                    $ileDoroslych = $_POST["ileDoroslych"];
                    $ileDzieci = $_POST["ileDzieci"];
                    $termin = $_POST["termin"];
                    $sql2 = "SELECT cena FROM `miejsca` WHERE nazwa = '$miejsceWycieczki';";
                    $result2 = mysqli_query($conn, $sql2);
                    $row = mysqli_fetch_array($result2);
                    $cena = $row["cena"] * ($ileDoroslych + ($ileDzieci / 2));
                    echo "<p>W dniu: {$termin}</p>";
                    echo "<p>{$cena} złotych</p>";
                }
            ?>
        </aside>
        <section>
            <h3>Wycieczki</h3>
            <?php
                $sql3 = "SELECT nazwa, cena, link_obraz FROM `miejsca` WHERE link_obraz LIKE '0%';";
                $result3 = mysqli_query($conn, $sql3);
                while ($row = mysqli_fetch_array($result3)) {
                    echo "<div class='wycieczka'>
                        <img src='img/{$row['link_obraz']}' alt='zdjęcie z wycieczki'>
                        <h2>{$row['nazwa']}</h2>
                        <p>{$row['cena']}</p>
                    </div>";
                }
                mysqli_close($conn);
            ?>
        </section>
    </main>
    <footer>
        <p>Autor: 00000000000</p>
    </footer>
</body>
</html>