<?php

function service_post_type() {

    register_post_type( 'service',
        array(

            'labels' => array(
                'name'          => __( 'Services', 'mediplus' ),
                'singular_name' => __( 'Service', 'mediplus' ),
                'add_new'               => __( 'Add New', 'mediplus' ),
                'add_new_item'          => __( 'Add New Service', 'mediplus' ),
                'new_item'              => __( 'New Service', 'mediplus' ),
                'edit_item'             => __( 'Edit Service', 'mediplus' ),
                'view_item'             => __( 'View Service', 'mediplus' ),
                'all_items'             => __( 'All Services', 'mediplus' )
            ),

            'public'       => true,
            'has_archive'  => true,
            'menu_icon'    => 'dashicons-admin-generic',
            'supports'     => array( 'title', 'excerpt' ),
            'rewrite'      => array( 'slug' => 'Services' ),
            'show_in_rest' => true,

        )
    );
}

add_action( 'init', 'service_post_type' );

/**===========================
 * Add Meta Box Function
 * ===========================*/

// Register Service Meta Box
function mediplus_service_register_meta_box() {
    add_meta_box(
        'service_meta_box',
        'Service Details',
        'mediplus_service_meta_box_callback',
        'service',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'mediplus_service_register_meta_box' );


// Meta Box Callback
function mediplus_service_meta_box_callback( $post ) {

    wp_nonce_field( 'mediplus_service_meta_box', 'mediplus_service_meta_box_nonce' );

    $icon = get_post_meta( $post->ID, '_service_icon', true );
    ?>
    <p>
        <label for="service_icon">Add Service Icon</label>
        <input type="text"
               id="service_icon"
               name="service_icon"
               value="<?php echo esc_attr( $icon ); ?>"
               class="widefat" />
    </p>
    <?php
}


// Save Meta Data
function mediplus_save_service_meta_box_data( $post_id ) {

    if ( ! isset( $_POST['mediplus_service_meta_box_nonce'] ) ) {
        return;
    }

    if ( ! wp_verify_nonce(
        $_POST['mediplus_service_meta_box_nonce'],
        'mediplus_service_meta_box'
    ) ) {
        return;
    }

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    if ( isset( $_POST['post_type'] ) && 'service' === $_POST['post_type'] ) {
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }
    }

    if ( isset( $_POST['service_icon'] ) ) {
        update_post_meta(
            $post_id,
            '_service_icon',
            sanitize_text_field( $_POST['service_icon'] )
        );
    }
}
add_action( 'save_post', 'mediplus_save_service_meta_box_data' );
