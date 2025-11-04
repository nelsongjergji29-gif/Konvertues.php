<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konvertues Monedhash në Lek</title>
</head>
<body>

    <h2>Konvertues Monedhash në Lek</h2>
    
    <form method="POST">
        <label for="monedha">Zgjidh monedhën: </label>
        <select id="monedha" name="monedha" required>
            <option value="EUR">Euro (EUR)</option>
            <option value="USD">Dollar Amerikan (USD)</option>
            <option value="GBP">Paund (GBP)</option>
            <option value="CHF">Frang Zvicerane (CHF)</option>
        </select><br><br>

        <label for="shuma">Shuma: </label>
        <input type="number" id="shuma" name="shuma" step="0.01" required><br><br>

        <label for="kursi">Kursi i këmbimit (1 njësi në Lek): </label>
        <input type="number" id="kursi" name="kursi" step="0.01" required><br><br>

        <input type="submit" value="Konverto">
    </form>

    <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $monedha = $_POST['monedha'];
            $shuma = $_POST['shuma'];
            $kursi = $_POST['kursi'];
            $lek = $shuma * $kursi;

            echo "<h3>Rezultati:</h3>";
            echo "<p>$shuma $monedha është $lek Lek, duke përdorur kursin e këmbimit: $kursi.</p>";
        }
    ?>

</body>
</html>
