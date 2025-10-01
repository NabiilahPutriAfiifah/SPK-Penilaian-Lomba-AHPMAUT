<?php

return [

    /*
    |--------------------------------------------------------------------------
    | View Path
    |--------------------------------------------------------------------------
    |
    | Here you may specify the path(s) where the view files will be located.
    | By default, Laravel looks for views in the resources/views directory.
    |
    */
    'paths' => [
        resource_path('views'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Compiled View Path
    |--------------------------------------------------------------------------
    |
    | When views are compiled, they are stored in this directory. Laravel
    | will store the compiled Blade templates here, and you can change
    | this path if necessary.
    |
    */
    'compiled' => env(
        'VIEW_COMPILED_PATH',
        realpath(storage_path('framework/views'))
    ),
];