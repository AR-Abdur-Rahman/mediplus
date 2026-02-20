<?php get_header();?>
		
		<!-- Breadcrumbs -->
		<div class="breadcrumbs overlay">
			<div class="container">
				<div class="bread-inner">
					<div class="row">
						<div class="col-12">
							<h2>Blog Single</h2>
							<ul class="bread-list">
								<li><a href="<?php echo home_url(); ?>">Home</a></li>
								<li><i class="icofont-simple-right"></i></li>
								<li class="active">Blog Single</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- End Breadcrumbs -->
		
		<!-- Single News -->
		<section class="news-single section">
			<div class="container">
				<div class="row">
					<div class="col-lg-8 col-12">
						<div class="row">
							<div class="col-12">
							<!-- =============== Single Post ================== -->
							<?php while ( have_posts() ) : the_post(); ?>

							<div class="single-main">

								<!-- News Head -->
								<div class="news-head">
									<?php if ( has_post_thumbnail() ) : ?>
										<?php the_post_thumbnail('medium'); ?>
									<?php endif; ?>
								</div>

								<!-- News Title -->
								<h1 class="news-title">
									<a href="<?php the_permalink(); ?>">
										<?php the_title(); ?>
									</a>
								</h1>

								<!-- Meta -->
								<div class="meta">
									<div class="meta-left">

										<span class="author">
											<a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta('ID') ) ); ?>">
												<?php echo get_avatar( get_the_author_meta('ID'), 60 ); ?>
												<?php the_author(); ?>
											</a>
										</span>

										<span class="date">
											<i class="fa fa-clock-o"></i>
											<?php echo get_the_date('d M, Y'); ?>
										</span>

									</div>

									<div class="meta-right">
										<span class="comments">
											<i class="fa fa-comments"></i>
											<?php echo get_comments_number(); ?> Comments
										</span>

										<span class="views">
											<i class="fa fa-eye"></i>
											<?php 
											$views = get_post_meta(get_the_ID(), 'post_views_count', true); 
											echo $views ? $views : '0'; 
											?> Views
										</span>
									</div>
								</div>

								<!-- News Text -->
								<div class="news-text">
									<?php the_content(); ?>
								</div>

							</div>

							<!-- Comments Section -->
							<?php comments_template(); ?>

							<?php endwhile; ?>
							<!-- =============== Single Post ================== -->
							</div>
						</div>
					</div>
					<div class="col-lg-4 col-12">
						<div class="main-sidebar">
							<!-- Single Widget -->
							<div class="single-widget search">
								<div class="ajax-search">
									<input type="text" id="ajax-search-input" placeholder="Search Here..." autocomplete="off">
									<div id="ajax-search-results"></div>
								</div>
							</div>
							<!--/ End Single Widget -->
							<!-- Single Widget -->
							<div class="single-widget category">
								<h3 class="title">Blog Categories</h3>
								<?php
									$allcat = get_categories();
									if ( $allcat ) {
										echo '<ul class="categor-list">';
										foreach( $allcat as $blog){
											echo '<li><a href="' . get_category_link($blog->term_id) . '">' . $blog->name . '</a></li>';
											echo '</ul>';
										}
									}
								?>
							</div>
							<!--/ End Single Widget -->
							<!-- Single Widget -->
							<div class="single-widget recent-post">
								<h3 class="title">Recent Posts</h3>

							<?php
							$recent_posts = new WP_Query(array(
								'post_type'      => 'post',
								'posts_per_page' => 5,
								'post_status'    => 'publish'
							));

							if ( $recent_posts->have_posts() ) :
								while ( $recent_posts->have_posts() ) : $recent_posts->the_post();
							?>

								<!-- Single Post -->
								<div class="single-post">
									<div class="image">
										<a href="<?php the_permalink(); ?>">
											<?php 
											if ( has_post_thumbnail() ) {
												the_post_thumbnail('thumbnail');
											} else {
												echo '<img src="' . get_template_directory_uri() . '/assets/img/blog-sidebar1.jpg" alt="default">';
											}
											?>
										</a>
									</div>

									<div class="content">
										<h5>
											<a href="<?php the_permalink(); ?>">
												<?php the_title(); ?>
											</a>
										</h5>

										<ul class="comment">
											<li>
												<i class="fa fa-calendar"></i>
												<?php echo get_the_date('M d, Y'); ?>
											</li>

											<li>
												<i class="fa fa-commenting-o"></i>
												<?php echo get_comments_number(); ?>
											</li>
										</ul>
									</div>
								</div>

							<?php
								endwhile;
								wp_reset_postdata();
							endif;
							?>

							</div>
							<!--/ End Single Widget -->
							<!-- Single Widget -->
							<!--/ End Single Widget -->
							<!-- Single Widget -->
							<div class="single-widget side-tags">
								<h3 class="title">Tags</h3>
								<?php
								$posttags = get_the_tags();
								if ( $posttags ) {
									echo '<ul class="tag">';
									foreach( $posttags as $tag ) {
										echo '<li><a href="' . get_tag_link($tag->term_id) . '">' . esc_html($tag->name) . '</a></li>';
									}
									echo '</ul>';
								}
								?>

							</div>
							<!--/ End Single Widget -->
						</div>
					</div>
				</div>
			</div>
		</section>
		<!--/ End Single News -->
		
		<!-- Footer Area -->
<?php get_footer(); ?>