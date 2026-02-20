<div class="clients overlay">
			<div class="container">
				<div class="row">
					<div class="col-lg-12 col-md-12 col-12">
						<div class="owl-carousel clients-slider">
						<?php
							$args = array(
								'post_type' => 'clients',
								'order' 	=> 'ASC'
							);
							$clients_query = new WP_Query( $args );
							if ( $clients_query->have_posts() ) {
								while ( $clients_query->have_posts() ) {
									$clients_query->the_post();
									?>
									<div class="single-clients">
										<?php the_post_thumbnail(); ?>
									</div>
									<?php
								}
								wp_reset_postdata();
							} else {
								echo '<p>No clients found.</p>';
							}
						?>
						</div>
					</div>
				</div>
			</div>
		</div>