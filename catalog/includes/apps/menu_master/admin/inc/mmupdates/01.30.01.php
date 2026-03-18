<?php

    if ( ! defined( "MENU_MASTER" ) ) {
        die;
    }

    $update_settings = [
        'version' => '1.3.1',
        'sql'     => [],
        'items'   => [
            [ 'text' => 'Fixed an issue with old CSS not being deleted in admin when publishing changes.', ],
        ],
    ];

