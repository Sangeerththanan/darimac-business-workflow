<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Simple QrCode Configuration
    |--------------------------------------------------------------------------
    |
    | This file is for setting the configuration for the Simple QrCode package.
    |
    */

    'format' => 'png',
    'size' => 300,
    'color' => [0, 0, 0],
    'background_color' => [255, 255, 255],
    'margin' => 0,
    'error_correction' => 'M',
    'encoding' => 'UTF-8',

    /*
    |--------------------------------------------------------------------------
    | Writer Configuration
    |--------------------------------------------------------------------------
    |
    | Force the use of GD writer instead of Imagick to avoid extension dependency
    |
    */
    'writer' => 'png',
    'writer_options' => [],
];
