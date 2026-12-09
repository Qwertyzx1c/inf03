<?php
$conn = new mysqli("localhost", "root", "", "zgloszenia");
if ($conn->connect_error) {
    die("Błąd połączenia: " . $conn->connect_error);
}   
?>


<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>ZGŁOSZENIA</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>

<header>
    <h1>Zgłoszenia wydarzeń</h1>
</header>

<main>
<section class="lewa">
    <h2>Personel</h2>
    <form action="#" method="POST" id="per">
        <label id="Po">
            <input type="radio" name="personel" value="Policjant" checked>
            <p>Policjant</p>
        </label>
        <label id="Ra">
            <input type="radio" name="personel" value="Ratownik">
            <p>Ratownik</p>
        </label>

            <button name="submit">Pokaż</button>
    </form>
    <?php
    if (isset($_POST['submit'])) {
        $work = $_POST['personel'];
        echo "<h3>Wybrano opcję: $work</h3>";
    }
    ?>
    <table>
        <tr>
            <th>Id:</th>
            <th>Imie:</th>
            <th>Nazwisko:</th>
        </tr>
        <?php
        if (isset($_POST['submit'])) {
            $work = $_POST['personel'];
            $sql = "SELECT * FROM personel WHERE status = '$work'";
            $result = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['imie'] . "</td>";
                echo "<td>" . $row['nazwisko'] . "</td>";
                echo "</tr>";
            }
        }
        ?>
    </table>
</section>


    <section class="prawa">
        <h2>Nowe zgłoszenie</h2>

        <ol>
            <?php
                $sql = "SELECT p.id, p.nazwisko FROM personel p LEFT JOIN rejestr r ON p.id = r.id_personel WHERE r.id_personel IS NULL";
                $result = mysqli_query($conn, $sql);
                while ($list = mysqli_fetch_assoc($result)) {
                    echo "<ol>";
                    echo "<li>" . $list['id']."&nbsp;". $list['nazwisko'] . "</li>";
                    echo "</ol>";
                }
            ?>
        </ol>

        <form action="#" method="POST">
            <label>
                Wybierz id osoby z listy:

                <input type="number" name="id_osoby" id="id_osoby" required>
            </label>
            <button name="submit2">Dodaj zgłoszenie</button>
            <?php
            if (isset($_POST['submit2'])) {
                $id = $_POST['id_osoby'];
                $sql = "INSERT INTO rejestr (id_personel, id_pojazd, data) VALUES ($id, 14, CURRENT_TIMESTAMP)";
                $result = mysqli_query($conn, $sql);
            }
            ?>
        </form>
    </section>
</main>

<footer>
    <p>Stronę wykonał: Jakub Ura</p>
</footer>

</body>
</html>
