<?php

// Placeholders to be reviewed with WASH practitioners (SRS section 5).
// After editing this file, run: php artisan config:clear
return [
    // Need score = 100 x (0.5 G + 0.2 D + 0.2 R + 0.1 C). The weights add up to 1.
    'weights' => [
        'gap' => 0.5,
        'distance' => 0.2,
        'unreliability' => 0.2,
        'shortfall' => 0.1,
    ],

    // D = distance to nearest working water point / this value, capped at 1
    'reference_distance_m' => 1000,

    // R looks at this many days back
    'window_days' => 14,

    // Every other status ("reduced", "broken", "out_of_fuel") counts as not working
    'working_statuses' => ['working'],
];
