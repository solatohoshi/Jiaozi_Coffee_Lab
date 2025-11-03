<?php get_header(); ?>

	<main>
		<section class="hero">
			<div class="h1container">
			<h1>Passion in Every Pour</h1>
			<button>Book a Course</button>
			</div>
		</section>
		<section class="AboutMe">
			<div class="aboutme_content">
			<h2>About Me</h2>
			<p>My journey with coffee began in 2015. I’ve worked in different coffee shops around the world, from China, Australia to Canada. Coffee is more than just a job to me; it’s the spark that fuels my life. I’ve honed my skills along the path and continued to learn. Some of my achievements include:</p>
			<ul>
				<li>🥈Canadian Latte Art Championship 2025</li>
				<li>☕SCA Barista Professional Level</li>
				<li>🥄SCA Sensory Professional Level</li>
			</ul>
			</div>
			<div class="aboutme_image">
				<img src="<?php echo get_template_directory_uri(); ?>/assets/images/aboutme.jpeg" alt="About Me Image" />
			</div>
		</section>
		<section class="courses">
			<div class="courses_container">
			<h2>What I Offer</h2>
			<div class="course-list">
				<div class="course-item">
					<div class="course-image">
						<img src="<?php echo get_template_directory_uri(); ?>/assets/images/c1.jpg" alt="machine" />
					</div>
					<div class="course-content">
					<h3>1 on 1 Latte Art</h3>
					<p>2 Hour Course</p>
					<p>$120 Per Person</p>
					</div>
				</div>
				<div class="course-item">
					<div class="course-image">
						<img src="<?php echo get_template_directory_uri(); ?>/assets/images/c2.jpg" alt="twocups" />
					</div>
					<div class="course-content">
					<h3>1 on 2 Latte Art</h3>
						<p>2 Hour Course</p>
						<p>$100 Per Person</p>
					</div>
				</div>
				<div class="course-item">
					<div class="course-image">
						<img src="<?php echo get_template_directory_uri(); ?>/assets/images/c3.jpg" alt="customize" />
					</div>
					<div class="course-content">
					<h3>Customize Your Experience</h3>
					<p>Contact me for more personalized coffee courses :)</p>
					</div>
				</div>
			</div>
			</div>
		</section>
		<section class="gallery">
			<h2>Gallery</h2>
			<div class="gallery-wrapper">
			<div class="gallery-slider">
				<img src="<?php echo get_template_directory_uri(); ?>/assets/images/g1.jpg" alt="Latte Art 1" />
				<img src="<?php echo get_template_directory_uri(); ?>/assets/images/12.jpg" alt="Latte Art 2" />
				<img src="<?php echo get_template_directory_uri(); ?>/assets/images/5.jpeg" alt="Latte Art 3" />
				<img src="<?php echo get_template_directory_uri(); ?>/assets/images/7.jpg" alt="Latte Art 4" />
				<img src="<?php echo get_template_directory_uri(); ?>/assets/images/8.jpg" alt="Latte Art 5" />
				<img src="<?php echo get_template_directory_uri(); ?>/assets/images/9.jpg" alt="Latte Art 6" />
				<img src="<?php echo get_template_directory_uri(); ?>/assets/images/10.jpg" alt="Latte Art 7" />
				<img src="<?php echo get_template_directory_uri(); ?>/assets/images/11.jpg" alt="Latte Art 8" />
				<img src="<?php echo get_template_directory_uri(); ?>/assets/images/pic4.jpeg" alt="Latte Art 9" />
				<img src="<?php echo get_template_directory_uri(); ?>/assets/images/cat.jpeg" alt="cat" />
			</div>
			</div>
		</section>

	</main>

<?php get_footer(); ?>