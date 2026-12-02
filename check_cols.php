<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
$cols = Schema::getColumnListing('complaints');
echo "complaints: " . implode(', ', $cols) . "\n";
$cols2 = Schema::getColumnListing('citizens');
echo "citizens: " . implode(', ', $cols2) . "\n";
