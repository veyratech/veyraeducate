<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Settings
    |--------------------------------------------------------------------------
    */
    'show_warnings' => false,
    'public_path' => null,
    'convert_entities' => true,

    'options' => [
        'temp_dir' => sys_get_temp_dir(),
        'font_cache' => sys_get_temp_dir(),
        'default_media_type' => 'screen',
        'default_paper_size' => 'a4',
        'default_font' => 'sans-serif',
        'dpi' => 96,
        'enable_php' => false,
        'enable_javascript' => true,
        'enable_html5_parser' => true,
        'chroot' => realpath(base_path()),
        'allow_remote' => true,
        'log_output_file' => false,
        'antialias' => true,
    ],

];