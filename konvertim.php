<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konvertues Euro në Lek</title>
</head>
<body>

    <h2>Konvertues Euro në Lek</h2>
    
    <!-- Form për të marrë shumën në Euro dhe kursin e këmbimit -->
    <form method="POST">
        <label for="euro">Shuma në Euro (EUR): </label>
        <input type="number" id="euro" name="euro" step="0.01" required><br><br>

        <label for="kursi">Kursi i këmbimit (1 Euro në Lek): </label>
        <input type="number" id="kursi" name="kursi" step="0.01" required><br><br>

        <input type="submit" value="Konverto">
    </form>

    <?php
        // Kontrollojmë nëse është dërguar një vlerë dhe bëjmë llogaritjen
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Marrim vlerat nga forma
            $euro = $_POST['euro'];
            $kursiKembimit = $_POST['kursi'];

            // Llogaritja e shumës në Lek
            $lek = $euro * $kursiKembimit;

            echo "<h3>Rezultati:</h3>";
            echo "<p>$euro Euro është $lek Lek, duke përdorur kursin e këmbimit: $kursiKembimit.</p>";
        }
    ?>

</body>
</html>
