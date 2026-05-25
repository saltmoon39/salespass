<?php

function my_theme_setup() {
  add_theme_support('post-thumbnails');
  add_theme_support('title-tag'); 
}
add_action('after_setup_theme', 'my_theme_setup');
// font,css,js setting
function my_theme_assets() {
  wp_enqueue_style(
    'google-fonts',
    'https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@100..900&display=swap',
    array(),
    null
  );
  wp_enqueue_style('reset', get_template_directory_uri() . '/css/reset.css');
  wp_enqueue_style('main-style', get_template_directory_uri() . '/css/main.css');
  wp_enqueue_style('aos-css', 'https://unpkg.com/aos@2.3.4/dist/aos.css');
  wp_enqueue_script('aos-js', 'https://unpkg.com/aos@2.3.4/dist/aos.js', array(), null, true);


  $script_path = is_front_page() ? '/js/script.js' : '/js/under.js';
  $script_handle = is_front_page() ? 'theme-front' : 'theme-under';

  wp_enqueue_script(
    $script_handle,
    get_template_directory_uri() . $script_path,
    array('aos-js'), 
    null,
    true
  );
}
add_action('wp_enqueue_scripts', 'my_theme_assets');
// partners custom

function create_post_type_partners() {
    register_post_type( 'partners',
        array(
            'labels' => array(
                'name' => __( '取引先企業' ),
                'singular_name' => __( '取引先企業' )
            ),
            'public' => true,
            'has_archive' => true, 
            'menu_icon' => 'dashicons-groups', 
            'supports' => array( 'title', 'thumbnail' ), 
        )
    );
}
add_action( 'init', 'create_post_type_partners' );
;?>