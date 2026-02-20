<?php

function mediplus_pricing_post_type() {

    register_post_type( 'pricing',
        array(

            'labels' => array(
                'name'                  => __( 'Pricings', 'mediplus' ),
                'singular_name'         => __( 'Pricing', 'mediplus' ),
                'add_new'               => __( 'Add New', 'mediplus' ),
                'add_new_item'          => __( 'Add New Pricing', 'mediplus' ),
                'new_item'              => __( 'New Pricing', 'mediplus' ),
                'edit_item'             => __( 'Edit Pricing', 'mediplus' ),
                'view_item'             => __( 'View Pricing', 'mediplus' ),
                'all_items'             => __( 'All Pricings', 'mediplus' )
            ),

            'public'       => true,
            'has_archive'  => true,
            'menu_icon'    => 'dashicons-money-alt',
            'supports'     => array( 'title'),
            'rewrite'      => array( 'slug' => 'pricings' ),
            'show_in_rest' => true,

        )
    );

}

add_action( 'init', 'mediplus_pricing_post_type' );


/**
 * Pricing Metabox using CMB2
 * শুধু Custom Field এর জন্য (কোনো Admin Menu নাই)
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Direct access বন্ধ
}

/**
 * Pricing Metabox Register
 */

function register_pricing_metabox() {

    /**
     * ১️⃣ Pricing Metabox তৈরি
     */
    $cmb = new_cmb2_box( array(
        'id'            => 'pricing_metabox',
        'title'         => 'Pricing Information',
        'object_types'  => array( 'pricing' ), 
        // চাইলে custom post type যোগ করবা: 'pricing'
        'context'       => 'normal',
        'priority'      => 'high',
    ) );

    /**
     * ২️⃣ Price Amount
     */
    $cmb->add_field( array(
        'name' => 'Price',
        'desc' => 'Enter price (number only)',
        'id'   => 'pricing_amount',
        'type' => 'text',
    ) );

    /**
     * ৩️⃣ Icon Class
     */
    $cmb->add_field( array(
        'name'    => 'Add Icon',
        'desc'    => 'Icon Class (e.g., fa-solid fa-dollar-sign)',
        'id'      => 'pricing_icon_class',
        'type'    => 'text',
    ) );


    /**
     * ৫️⃣ Pricing Features (Repeatable Group)
     */
    $group_id = $cmb->add_field( array(
        'id'          => 'features_available',
        'type'        => 'group',
        'description' => 'Feature Available List',
        'options'     => array(
            'group_title'   => 'Feature {#}',
            'add_button'    => 'Add Feature',
            'remove_button' => 'Remove Feature',
            'sortable'      => true,
        ),
    ) );

    /**
     * ৬️⃣ Feature Available (Text Field inside the Group)
     */
    $cmb->add_group_field( $group_id, array(
        'name' => 'Feature Available',
        'id'   => 'feature_available',
        'type' => 'text',
    ) );


    /**
     * ৫️⃣ Features Unavailable (Repeatable Group)
     */
    $group_id = $cmb->add_field( array(
        'id'          => 'features_unavailable',
        'type'        => 'group',
        'description' => 'Feature Unavailable List',
        'options'     => array(
            'group_title'   => 'Feature {#}',
            'add_button'    => 'Add Feature',
            'remove_button' => 'Remove Feature',
            'sortable'      => true,
        ),
    ) );

    /**
     * ৬️⃣ Feature unavailable
     */
    $cmb->add_group_field( $group_id, array(
        'name' => 'Feature Unavailable',
        'id'   => 'feature_unavailable',
        'type' => 'text',
    ) );

    /**
     * ৭️⃣ Booking URL
     */

    $cmb->add_field( array(
        'name' => 'Booking URL',
        'desc' => 'Enter Booking URL',
        'id'   => 'pricing_booking_url',
        'type' => 'text_url',
    ) );

}

add_action( 'cmb2_admin_init', 'register_pricing_metabox' );