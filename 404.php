<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width">
	<link rel="pingback" href="<?php bloginfo('pingback_url'); ?>">

	<?php wp_head(); ?>
</head>

<?php

$image = !empty(get_field('not_found_image', 'options')) ? get_field('not_found_image', 'options') : [];
$title = !empty(get_field('not_found_title', 'options')) ? get_field('not_found_title', 'options') : 'Your text here...';
$description = !empty(get_field('not_found_description', 'options')) ? get_field('not_found_description', 'options') : 'Your text here...';
// $back = get_field('back_to_home', 'options');



?>

<body <?php body_class('bg-white'); ?>>

	<?php do_action('tailpress_site_before'); ?>

	<div id="page" class="">

		<?php do_action('tailpress_header'); ?>

		<?php do_action('vo_header'); ?>

		<div id="content" class="site-content mt-[var(--header-height)]">

			<?php do_action('tailpress_content_start');

			?>

			<main>
				<div block-name="404-page" class="container-base">
					<div class="container-xs flex justify-center items-center">
						<div class="flex py-10 lg:py-16 2xl:py-20 6xl:py-100 max-w-[1173px] w-full flex-col 
						xl:flex-row justify-between items-center gap-[30px]  xl:gap-[30px] 2xl:gap-[50px] 4xl:gap-[100px]">
							<img class="object-cover aspect-[572/466]" src="<?= esc_url($image['url']) ?>"
								alt="<?= esc_attr($image['alt'] ?? '') ?>">
							<div class="flex flex-col justify-center items-center gap-5">
								<div class="text-black-80 heading2 font-secondary font-semibold leading-120 whitespace-nowrap"><?= $title ?></div>
								<div class="text-black-60 font-primary text-body-md font-normal leading-150 text-center"><?= $description ?></div>
								<a href="<?php echo home_url(); ?>" class="inline-flex group justify-center hover:bg-logo-green mt-5 items-center px-[28px] transition-all duration-300 py-4 w-full bg-logo-orange">
									<span class="text-black text-button group-hover:text-white  mr-3 leading-100 font-semibold font-secondary">Back to Home</span>
									<svg class="text-black group-hover:text-white group-hover:translate-x-2 transition-all duration-300" xmlns="http://www.w3.org/2000/svg" width="15" height="13" viewBox="0 0 15 13" fill="none">
										<path d="M2.47955e-05 6.21397C2.47955e-05 6.37973 0.0658722 6.5387 0.183083 6.65591C0.300293 6.77312 0.459264 6.83897 0.625025 6.83897H12.8672L8.30471 11.3937C8.18735 11.5121 8.12151 11.6722 8.12151 11.839C8.12151 12.0057 8.18735 12.1658 8.30471 12.2843C8.42417 12.3998 8.58385 12.4644 8.75002 12.4644C8.9162 12.4644 9.07587 12.3998 9.19534 12.2843L14.8203 6.65928C14.9377 6.54078 15.0035 6.38074 15.0035 6.21397C15.0035 6.04719 14.9377 5.88715 14.8203 5.76865L9.19534 0.143653C9.0739 0.0439885 8.91974 -0.00694389 8.76283 0.000762405C8.60592 0.0084687 8.45749 0.0742627 8.34641 0.185347C8.23532 0.296431 8.16953 0.444863 8.16182 0.601771C8.15411 0.758678 8.20505 0.912843 8.30471 1.03428L12.8672 5.58897H0.625025C0.459264 5.58897 0.300293 5.65481 0.183083 5.77202C0.0658722 5.88923 2.47955e-05 6.0482 2.47955e-05 6.21397Z"
											fill="currentColor" />
									</svg>
								</a>
							</div>
						</div>
					</div>
				</div>
			</main>

			<?php do_action('tailpress_content_end'); ?>

		</div>

		<?php do_action('tailpress_content_after'); ?>

		<?php do_action('vo_footer'); ?>

	</div>

	<?php wp_footer(); ?>

</body>

</html>