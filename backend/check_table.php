<?php
require "vendor/autoload.php";
$app = require_once "bootstrap/app.php";
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

try {
    $columns = Illuminate\Support\Facades\Schema::getColumnListing("pet_consultations");
    echo "Table columns: " . implode(", ", $columns) . PHP_EOL;
    
    if (in_array("pet_name", $columns)) {
        echo "SUCCESS: pet_name column exists!" . PHP_EOL;
    } else {
        echo "ERROR: pet_name column is missing!" . PHP_EOL;
        echo "Available columns: " . implode(", ", $columns) . PHP_EOL;
    }
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . PHP_EOL;
}
