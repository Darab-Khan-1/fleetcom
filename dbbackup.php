<?php

// Database connection settings
$servername = "127.0.0.1";
$port = "3306";
$username = "umar";
$password = "lahoRe@123";
$database = "gs";

// Create folder if not exists
$folderName = 'gs_database';
if (!is_dir($folderName)) {
    mkdir($folderName);
}

// Connect to MySQL
$mysqli = new mysqli($servername, $username, $password, $database, $port);

// Check connection
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Retrieve tables
$tablesQuery = "SHOW TABLES";
$tablesResult = $mysqli->query($tablesQuery);

if ($tablesResult->num_rows > 0) {
    // Loop through each table
    while ($row = $tablesResult->fetch_assoc()) {
        $tableName = $row['Tables_in_' . $database];

        // Retrieve table data
        $dataQuery = "SELECT * FROM $tableName";
        $dataResult = $mysqli->query($dataQuery);
        echo "Importing: $dataResult->num_rows rows";
        if ($dataResult->num_rows > 0) {
            // Open file for writing
            $fileName = $folderName . '/' . $tableName . '.sql';
            $file = fopen($fileName, 'w');

            // Loop through each row and write to file
            while ($rowData = $dataResult->fetch_assoc()) {
                $fields = implode(', ', array_map(function ($value) {
                    return "`$value`";
                }, array_keys($rowData)));

                // Replace '0000-00-00' date values with NULL
                foreach ($rowData as $key => $value) {
                    if ($value === '0000-00-00') {
                        $rowData[$key] = 'NULL';
                    }
                }

                // Escape special characters in values
                $escapedValues = array_map(function ($value) use ($mysqli) {
                    return "'" . $mysqli->real_escape_string($value) . "'";
                }, $rowData);

                $values = implode(', ', $escapedValues);

                fwrite($file, "INSERT INTO `$tableName` ($fields) VALUES ($values);\n");
            }

            // Close the file
            fclose($file);

            echo "Data exported for table $tableName\n";
        } else {
            echo "No data found for table $tableName\n";
        }
    }
} else {
    echo "No tables found in the database.\n";
}

// Close connection
$mysqli->close();

?>
