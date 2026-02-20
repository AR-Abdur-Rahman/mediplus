<?php

function schedule_post_type() {

    register_post_type( 'schedule',
        array(

            'labels' => array(
                'name'          => __( 'Schedules', 'mediplus' ),
                'singular_name' => __( 'Schedule', 'mediplus' ),
                'add_new'               => __( 'Add New', 'mediplus' ),
                'add_new_item'          => __( 'Add New Schedule', 'mediplus' ),
                'new_item'              => __( 'New Schedule', 'mediplus' ),
                'edit_item'             => __( 'Edit Schedule', 'mediplus' ),
                'view_item'             => __( 'View Schedule', 'mediplus' ),
                'all_items'             => __( 'All Schedules', 'mediplus' )
            ),

            'public'       => true,
            'has_archive'  => true,
            'menu_icon'    => 'dashicons-calendar-alt',
            'supports'     => array( 'title', 'excerpt', 'editor' ),
            'rewrite'      => array( 'slug' => 'schedules' ),
            'show_in_rest' => true,

        )
    );
}

add_action( 'init', 'schedule_post_type' );