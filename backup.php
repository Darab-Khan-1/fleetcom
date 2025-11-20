<?php
// Directory to be zipped
$directory = 'gs_database/';

// Zip file name
$zip_file = 'gs_database_backup.zip';

// Initialize ZipArchive object
$zip = new ZipArchive();

// Create a new zip file
if ($zip->open($zip_file, ZipArchive::CREATE) === TRUE) {
    // Add files to the zip file
    addFilesToZip($zip, $directory);

    // Close the zip file
    $zip->close();

    echo "Zip file created successfully.";
} else {
    echo "Failed to create zip file.";
}

// Function to add files to the zip file recursively
function addFilesToZip($zip, $dir) {
    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir),
        RecursiveIteratorIterator::LEAVES_ONLY
    );

    foreach ($files as $name => $file) {
        if (!$file->isDir()) {
            $filePath = $file->getRealPath();
            $relativePath = substr($filePath, strlen($dir) + 1);
            $zip->addFile($filePath, $relativePath);
        }
    }
}
?>
