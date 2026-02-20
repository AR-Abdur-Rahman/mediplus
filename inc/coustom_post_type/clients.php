<?php

function clients_post_type() {
    register_post_type( 'clients',
        array(
            'labels' => array(
                'name'              => __( 'Clients' ),
                'singular_name'     => __( 'Client' ),
                'add_new'           => __( 'Add New' ),
                'add_new_item'      => __( 'Add New Client' ),
                'edit_item'         => __( 'Edit Client' ),
            ),
            'public'                => true,
            'has_archive'           => true,
            'supports'              => array( 'title', 'editor', 'thumbnail' ),
            'menu_icon'             => 'dashicons-businessman',
            'rewrite'               => array('slug' => 'clients'),
            'show_in_rest'          => true,
        )
    );
}

add_action( 'init', 'clients_post_type' );