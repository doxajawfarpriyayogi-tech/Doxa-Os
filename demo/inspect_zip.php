<?php
$zip = new ZipArchive;
if ($zip->open('comeback.zip') === TRUE) {
    echo "Total entries in comeback.zip: " . $zip->numFiles . "\n";
    for ($i = 0; $i < min(25, $zip->numFiles); $i++) {
        echo $zip->getNameIndex($i) . "\n";
    }
    $zip->close();
} else {
    echo "Failed to open comeback.zip\n";
}
