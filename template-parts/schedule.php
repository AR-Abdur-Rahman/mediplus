		<section class="schedule">
			<div class="container">
				<div class="schedule-inner">
					<div class="row">
					<?php
					$args = array(
						'post_type' 		=> 'schedule',
						'posts_per_page' 	=> 3,
						'order'				=> 'ASC'
					);
					$schedule_query = new WP_Query($args);
					if($schedule_query->have_posts()):
						while($schedule_query->have_posts()): $schedule_query->the_post();
					?>
						<div class="col-lg-4 col-md-6 col-12 ">
							<!-- single-schedule -->
							<div class="single-schedule first">
								<div class="inner">
									<div class="icon">
										<i class="fa fa-ambulance"></i>
									</div>
									<div class="single-content">
										<span><?php the_excerpt(); ?></span>
										<h4><?php the_title(); ?></h4>
										<p><?php the_content(); ?></p>
										<a href="<?php the_permalink(); ?>">LEARN MORE<i class="fa fa-long-arrow-right"></i></a>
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
			</div>
		</section>