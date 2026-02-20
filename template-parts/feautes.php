		<section class="Feautes section">
			<div class="container">
				<div class="row">
					<div class="col-lg-12">
						<div class="section-title">
							<h2>We Are Always Ready to Help You & Your Family</h2>
							<img src="<?php echo get_template_directory_uri();?>/assets/img/section-img.png" alt="#">
							<p>Lorem ipsum dolor sit amet consectetur adipiscing elit praesent aliquet. pretiumts</p>
						</div>
					</div>
				</div>
				<div class="row">
					<?php 
						$helps = new WP_Query(array(
							'post_type' => 'help',
							'posts_per_page' => 3,
							'order' => 'ASC',
						));
						if($helps->have_posts()):
							while($helps->have_posts()): $helps->the_post();
					?>
					<div class="col-lg-4 col-12">
						<!-- Start Single features -->
						<div class="single-features">
							<div class="signle-icon">
								<i class="<?php echo get_post_meta(get_the_ID(), '_help_icon', true); ?>"></i>
							</div>
							<h3><?php the_title(); ?></h3>
							<p><?php the_excerpt(); ?></p>
						</div>
						<!-- End Single features -->
					</div>
					<?php 
							endwhile;
						endif;
						wp_reset_postdata();
					?>
				</div>
			</div>
		</section>