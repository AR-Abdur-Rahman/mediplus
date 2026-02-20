		<section class="why-choose section" >
			<div class="container">
				<div class="row">
					<div class="col-lg-12">
					<?php
					$serivce = get_option('mediplus');

					$services_section_title = isset($serivce['services_section_title']) ? $serivce['services_section_title'] : '';

					$services_section_text = isset($serivce['services_section_text']) ? $serivce['services_section_text'] : '';

					?>
						<div class="section-title">
							<h2><?php echo esc_html($services_section_title); ?></h2>
							<img src="<?php echo get_template_directory_uri();?>/assets/img/section-img.png" alt="#">
							<p><?php echo esc_html($services_section_text); ?></p>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-lg-6 col-12">
					
					<?php

						$services_post = get_option('mediplus');

						$services_post_one_title = isset($services_post['services_posts']) ? $services_post['services_posts'] : '';

						$services_post_one_text = isset($services_post['services_posts_textarea']) ? $services_post['services_posts_textarea'] : '';

						$services_post_f1 = isset($services_post['services_posts_f1']) ? $services_post['services_posts_f1'] : '';

						$services_post_f2 = isset($services_post['services_posts_f2']) ? $services_post['services_posts_f2'] : '';

						$services_post_link = isset($services_post['services_posts_video']) ? $services_post['services_posts_video'] : '';

					?>
						<!-- Start Choose Left -->
						<div class="choose-left">
							<h3><?php echo esc_html($services_post_one_title); ?></h3>
							<p><?php echo esc_html($services_post_one_text); ?></p>
							<div class="row">
								<div class="col-lg-6">
									<ul class="list">
										<?php if (!empty($services_post_f1)) : ?>
											<?php foreach ($services_post_f1 as $f1) : ?>
												<li><i class="fa fa-caret-right"></i><?php echo esc_html($f1['f-1']); ?></li>
											<?php endforeach; ?>
										<?php endif; ?>
										<!-- <li><i class="fa fa-caret-right"></i>Maecenas vitae luctus nibh. </li>
										<li><i class="fa fa-caret-right"></i>Duis massa massa.</li>
										<li><i class="fa fa-caret-right"></i>Aliquam feugiat interdum.</li> -->
									</ul>
								</div>
								<div class="col-lg-6">
									<ul class="list">
										<?php if (!empty($services_post_f2)) : ?>
											<?php foreach ($services_post_f2 as $f2) : ?>
												<li><i class="fa fa-caret-right"></i><?php echo esc_html($f2['f-2']); ?></li>
											<?php endforeach; ?>
										<?php endif; ?>
										<!-- <li><i class="fa fa-caret-right"></i>Duis massa massa.</li>
										<li><i class="fa fa-caret-right"></i>Aliquam feugiat interdum.</li> -->
									</ul>
								</div>
							</div>
						</div>
						<!-- End Choose Left -->
					</div>
					<div class="col-lg-6 col-12">
						<!-- Start Choose Rights -->
						<div class="choose-right" style="background-image:url('<?php echo get_template_directory_uri();?>/assets/img/video-bg.jpg');">
							<div class="video-image">
								<!-- Video Animation -->
								<div class="promo-video">
									<div class="waves-block">
										<div class="waves wave-1"></div>
										<div class="waves wave-2"></div>
										<div class="waves wave-3"></div>
									</div>
								</div>
								<!--/ End Video Animation -->
								<a href="<?php echo esc_url($services_post_link); ?>" class="video video-popup mfp-iframe"><i class="fa fa-play"></i></a>
							</div>
						</div>
						<!-- End Choose Rights -->
					</div>
				</div>
			</div>
		</section>