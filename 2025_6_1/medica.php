<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Przychodnia Medica</title>
    <link rel="shortcut icon" href="obraz2.png" type="image/x-icon">
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Abonamenty w przychodni Medica</h1>
    </header>
    <article>
        <?php 
            $conn = mysqli_connect("localhost", "root", "", "5td_medica");
            $sql1 = "SELECT `nazwa`,`cena`,`opis` FROM `abonamenty`;";
            $result1 = mysqli_query($conn, $sql1);
            while($row = mysqli_fetch_row($result1)) {
                echo "<h3> „Pakiet $row[0] - cena $row[1] zł";
                echo "<p>$row[2]</p>";
            }
        ?>
        <a href="opis.html">Dowiedz się więcej</a>
    </article>
    <main>
        <section id="sect1">
            <h2>Standardowy</h2>
            <ul>
                <?php 
                    $sql3 = "SELECT abonamenty.nazwa, cechy.cecha FROM `abonamenty` JOIN szczegolyabonamentu ON abonamenty.id = szczegolyabonamentu.Abonamenty_id JOIN cechy ON szczegolyabonamentu.Cechy_id = cechy.id WHERE abonamenty.id = 1;";
                    $result3 = mysqli_query($conn, $sql3);
                    while($row = mysqli_fetch_row($result3)) {
                        echo "<li>$row[1]</li>";
                    }
                ?>
            </ul>
        </section>
        <section id="sect2">
            <h2>Premium</h2>
            <ul>
                <?php 
                    $sql3 = "SELECT abonamenty.nazwa, cechy.cecha FROM `abonamenty` JOIN szczegolyabonamentu ON abonamenty.id = szczegolyabonamentu.Abonamenty_id JOIN cechy ON szczegolyabonamentu.Cechy_id = cechy.id WHERE abonamenty.id = 2;";
                    $result3 = mysqli_query($conn, $sql3);
                    while($row = mysqli_fetch_row($result3)) {
                        echo "<li>$row[1]</li>";
                    }
                ?>
            </ul>
        </section>
        <section id="sect3">
            <h2>Dziecko</h2>
            <ul>
                <?php 
                    $sql3 = "SELECT abonamenty.nazwa, cechy.cecha FROM `abonamenty` JOIN szczegolyabonamentu ON abonamenty.id = szczegolyabonamentu.Abonamenty_id JOIN cechy ON szczegolyabonamentu.Cechy_id = cechy.id WHERE abonamenty.id = 3;";
                    $result3 = mysqli_query($conn, $sql3);
                    while($row = mysqli_fetch_row($result3)) {
                        echo "<li>$row[1]</li>";
                    }
                    mysqli_close($conn);
                ?>
            </ul>
        </section>
    </main>
    <footer>
        <p><img src="obraz2.png" alt="przychodnia">Stronę przygotował: 000000000000</p>
    </footer>
</body>
</html>