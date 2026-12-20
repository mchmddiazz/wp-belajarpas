<?php
/* Plugin Name: Increase Upload Limit */
add_filter( 'upload_size_limit', function( $bytes ) {
    return 67108864; // 64 MB in bytes
} );
