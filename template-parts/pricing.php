<section class="pricing-table section">
			<div class="container">
				<div class="row">
					<div class="col-lg-12">
						<div class="section-title">
							<h2>We Provide You The Best Treatment In Resonable Price</h2>
							<img src="<?php echo get_template_directory_uri();?>/assets/img/section-img.png" alt="#">
							<p>Lorem ipsum dolor sit amet consectetur adipiscing elit praesent aliquet. pretiumts</p>
						</div>
					</div>
				</div>
				<div class="row">
					<?php
						// Fetch all pricing posts
						$pricing_posts = new WP_Query(array(
							'post_type'      => 'pricing',
							'posts_per_page' => 3,
							'order'          => 'ASC',
						));

						if ($pricing_posts->have_posts()):
							while ($pricing_posts->have_posts()): $pricing_posts->the_post();

								// Get custom fields
								$price        = get_post_meta(get_the_ID(), 'pricing_amount', true);
								$icon_class   = get_post_meta(get_the_ID(), 'pricing_icon_class', true);
								$booking_url  = get_post_meta(get_the_ID(), 'pricing_booking_url', true);

								// Features available
								$features_available = get_post_meta(get_the_ID(), 'features_available', true); // array of arrays
								// Features unavailable
								$features_unavailable = get_post_meta(get_the_ID(), 'features_unavailable', true); // array of arrays
								?>
								
								<div class="col-lg-4 col-md-12 col-12">
									<div class="single-table">
										<!-- Table Head -->
										<div class="table-head">
											<div class="icon">
												<i class="<?php echo esc_attr($icon_class); ?>"></i>
											</div>
											<h4 class="title"><?php the_title(); ?></h4>
											<div class="price">
												<p class="amount">$<?php echo esc_html($price); ?><span>/ Per Visit</span></p>
											</div>  
										</div>

										<!-- Table List -->
										<ul class="table-list">
											<?php 
											// Available features
											if (!empty($features_available)) {
												foreach ($features_available as $feature) {
													echo '<li><i class="icofont icofont-ui-check"></i>' . esc_html($feature['feature_available']) . '</li>';
												}
											}

											// Unavailable features
											if (!empty($features_unavailable)) {
												foreach ($features_unavailable as $feature) {
													echo '<li class="cross"><i class="icofont icofont-ui-close"></i>' . esc_html($feature['feature_unavailable']) . '</li>';
												}
											}
											?>
										</ul>

										<div class="table-bottom">
											<a class="btn" href="<?php echo esc_url($booking_url); ?>">Book Now</a>
										</div>
										<!-- Table Bottom -->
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