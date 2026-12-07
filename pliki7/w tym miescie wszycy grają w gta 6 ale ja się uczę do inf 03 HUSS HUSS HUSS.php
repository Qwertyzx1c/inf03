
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

        <form action="index.php" method="POST">
            <input type="radio" name="personel" value="Policjant" checked>
            Policjant

            <input type="radio" name="personel" value="Ratownik">
            Ratownik

            <input type="submit" value="Pokaż">
        </form>

        <h3>Wybrano opcję: Policjant</h3>

        <table>
            <tr>
                <th>Id</th>
                <th>Imię</th>
                <th>Nazwisko</th>
            </tr>
            <tr>
                <td>1</td>
                <td>Jan</td>
                <td>Kowalski</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Anna</td>
                <td>Nowak</td>
            </tr>
        </table>
    </section>

    <section class="prawa">
        <h2>Nowe zgłoszenie</h2>

        <ol>
            <li>Wypadek drogowy</li>
            <li>Pożar</li>
            <li>Kolizja</li>
        </ol>

        <form action="index.php" method="POST">
            <label for="id_osoby">
                Wybierz id osoby z listy:
            </label>

            <input type="number" name="id_osoby" id="id_osoby">

            <input type="submit" value="Dodaj zgłoszenie">
        </form>
    </section>
</main>

<footer>
    <p>Stronę wykonał: Jakub Ura</p>
</footer>

</body>
</html>
