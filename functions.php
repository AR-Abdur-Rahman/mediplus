<?php
/*===================
 * CodeStar Framework
 *==================== */

require ( get_template_directory() . '/inc/codestar-framework/codestar-framework.php' );
require ( get_template_directory() . '/inc/codestar-framework/samples/mediplus.php' );

/*===================
 * CMB 2 Field
 *==================== */

require ( get_template_directory() . '/inc/cmb2/init.php' );
require ( get_template_directory() . '/inc/cmb2/mediplus.php' );

/*===================
 * Add Theme Support
 *==================== */

function wp_theme_setup() {

    load_theme_textdomain( 'mediplus', get_template_directory() . '/languages' );

    add_theme_support( 'post-thumbnails');

    // add_theme_support( 'post-formats', array(
    //     'image', 'video', 'quote', 'link', 'gallery'
    // ) );
    
}
add_action( 'after_setup_theme', 'wp_theme_setup' );


function wp_theme_scripts() {

    /* =====================
     * Styles
     * ===================== */

    wp_enqueue_style( 'bootstrap-css', get_template_directory_uri() . '/assets/css/bootstrap.min.css' );
    wp_enqueue_style( 'nice-select-css', get_template_directory_uri() . '/assets/css/nice-select.css' );
    wp_enqueue_style( 'font-awesome-css', get_template_directory_uri() . '/assets/css/font-awesome.min.css' );
    wp_enqueue_style( 'icofont-css', get_template_directory_uri() . '/assets/css/icofont.css' );
    wp_enqueue_style( 'slicknav-css', get_template_directory_uri() . '/assets/css/slicknav.min.css' );
    wp_enqueue_style( 'owl-carousel-css', get_template_directory_uri() . '/assets/css/owl-carousel.css' );
    wp_enqueue_style( 'datepicker-css', get_template_directory_uri() . '/assets/css/datepicker.css' );
    wp_enqueue_style( 'animate-css', get_template_directory_uri() . '/assets/css/animate.min.css' );
    wp_enqueue_style( 'magnific-css', get_template_directory_uri() . '/assets/css/magnific-popup.css' );
    wp_enqueue_style( 'normalize-css', get_template_directory_uri() . '/assets/css/normalize.css' );
    wp_enqueue_style( 'theme-style', get_template_directory_uri() . '/assets/css/style.css' );
    wp_enqueue_style( 'responsive-css', get_template_directory_uri() . '/assets/css/responsive.css' );
    

    // Main theme stylesheet
    wp_enqueue_style( 'main-style', get_stylesheet_uri() );


    /* =====================
     * Scripts
     * ===================== */

    // WordPress default jQuery
    wp_enqueue_script( 'jquery' );

    wp_enqueue_script( 'ajax-search', 
        get_template_directory_uri() . '/assets/js/ajax.js', array('jquery'), '1.0', true
    );

    // Ajax URL JS এ পাঠানো
    wp_localize_script('ajax-search',
        'ajax_object', array( 'ajax_url' => admin_url('admin-ajax.php')
    ));



    wp_enqueue_script( 'waypoints-js', get_template_directory_uri() . '/assets/js/waypoints.min.js', array('jquery'), null, true );
    wp_enqueue_script( 'magnific-js', get_template_directory_uri() . '/assets/js/jquery.magnific-popup.min.js', array('jquery'), null, true );
    wp_enqueue_script( 'wow-js', get_template_directory_uri() . '/assets/js/wow.min.js', array('jquery'), null, true );
    wp_enqueue_script( 'counterup-js', get_template_directory_uri() . '/assets/js/jquery.counterup.min.js', array('jquery'), null, true );
    wp_enqueue_script( 'owl-carousel-js', get_template_directory_uri() . '/assets/js/owl-carousel.js', array('jquery'), null, true );
    wp_enqueue_script( 'niceselect-js', get_template_directory_uri() . '/assets/js/niceselect.js', array('jquery'), null, true );
    wp_enqueue_script( 'scrollup-js', get_template_directory_uri() . '/assets/js/jquery.scrollUp.min.js', array('jquery'), null, true );
    wp_enqueue_script( 'slicknav-js', get_template_directory_uri() . '/assets/js/slicknav.min.js', array('jquery'), null, true );
    wp_enqueue_script( 'bootstrap-js', get_template_directory_uri() . '/assets/js/bootstrap.min.js', array('jquery'), null, true );

    wp_enqueue_script( 'main-js', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'wp_theme_scripts' );

/**===========================
 * View Count Function
 * ===========================*/

// 1. Function to track post views
function my_post_views($postID) {
    $count_key = 'post_views_count';
    $count = get_post_meta($postID, $count_key, true);

    if($count==''){
        $count = 0;
        add_post_meta($postID, $count_key, '1'); // first view
    } else {
        $count++; // increment view by 1 for each hit
        update_post_meta($postID, $count_key, $count);
    }
}

// 2. Function to format views (adds 'K' for 1000+ views)
function format_views($count) {
    if($count >= 1000){
        return round($count/1000,1).'K';
    } else {
        return $count;
    }
}

// 3. Set post views, ensures a user only increments once per day
function set_post_views() {
    if(is_single()){
        global $post;
        $post_id = $post->ID;
        $key = 'has_viewed_' . $post_id;

        if(!isset($_COOKIE[$key])){
            my_post_views($post_id);
            setcookie($key, '1', time() + 86400, "/"); // 24 hours
        }
    }
}
add_action('wp_head', 'set_post_views');


/**===========================
 * Comments Function
 * ===========================*/
function mediplus_comment_structure($comment, $args, $depth) {
    $GLOBALS['comment'] = $comment;
    ?>

    <div <?php comment_class( $depth > 1 ? 'single-comments left' : 'single-comments' ); ?> id="comment-<?php comment_ID(); ?>">
        <div class="main">

            <div class="head">
                <?php echo get_avatar($comment, 60); ?>
            </div>

            <div class="body">
                <h4><?php comment_author(); ?></h4>

                <div class="comment-meta">
                    <span class="meta">
                        <i class="fa fa-calendar"></i>
                        <?php echo get_comment_date('F d, Y'); ?>
                    </span>

                    <span class="meta">
                        <i class="fa fa-clock-o"></i>
                        <?php echo get_comment_time(); ?>
                    </span>
                </div>

                <p><?php comment_text(); ?></p>

                <?php
                comment_reply_link(array_merge($args, array(
                    'depth'     => $depth,
                    'max_depth' => $args['max_depth'],
                    'reply_text' => '<i class="fa fa-reply"></i> Reply'
                )));
                ?>

            </div>
        </div>
    </div>

    <?php
}

/**===========================
 *Ajax handler Function
 * ===========================*/

// Ajax handler
add_action('wp_ajax_ajax_search', 'ajax_search_callback');
add_action('wp_ajax_nopriv_ajax_search', 'ajax_search_callback');

function ajax_search_callback(){
    $keyword = isset($_POST['keyword']) ? sanitize_text_field($_POST['keyword']) : '';

    if($keyword){
        $args = array(
            'post_type' => array('post','page'), // post + page search
            's' => $keyword,
            'posts_per_page' => 5,
        );
        $query = new WP_Query($args);

        if($query->have_posts()){
            echo '<ul class="search-results">';
            while($query->have_posts()): $query->the_post();
                echo '<li><a href="'.get_permalink().'">'.get_the_title().'</a></li>';
            endwhile;
            echo '</ul>';
        } else {
            echo '<p>No results found</p>';
        }
        wp_reset_postdata();
    }
    wp_die(); 
}

/**===========================
 *Slider Function
 * ===========================*/

require get_template_directory() . '/inc/coustom_post_type/slider.php';

/**===========================
 * Service Function
 * ===========================*/
require get_template_directory() . '/inc/coustom_post_type/help.php';

/**===========================
 * Fun Function
 * ===========================*/
require get_template_directory() . '/inc/coustom_post_type/fun.php';

/**===========================
 * Schedule Function
 * ===========================*/
require get_template_directory() . '/inc/coustom_post_type/schedule.php';

/**===========================
 * Service Function
 * ===========================*/
require get_template_directory() . '/inc/coustom_post_type/service.php';

/**===========================
 * Service Function
 * ===========================*/
require get_template_directory() . '/inc/coustom_post_type/clients.php';

/**===========================
 * Portfolio Function
 * ===========================*/
require get_template_directory() . '/inc/coustom_post_type/portfolio.php';

/**==============================
 * Pricing Function
 * ===========================*/
require get_template_directory() . '/inc/coustom_post_type/pricing.php';

/**===========================
 * Menu Function
 * ===========================*/

function mediplus_register_menus() {

    register_nav_menus( array(
        'top_menu' => __( 'Top Menu', 'mediplus' ),
        'primary' => __( 'Primary Menu', 'mediplus' ),
        'footer_menu_one' => __( 'Footer Menu', 'mediplus' ),
        'footer_menu_two' => __( 'Footer Menu Two', 'mediplus' ),
    ) );
}
add_action( 'init', 'mediplus_register_menus' );


/**===========================
 * Custom Class Add in Li Function
 * ===========================*/

function add_class_on_li($classes, $item, $args) {
    if(isset($args->add_li_class)) {
        $classes[] = $args->add_li_class;
    }
    return $classes;
}
add_filter('nav_menu_css_class', 'add_class_on_li', 1, 3);


/**===========================
 * Custom Class Add Link in a tag Function
 * ===========================*/
function add_menu_link_class( $atts ) {
        $atts['class'] = 'sobuj';
    
    return $atts;
}
add_filter( 'nav_menu_link_attributes', 'add_menu_link_class', 1, 3 );


/**===========================
 * Custom Class Active Add in Li Function
 * ===========================*/
function add_active_class($classes, $item) {
    if (in_array('current-menu-item', $classes)) {
        $classes[] = 'active';
    }
    return $classes;
}
add_filter('nav_menu_css_class', 'add_active_class', 10, 2);

/*===========================
 * Contact Form Function
 * ===========================*/

function mediplus_handle_contact_form() {

    if (
        isset($_POST['mediplus_contact_nonce']) &&
        wp_verify_nonce($_POST['mediplus_contact_nonce'], 'mediplus_contact_action')
    ) {

        $name    = sanitize_text_field($_POST['name']);
        $email   = sanitize_email($_POST['email']);
        $phone   = sanitize_text_field($_POST['phone']);
        $subject = sanitize_text_field($_POST['subject']);
        $message = sanitize_textarea_field($_POST['message']);

        $to = get_option('admin_email');

        $headers = array(
            'Content-Type: text/html; charset=UTF-8',
            'Reply-To: ' . $name . ' <' . $email . '>',
        );

        $body  = "<h3>New Contact Message</h3>";
        $body .= "<p><strong>Name:</strong> {$name}</p>";
        $body .= "<p><strong>Email:</strong> {$email}</p>";
        $body .= "<p><strong>Phone:</strong> {$phone}</p>";
        $body .= "<p><strong>Message:</strong><br>{$message}</p>";

        $sent = wp_mail($to, $subject, $body, $headers);

        if ($sent) {
            wp_redirect(add_query_arg('success', '1', wp_get_referer()));
        } else {
            wp_redirect(add_query_arg('error', 'Mail not sent', wp_get_referer()));
        }

        exit;
    }
}
add_action('admin_post_nopriv_mediplus_contact', 'mediplus_handle_contact_form');
add_action('admin_post_mediplus_contact', 'mediplus_handle_contact_form');
