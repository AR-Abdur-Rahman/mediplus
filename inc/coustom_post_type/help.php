<?php
function help_post_type() {

    register_post_type( 'help',
        array(

            'labels' => array(
                'name'          => __( 'Helps', 'mediplus' ),
                'singular_name' => __( 'Help', 'mediplus' ),
                'add_new'               => __( 'Add New', 'mediplus' ),
                'add_new_item'          => __( 'Add New Help', 'mediplus' ),
                'new_item'              => __( 'New Help', 'mediplus' ),
                'edit_item'             => __( 'Edit Help', 'mediplus' ),
                'view_item'             => __( 'View Help', 'mediplus' ),
                'all_items'             => __( 'All Helps', 'mediplus' )
            ),

            'public'       => true,
            'has_archive'  => true,
            'menu_icon'    => 'dashicons-editor-help',
            'supports'     => array( 'title', 'excerpt' ),
            'rewrite'      => array( 'slug' => 'helps' ),
            'show_in_rest' => true,

        )
    );
}

add_action( 'init', 'help_post_type' );

// Taxonomy

function help_taxonomy() {

    register_taxonomy( 'help_category', 'help',
        array(

            'labels' => array(
                'name'          => __( 'Help Categories', 'mediplus' ),
                'singular_name' => __( 'Help Category', 'mediplus' ),
            ),

            'public'       => true,
            'hierarchical' => true,
            'rewrite'      => array( 'slug' => 'help-category' ),
            'show_in_rest' => true,

        )
    );

}

add_action( 'init', 'help_taxonomy' );

/**===========================
 * Add Meta Box Function
 * ===========================*/

function mediplus_help_meta_box() {
    add_meta_box(
        'add_icon_field',
        'Add Icon',
        'input_icon_field_callback', 
        'help'
    );
}

function input_icon_field_callback($post) {
    $icon = get_post_meta($post->ID, '_help_icon', true);
    ?>
    <label for="help_icon">Add Help Icon</label>
    <input type="text" id="help_icon" name="help_icon" value="<?php echo esc_attr($icon); ?>" placeholder="fa fa-heartbeat">
    <?php
}

add_action( 'add_meta_boxes', 'mediplus_help_meta_box' );

function save_help_icon_meta($post_id) {
    if (isset($_POST['help_icon'])) {
        update_post_meta($post_id, '_help_icon', sanitize_text_field($_POST['help_icon']));
    }
}
add_action('save_post', 'save_help_icon_meta');

