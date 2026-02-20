		<!-- Nav Header Area -->
		<header class="header" >
			<!-- Topbar -->
			<div class="topbar">
				<div class="container">
					<div class="row">
						<div class="col-lg-6 col-md-5 col-12">
						<?php
							wp_nav_menu(array(
								'theme_location' => 'top_menu',
								'container' => false,
								'menu_class' => 'top-link',
							));
						?>
							<!-- Contact -->
							<!-- <ul class="top-link">
								<li><a href="#">About</a></li>
								<li><a href="#">Doctors</a></li>
								<li><a href="#">Contact</a></li>
								<li><a href="#">FAQ</a></li>
							</ul> -->
							<!-- End Contact -->
						</div>
						<div class="col-lg-6 col-md-7 col-12">
						<?php
						$options = get_option('mediplus');
						$top_header_email = isset($options['top_header_email']) ? $options['top_header_email'] : '';
						$top_header_phone = isset($options['top_header_phone']) ? $options['top_header_phone'] : '';
						?>
							<!-- Top Contact -->
							<ul class="top-contact">
								<li><i class="fa fa-phone"></i><?php echo esc_html($top_header_phone); ?></li>
								<li><i class="fa fa-envelope"></i><a href="mailto:<?php echo esc_attr($top_header_email); ?>"><?php echo esc_html($top_header_email); ?></a></li>
							</ul>
							<!-- End Top Contact -->
						</div>
					</div>
				</div>
			</div>
			<!-- End Topbar -->
			<!-- Header Inner -->
			<div class="header-inner">
				<div class="container">
					<div class="inner">
						<div class="row">
							<div class="col-lg-3 col-md-3 col-12">
								<?php
								$options = get_option('mediplus');

								$logo_id = isset($options['site_logo']['id']) ? $options['site_logo']['id'] : '';
								$logo_url = $logo_id ? wp_get_attachment_url($logo_id) : get_template_directory_uri() . '/assets/img/logo.png';
								?>

								<div class="logo">
									<a href="<?php echo esc_url(home_url('/')); ?>">
										<img src="<?php echo esc_url($logo_url); ?>" alt="<?php bloginfo('name'); ?>">
									</a>
								</div>

								<!-- End Logo -->
								<!-- Mobile Nav -->
								<div class="mobile-nav"></div>
								<!-- End Mobile Nav -->
							</div>
							<div class="col-lg-7 col-md-9 col-12">
								<!-- Main Menu -->
							<?php
								wp_nav_menu(array(
									'theme_location' => 'primary',
									'container' => false,
									'menu_class' => 'nav menu',
									'add_li_class' => 'abdur_rahman',
								));
							?>
								<!--/ End Main Menu -->
							</div>
							<div class="col-lg-2 col-12">
								<div class="get-quote">
									<a href="<?php the_permalink(); ?>" class="btn">Book Appointment</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!--/ End Header Inner -->
		</header>
		<!-- End Header Area -->