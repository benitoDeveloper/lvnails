<?php

function lvnails_post_types()
{
      register_post_type('Service', array(
            'show_in_rest' => true,
            'supports' => array('title', 'excerpt'),
            'capability_type' => 'post',
            'map_meta_cap' => true,
            'rewrite' => array(
                  'slug' => 'services'
            ),
            'has_archive' => true,
            'public' => true,
            'labels' => array(
                  'name' => 'Services',
                  'add_new_item' => 'Add new Service',
                  'all_items' => 'All Services',
                  'singular_name' => 'Service'
            ),
            'menu_icon' => 'dashicons-smiley'

      ));
};
add_action('init', 'lvnails_post_types');