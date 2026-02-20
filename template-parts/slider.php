		<section class="slider">
		<?php
			$args = array(
				'post_type' => 'slider',
				'posts_per_page' => 5,
			);

			$slider_query = new WP_Query( $args );

			if ( $slider_query->have_posts() ) {
				echo '<div class="hero-slider">';
				while ( $slider_query->have_posts() ) {
					$slider_query->the_post();
					$image_url = get_the_post_thumbnail_url( get_the_ID(), 'full' );
					?>
					<!-- Start Single Slider -->
					<div class="single-slider" style="background-image:url('<?php echo esc_url( $image_url ); ?>')">
						<div class="container">
							<div class="row">
								<div class="col-lg-7">
									<div class="text">
										<h1><?php the_title(); ?></h1>
										<p><?php the_excerpt(); ?></p>
										<div class="button">
											<a href="<?php the_permalink(); ?>" class="btn">Get Appointment</a>
											<a href="<?php the_permalink(); ?>" class="btn primary">Learn More</a>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<!-- End Single Slider -->
					<?php
				}
				echo '</div>';
				wp_reset_postdata();
			} else {
				echo '<p>No sliders found.</p>';
			}
		?>
		</section>