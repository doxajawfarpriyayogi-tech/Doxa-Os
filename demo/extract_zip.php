<?php
ini_set('memory_limit', '1024M');
set_time_limit(300);

echo "Starting extraction of comeback.zip...\n";
$zip = new ZipArchive;
if ($zip->open('comeback.zip') === TRUE) {
    $zip->extractTo(__DIR__);
    $zip->close();
    echo "EXTRACTION_COMPLETE: Successfully extracted comeback.zip\n";
} else {
    echo "EXTRACTION_ERROR: Could not open comeback.zip\n";
}
