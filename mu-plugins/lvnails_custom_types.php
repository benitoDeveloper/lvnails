<?php

function lvnails_post_types()
{
      register_post_type('services', array(
            'show_in_rest' => true,
            'supports' => array('title', 'editor', 'excerpt'),
            'capability_type' => 'campus',
            'map_meta_cap' => true,
            'rewrite' => array(
                  'slug' => 'services'
            ),
            'has_archive' => true,
            'public' => true,
            'labels' => array(
                  'name' => 'Cervices',
                  'add_new_item' => 'Add new Service',
                  'all_items' => 'All Services',
                  'singular_name' => 'Service'
            ),
            'menu_icon' => 'dashicons-location-alt'

      ));
};
add_action('init', 'lvnails_post_types');