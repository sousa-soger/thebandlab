<?php

$format = (int) env('FRONTEND_FORMAT', 1);

return [
    'format' => in_array($format, [1, 2, 3], true) ? $format : 1,
    'formats' => [
        1 => 'harmonic-currents',
        2 => 'instrument-sculpture',
        3 => 'stage-atmosphere',
    ],
];
