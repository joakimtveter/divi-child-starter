<?php

/* Enqueue the parent theme's stylesheet */
function dt_enqueue_styles() {
    $parenthandle = 'divi-style'; 
    $theme = wp_get_theme();
    wp_enqueue_style( $parenthandle, get_template_directory_uri() . '/style.css', 
        array(), // if the parent theme code has a dependency, copy it to here
        $theme->parent()->get('Version')
    );
    wp_enqueue_style( 'child-style', get_stylesheet_uri(),
        array( $parenthandle ),
        $theme->get('Version') 
    );
}

add_action( 'wp_enqueue_scripts', 'dt_enqueue_styles' );


/* Remove the default viewport meta tag, and replace it with a more accessible one */
function kv_remove_divi_viewport() {
    remove_action('wp_head', 'et_add_viewport_meta');
  }

function kv_add_custom_viewport_meta(){
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=1, viewport-fit=cover" />';
}

add_action( 'init', 'kv_remove_divi_viewport');
add_action( 'wp_head', 'kv_add_custom_viewport_meta' );
