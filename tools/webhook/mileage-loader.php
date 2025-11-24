<?php
include '../../init.php';

$sql = "SELECT * FROM gs_objects";
$r = mysqli_query($ms, $sql);

// Fetch IMEIs from the database
$imeis = [];
while ($row = mysqli_fetch_assoc($r)) {
    $imeis[] = $row['imei'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>IMEI Data Loader</title>
    <script>
        // JavaScript to handle asynchronous loading of data for each IMEI
        document.addEventListener('DOMContentLoaded', function () {
            const imeis = <?php echo json_encode($imeis); ?>; // PHP exports IMEI array to JS
            const total = imeis.length;
            let currentIndex = 0;
            const r = <?php echo (isset($_REQUEST['r']) ? $_REQUEST['r'] : 0); ?>;
            function loadIMEIData(imei) {
                const progressElement = document.getElementById('progress');
                const resultElement = document.getElementById('result');
                
                // Update the progress text
                progressElement.textContent = `Loading IMEI ${imei} (${currentIndex + 1} of ${total})...`;

                // Make an AJAX request to load data for this IMEI
                fetch(`mileage.php?imei=${encodeURIComponent(imei)}&r=${encodeURIComponent(r)}`)
                    .then(response => response.text())
                    .then(data => {
                        // Append the result of the IMEI load
                        resultElement.innerHTML = `<div><strong>IMEI ${imei}:</strong><br>${data}<br><br></div>`;

                        // Load the next IMEI
                        currentIndex++;
                        if (currentIndex < total) {
                            loadIMEIData(imeis[currentIndex]);
                        } else {
                            progressElement.textContent = "All IMEIs have been loaded.";
                        }
                    })
                    .catch(error => {
                        resultElement.innerHTML = `<div><strong>IMEI ${imei}:</strong> Failed to load data.<br><br></div>`;
                        currentIndex++;
                        if (currentIndex < total) {
                            loadIMEIData(imeis[currentIndex]);
                        }
                    });
            }

            // Start loading data for the first IMEI
            if (imeis.length > 0) {
                loadIMEIData(imeis[currentIndex]);
            } else {
                document.getElementById('progress').textContent = "No IMEIs found.";
            }
        });
    </script>
</head>
<body>
    <h1>IMEI Data Loader</h1>
    <div id="progress">Starting...</div>
    <div id="result"></div>
</body>
</html>
