<section class="blog section" id="blog">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <h2>Keep up with Our Most Recent Medical News.</h2>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/section-img.png" alt="#">
                    <p>Lorem ipsum dolor sit amet consectetur adipiscing elit praesent aliquet. pretiumts</p>
                </div>
            </div>
        </div>

        <div class="row">
        <?php
            $args = array(
                'post_type'      => 'post',
                'posts_per_page' => 3,
                'order'          => 'DESC'
            );

            $custom_query = new WP_Query($args);

            if ($custom_query->have_posts()) :
                while ($custom_query->have_posts()) : $custom_query->the_post();
        ?>
            <div class="col-lg-4 col-md-6 col-12">
                <div class="single-news">
                    
                    <div class="news-head">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('medium'); ?>
                        <?php endif; ?>
                    </div>

                    <div class="news-body">
                        <div class="news-content">
                            
                            <div class="date">
                                <?php echo get_the_date('d M, Y'); ?>
                            </div>

                            <h2>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h2>

                            <p class="text">
                                <?php echo wp_trim_words(get_the_excerpt(), 15); ?>
                            </p>

                        </div>
                    </div>
                </div>
            </div>
        <?php
                endwhile;
                wp_reset_postdata();
            endif;
        ?>
        </div>
    </div>
</section>
