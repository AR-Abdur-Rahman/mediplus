<div id="fun-facts" class="fun-facts section overlay">
			<div class="container">
				<div class="row">
				<?php
				$fun_args = array(
					'post_type' 		=> 'fun',
					'posts_per_page'	=> 4,
					'order' 			=> 'ASC',
				);
				$fun_query = new WP_Query($fun_args);
				if ($fun_query->have_posts()) :
					while ($fun_query->have_posts()) : $fun_query->the_post();
						$icon = get_post_meta(get_the_ID(), '_fun_icon', true);
						?>
					<div class="col-lg-3 col-md-6 col-12">
						<!-- Start Single Fun -->
						<div class="single-fun">
							<i class="<?php echo esc_attr($icon); ?>"></i>
							<div class="content">
								<span class="counter"><?php the_title(); ?></span>
								<p><?php echo the_excerpt(); ?></p>
							</div>
						</div>
						<!-- End Single Fun -->
					</div>
				<?php
					endwhile;
					endif;
					wp_reset_postdata();
				?>
				</div>
			</div>
		</div>