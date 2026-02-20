<?php
function portfolio_post_type() {
    register_post_type( 'portfolio',
        array(
            'labels' => array(
                'name' => __( 'Portfolios' ),
                'singular_name' => __( 'Portfolio' ),
                'add_new' => __( 'Add New' ),
                'add_new_item' => __( 'Add New Portfolio' ),
            ),
            'public' => true,
            'has_archive' => true,
            'menu_icon' => 'dashicons-portfolio',
            'supports' => array( 'title', 'editor', 'thumbnail' ),
            'rewrite' => array( 'slug' => 'portfolios' ),
            'show_in_rest' => true,
        )
    );
}

add_action( 'init', 'portfolio_post_type' );

function create_portfolio_category() {

    register_taxonomy('portfolio_category', 'portfolio', array(
        'labels' => array(
            'name' => 'Portfolio Categories',
            'singular_name' => 'Portfolio Category',
        ),
        'hierarchical' => true, // category style
        'public' => true,
        'show_admin_column' => true,
    ));

}
add_action('init', 'create_portfolio_category');

function create_portfolio_client() {

    register_taxonomy('portfolio_client', 'portfolio', array(
        'labels' => array(
            'name' => 'Clients Types',
            'singular_name' => 'Client Type',
        ),
        'hierarchical' => false, // tag style
        'public' => true,
        'show_admin_column' => true,
    ));

}
add_action('init', 'create_portfolio_client');

function create_portfolio_tags() {

    register_taxonomy('portfolio_tags', 'portfolio', array(
        'labels' => array(
            'name' => 'Portfolio Tags',
            'singular_name' => 'Portfolio Tag',
        ),
        'hierarchical' => false, // tag style
        'public' => true,
        'show_admin_column' => true,
    ));

}
add_action('init', 'create_portfolio_tags');

/*===========================
 * Add Meta Box Function
 * ===========================*/

function portfolio_gallery_meta_box() {
    add_meta_box(
        'portfolio_gallery',
        'Portfolio Gallery',
        'portfolio_gallery_callback',
        'portfolio',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'portfolio_gallery_meta_box');

function portfolio_gallery_callback($post) {

    wp_nonce_field('portfolio_gallery_nonce', 'portfolio_gallery_nonce');

    $gallery = get_post_meta($post->ID, 'portfolio_gallery_ids', true);
    $image_ids = !empty($gallery) ? explode(',', $gallery) : array();
    ?>

    <input type="hidden" id="portfolio_gallery_ids" name="portfolio_gallery_ids" value="<?php echo esc_attr($gallery); ?>" />

    <button type="button" class="button" id="upload_gallery_button">Add / Edit Gallery</button>

    <div id="gallery_preview" style="margin-top:15px;">
        <?php
        if ($image_ids) {
            foreach ($image_ids as $id) {
                echo '<div style="display:inline-block;margin-right:10px;">';
                echo wp_get_attachment_image($id, 'thumbnail');
                echo '</div>';
            }
        }
        ?>
    </div>

    <script>
    jQuery(document).ready(function($){

        var frame;

        $('#upload_gallery_button').on('click', function(e){
            e.preventDefault();

            if(frame){
                frame.open();
                return;
            }

            frame = wp.media({
                title: 'Select or Upload Images',
                button: { text: 'Use these images' },
                multiple: true
            });

            frame.on('select', function(){
                var attachments = frame.state().get('selection').toJSON();
                var ids = [];
                var previewHTML = '';

                attachments.forEach(function(attachment){
                    ids.push(attachment.id);
                    previewHTML += '<div style="display:inline-block;margin-right:10px;">';
                    previewHTML += '<img src="'+attachment.sizes.thumbnail.url+'" />';
                    previewHTML += '</div>';
                });

                $('#portfolio_gallery_ids').val(ids.join(','));
                $('#gallery_preview').html(previewHTML);
            });

            frame.open();
        });

    });
    </script>

    <?php
}


function save_portfolio_gallery($post_id) {

    if (!isset($_POST['portfolio_gallery_nonce'])) return;
    if (!wp_verify_nonce($_POST['portfolio_gallery_nonce'], 'portfolio_gallery_nonce')) return;

    if (isset($_POST['portfolio_gallery_ids'])) {
        update_post_meta($post_id, 'portfolio_gallery_ids', sanitize_text_field($_POST['portfolio_gallery_ids']));
    }

}
add_action('save_post', 'save_portfolio_gallery');
