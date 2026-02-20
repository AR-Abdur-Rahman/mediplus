<?php

function fun_post_type() {

    register_post_type( 'fun',
        array(

            'labels' => array(
                'name'          => __( 'Funs', 'mediplus' ),
                'singular_name' => __( 'Fun', 'mediplus' ),
                'add_new'               => __( 'Add New', 'mediplus' ),
                'add_new_item'          => __( 'Add New Fun', 'mediplus' ),
                'new_item'              => __( 'New Fun', 'mediplus' ),
                'edit_item'             => __( 'Edit Fun', 'mediplus' ),
                'view_item'             => __( 'View Fun', 'mediplus' ),
                'all_items'             => __( 'All Funs', 'mediplus' )
            ),

            'public'       => true,
            'has_archive'  => true,
            'menu_icon'    => 'dashicons-chart-area',
            'supports'     => array( 'title', 'excerpt' ),
            'rewrite'      => array( 'slug' => 'funs' ),
            'show_in_rest' => true,

        )
    );
}

add_action( 'init', 'fun_post_type' );


/**===========================
 * Add Meta Box Function
 * ===========================*/
function mediplus_register_fun_meta_box() {
    add_meta_box(
        'fun_icon_field',
        'Add Fun Icon',
        'mediplus_input_fun_icon_field_callback', 
        'fun'
    );
}
add_action( 'add_meta_boxes', 'mediplus_register_fun_meta_box' );


function mediplus_input_fun_icon_field_callback($post) {
    $icon = get_post_meta($post->ID, '_fun_icon', true);
    ?>
    <label for="fun_icon">Add Fun Icon</label>
    <input type="text" id="fun_icon" name="fun_icon" 
        value="<?php echo esc_attr($icon); ?>" 
        placeholder="fa fa-heartbeat">
    <?php
}


function mediplus_save_fun_icon_meta($post_id) {

    // Auto save check
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (isset($_POST['fun_icon'])) {
        update_post_meta(
            $post_id,
            '_fun_icon',
            sanitize_text_field($_POST['fun_icon'])
        );
    }
}
add_action('save_post', 'mediplus_save_fun_icon_meta');
