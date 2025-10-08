<!DOCTYPE html>
<html lang="hu">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Testtömegindex</title>
</head>

<body>
    <div class="container mt-5 d-flex justify-content-center">
        <div class="card p-4 shadow" style="width: 400px;">
            <h2 class="mb-4 text-center">Testtömegindex Kalkulátor</h2>

            <!-- Az űrlap ugyanide küldi vissza az adatokat -->
            <form action="" method="POST">
                <div class="mb-3">
                    <label for="magassag" class="form-label">Magasság :</label>
                    <input type="number" class="form-control" id="magassag" name="magassag" required>
                </div>
                <div class="mb-3">
                    <label for="suly" class="form-label">Testsúly :</label>
                    <input type="number" class="form-control" id="suly" name="suly" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Kiszámol</button>
            </form>

            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $magassag = $_POST['magassag'];
                $suly = $_POST['suly'];

                if ($magassag > 0 && $suly > 0) {
                    $magassagMeterben = $magassag / 100;
                    $bmi = $suly / ($magassagMeterben * $magassagMeterben);
                    $bmi = round($bmi, 2);

                    echo "<div class='mt-4 p-3 bg-light border rounded text-center'>";
                    echo "<h4>Az Ön testtömegindexe: $bmi</h4>";

                    if ($bmi < 16) {
                        echo "<p>Súlyos soványság</p>";
                    } elseif ($bmi < 17) {
                        echo "<p>Mérsékelt soványság</p>";
                    } elseif ($bmi < 18.5) {
                        echo "<p>Enyhe soványság</p>";
                    } elseif ($bmi < 25) {
                        echo "<p>Normál testsúly</p>";
                    } elseif ($bmi < 30) {
                        echo "<p>Túlsúly</p>";
                    } elseif ($bmi < 35) {
                        echo "<p>I. fokú elhízás</p>";
                    } elseif ($bmi < 40) {
                        echo "<p>II. fokú elhízás</p>";
                    } else {
                        echo "<p>III. fokú elhízás</p>";
                    }
                } 
            }
            ?>
        </div>
    </div>
    
</body>

</html>