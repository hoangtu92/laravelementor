<?php

return [
    // Database connection for Elementor's tables; null is the app's default.
    'connection' => null,

    // URL prefix of the editor, and the middleware it runs behind. Access also needs the
    // `edit-elementor` gate.
    'route' => 'elementor',
    'middleware' => ['web'],

    // Largest image that can be uploaded to the media library.
    'upload_max_kb' => 8192,

    // Elementor's source is the root of this package.
    'path' => dirname(__DIR__, 2),
];
