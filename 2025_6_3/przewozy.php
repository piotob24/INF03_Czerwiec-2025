<?php
$conn = mysqli_connect("localhost", "root", "", "przewozy");

if (isset($_GET["id_zadania"])) {
  $idZadania = $_GET["id_zadania"];
  $sql3 = "DELETE FROM `zadania` WHERE id_zadania = $idZadania;";
  mysqli_query($conn, $sql3);
}

if (isset($_POST["submit"])) {
  $zadanie = $_POST["zadanie"];
  $data = $_POST["data"];
  if (!empty($zadanie) && !empty($data)) {
    $sql2 = "INSERT INTO `zadania` VALUES (NULL, '$zadanie', '$data', 1);";
    mysqli_query($conn, $sql2);
  }
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Firma Przewozowa</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Firma przewozowa Półdarmo</h1>
    </header>
    <nav>
        <a href="kw1.png">kwerenda1</a>
        <a href="kw2.png">kwerenda2</a>
        <a href="kw3.png">kwerenda3</a>
        <a href="kw4.png">kwerenda4</a>
    </nav>
    <main>
        <section id="lewa">
            <h2>Zadania do wykonania</h2>
            <table>
                <tr>
                    <th>Zadanie do wykonania</th>
                    <th>Data realizacji</th>
                    <th>Akcja</th>
                </tr>
                <?php
                    $sql1 = "SELECT id_zadania, zadanie, data FROM `zadania`;";
                    $result1 = mysqli_query($conn, $sql1);
                    while ($row = mysqli_fetch_array($result1)) {
                    echo "<tr>
                        <td>{$row['zadanie']}</td>
                        <td>{$row['data']}</td>
                        <td><a href='przewozy.php?id_zadania={$row['id_zadania']}'>Usuń</a></td>
                        </tr>";
                    }
                ?>
            </table>
            <form action="przewozy.php" method="post">
                <label>
                    Zadanie do wykonania: <input type="text" name="zadanie">
                </label>
                <br>
                <label>
                    Data realizacji: <input type="date" name="data">
                </label>
                <br>
                <button name="submit">Dodaj</button>
            </form>
        </section>
        <section id="prawa">
            <img src="auto.png" alt="auto firmowe">
            <h3>Nasza specjalność</h3>
            <ul>
                <li>Przeprowadzki</li>
                <li>Przewóz mebli</li>
                <li>Przesyłki gabarytowe</li>
                <li>Wynajem pojazdów</li>
                <li>Zakupy towarów</li>
            </ul>
        </section>
    </main>

    <footer>
        <p>Stronę wykonał: 000000000</p>
    </footer>
    <?php mysqli_close($conn); ?>
</body>
</html>