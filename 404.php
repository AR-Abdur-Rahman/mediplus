<?php get_header(); ?>

<section class="error-page section">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 offset-lg-3 col-12">
                <div class="error-inner">
                    <h1>404<span>Oops! Sorry, we can't find that page!</span></h1>
                    <p>
                        <?php _e('It looks like nothing was found at this location. Maybe try a search?', 'mediplus'); ?>
                    </p>

                    <form role="search" method="get" class="search-form" action="<?php echo home_url('/'); ?>">
                        <input type="search" placeholder="Search from Here" value="<?php echo get_search_query(); ?>" name="s">
                        <button class="btn" type="submit">
                            <i class="fa fa-search"></i>
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
