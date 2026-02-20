<?php get_header(); ?>

<!-- Breadcrumbs -->
<div class="breadcrumbs overlay">
    <div class="container">
        <div class="bread-inner">
            <div class="row">
                <div class="col-12">
                    <h2><?php the_title(); ?></h2>
                    <ul class="bread-list">
                        <li><a href="<?php echo home_url(); ?>">Home</a></li>
                        <li><i class="icofont-simple-right"></i></li>
                        <li class="active"><?php the_title(); ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Breadcrumbs -->

<!-- Start Portfolio Details Area -->
<section class="pf-details section">
    <div class="container">
        <div class="row">
            <div class="col-12">

            <?php if(have_posts()) : while(have_posts()) : the_post(); ?>

                <div class="inner-content">
						<div class="image-slider">
							<div class="pf-details-slider">
								<img src="<?php echo get_template_directory_uri(); ?>/assets/img/call-bg.jpg" alt="#">
								<img src="<?php echo get_template_directory_uri(); ?>/assets/img/call-bg.jpg" alt="#">
								<img src="<?php echo get_template_directory_uri(); ?>/assets/img/call-bg.jpg" alt="#">
							</div>
						</div>

                    <!-- Portfolio Details -->
                    <div class="date">
                        <ul>
							<li><span>Category :</span> 
                                <?php 
                                $categories = get_the_terms(get_the_ID(), 'portfolio_category');
                                if ($categories && !is_wp_error($categories)) {
                                    $cat_names = wp_list_pluck($categories, 'name');
                                    echo implode(', ', $cat_names);
                                }
                                ?>
                            </li>

                            <li><span>Date :</span> <?php echo get_the_date('F d, Y'); ?></li>

							<li><span>Client :</span> 
                                <?php 
                                $clients = get_the_terms(get_the_ID(), 'portfolio_client');
                                if ($clients && !is_wp_error($clients)) {
                                    $client_names = wp_list_pluck($clients, 'name');
                                    echo implode(', ', $client_names);
                                }
                                ?>
                            </li>
                            <li><span>Tags :</span> 
                                <?php 
                                $tags = get_the_terms(get_the_ID(), 'portfolio_tags');
                                if ($tags && !is_wp_error($tags)) {
                                    $tag_names = wp_list_pluck($tags, 'name');
                                    echo implode(', ', $tag_names);
                                }
                                ?>
                            </li>
                        </ul>
                    </div>

                    <!-- Content -->
                    <div class="body-text">
						<h3><?php the_title(); ?></h3>
                        <?php the_content(); ?>

                        <!-- Share -->
                        <div class="share">
                            <h4>Share Now -</h4>
                            <ul>
                                <li>
                                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_permalink()); ?>" target="_blank">
                                        <i class="fa fa-facebook-official" aria-hidden="true"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(get_permalink()); ?>&text=<?php echo urlencode(get_the_title()); ?>" target="_blank">
                                        <i class="fa fa-twitter" aria-hidden="true"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode(get_permalink()); ?>" target="_blank">
                                        <i class="fa fa-linkedin" aria-hidden="true"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>

                    </div>

                </div>

            <?php endwhile; endif; ?>

            </div>
        </div>
    </div>
</section>
<!-- End Portfolio Details Area -->

<?php get_footer(); ?>