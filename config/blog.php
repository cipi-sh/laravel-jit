<?php

return [

    /*
    |--------------------------------------------------------------------------
    | The edition of the Cipi Blog
    |--------------------------------------------------------------------------
    |
    | The same blog exists on eight stacks. These lines say which one this is:
    | the footer of every page and the Runtime card of the admin show them.
    |
    */

    'stack' => [
        'name' => 'Laravel JIT',
        'tagline' => 'This edition is Laravel on PHP-FPM with the OPcache JIT turned on for this app alone: hot code is compiled to machine code. Sign in and run the benchmark to measure it.',
        'repository' => 'https://github.com/cipi-sh/laravel-jit',
        'benchmark' => true,
    ],

];
