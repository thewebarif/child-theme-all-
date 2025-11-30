<?php

function halim_import_files() {
    return array(
        array(
            'import_file_name'           => 'Halim Demo Data Import',
            'categories'                 => array( 'Category' ),
            'local_import_file'          => get_stylesheet_directory() . '/demo-data/demo-content.xml',
            'local_import_widget_file'   => get_stylesheet_directory() . '/demo-data/widgets.wie',
            'local_import_customizer_file' => get_stylesheet_directory() . '/demo-data/customizer.json',

            'import_preview_image_url'   => 'http://www.your_domain.com/ocdi/preview_import_image1.jpg',
            'import_notice'              => __( 'After importing, please set menu & homepage manually.', 'halim' ),
        ),
    );
}
add_filter( 'ocdi/import_files', 'halim_import_files' );
