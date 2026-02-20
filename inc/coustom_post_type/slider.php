<?php

function slider_post_type() {

    register_post_type( 'slider',
        array(

            'labels' => array(
                'name'          => __( 'Sliders', 'mediplus' ),
                'singular_name' => __( 'Slider', 'mediplus' ),
                'add_new'               => __( 'Add New', 'mediplus' ),
                'add_new_item'          => __( 'Add New Slider', 'mediplus' ),
                'new_item'              => __( 'New Slider', 'mediplus' ),
                'edit_item'             => __( 'Edit Slider', 'mediplus' ),
                'view_item'             => __( 'View Slider', 'mediplus' ),
                'all_items'             => __( 'All Sliders', 'mediplus' )
            ),

            'public'       => true,
            'menu_icon'    => 'dashicons-slides',
            'supports'     => array( 'title', 'thumbnail', 'excerpt' ),
            'rewrite'      => array( 'slug' => 'sliders' ),
            'show_in_rest' => true,

        )
    );

}

add_action( 'init', 'slider_post_type' );