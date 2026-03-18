<?php

    if ( ! defined( "MENU_MASTER" ) ) {
        die;
    }

    $update_settings = [
        'version' => '1.4.0',
        'sql'     => [],
        'items'   => [
            [ 'text' => 'Tested on PHP 8', ],
            [ 'text' => 'Tested/Updated for Phoenix 1.0.9.1', ],
            [ 'text' => 'Added jquery where needed as it was removed in 1.0.8.21', ],
        ],
    ];

