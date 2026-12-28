<?php

require __DIR__ . '/config/config.php';
require RACINE . '/app/autoload.php';

use App\Models\Equipement;

print_r(Equipement::tous());