<?php
/**
 * Single template for JSCI Apparel
 * File: single-jsci-apparel.php
 */

get_header();

if ( have_posts() ) :
	while ( have_posts() ) :
		the_post();

		$post_id = get_the_ID();

		// Basic ACF fields
		$product_subtitle        = get_field('product_subtitle', $post_id);
		$product_code            = get_field('product_code', $post_id);
		$short_description       = get_field('short_description', $post_id);
		$main_product_image      = get_field('main_product_image', $post_id);

		$fabric                  = get_field('fabric', $post_id);
		$gsm                     = get_field('gsm', $post_id);
		$available_sizes         = get_field('available_sizes', $post_id);
		$available_colors        = get_field('available_colors', $post_id);

		// Gallery images
		$gallery_fields = array(
			get_field('product_gallery_image_1', $post_id),
			get_field('product_gallery_image_2', $post_id),
			get_field('product_gallery_image_3', $post_id),
			get_field('product_gallery_image_4', $post_id),
			get_field('product_gallery_image_5', $post_id),
		);

		$gallery_images = array();

		if ( ! empty($main_product_image) && is_array($main_product_image) && ! empty($main_product_image['url']) ) {
			$gallery_images[] = $main_product_image;
		}

		foreach ( $gallery_fields as $img ) {
			if ( ! empty($img) && is_array($img) && ! empty($img['url']) ) {
				$gallery_images[] = $img;
			}
		}

		// Remove duplicate images by URL
		$unique_gallery = array();
		$seen_urls = array();

		foreach ( $gallery_images as $img ) {
			if ( ! in_array($img['url'], $seen_urls, true) ) {
				$unique_gallery[] = $img;
				$seen_urls[] = $img['url'];
			}
		}

		$gallery_images = $unique_gallery;

		// Categories
		$terms = get_the_terms($post_id, 'jsci-apparel-category');


		// Main displayed image
		$hero_image = ! empty($gallery_images[0]) ? $gallery_images[0] : null;

		// Contact URL
		$contact_url = home_url('/contact-us/?product=' . rawurlencode(get_the_title()));

		// Inline styles are omitted from this excerpt.
		?>

		<div class="jsci-product-wrap">

			<div class="jsci-breadcrumbs">
				<a href="<?php echo esc_url(home_url('/')); ?>">Home</a> /
				<a href="<?php echo esc_url(get_post_type_archive_link('jsci-apparel')); ?>">Products</a>
				<?php
				if ( $terms && ! is_wp_error($terms) ) {
					$first_term = reset($terms);
					echo ' / <a href="' . esc_url(get_term_link($first_term)) . '">' . esc_html($first_term->name) . '</a>';
				}
				?>
				/ <span><?php the_title(); ?></span>
			</div>

			<div class="jsci-product-top">

				<div class="jsci-gallery-box">
					<div class="jsci-main-image">
						<button
							type="button"
							id="jsciGalleryToggle"
							class="jsci-gallery-toggle"
							aria-label="Pause slideshow">
							❚❚
						</button>
						<?php if ( $hero_image ) : ?>
							<a
								id="jsciMainImageLink"
								href="<?php echo esc_url($hero_image['url']); ?>"
								target="_blank"
								rel="noopener"
							>
								<img
									id="jsciSOHANMainProductImage"
									src="<?php echo esc_url($hero_image['url']); ?>"
									alt="<?php echo esc_attr(!empty($hero_image['alt']) ? $hero_image['alt'] : get_the_title()); ?>"
								>
							</a>
						<?php else : ?>
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail('large', array('id' => 'jsciSOHANMainProductImage')); ?>
							<?php endif; ?>
						<?php endif; ?>
					</div>

					<?php if ( ! empty($gallery_images) ) : ?>
						<div class="jsci-thumbs">
							<?php foreach ( $gallery_images as $index => $img ) : ?>
								<button
									type="button"
									class="jsci-thumb <?php echo $index === 0 ? 'active' : ''; ?>"
									data-full="<?php echo esc_url($img['url']); ?>"
									data-alt="<?php echo esc_attr(!empty($img['alt']) ? $img['alt'] : get_the_title()); ?>"
									aria-label="<?php echo esc_attr__('View product image', 'textdomain'); ?>"
								>
									<img src="<?php echo esc_url($img['sizes']['medium'] ?? $img['url']); ?>" alt="<?php echo esc_attr(!empty($img['alt']) ? $img['alt'] : get_the_title()); ?>">
								</button>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>

				<div class="jsci-product-side">

					<?php if ( $terms && ! is_wp_error($terms) ) : ?>
						<div class="jsci-term-badges">
							<?php foreach ( $terms as $term ) : ?>
								<span class="jsci-term-badge"><?php echo esc_html($term->name); ?></span>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<h1 class="jsci-title"><?php the_title(); ?></h1>

					<?php if ( $product_subtitle ) : ?>
						<p class="jsci-subtitle"><?php echo esc_html($product_subtitle); ?></p>
					<?php endif; ?>

					<?php if ( $product_code ) : ?>
						<div class="jsci-code">Code: <?php echo esc_html($product_code); ?></div>
					<?php endif; ?>

					<?php if ( $short_description ) : ?>
						<div class="jsci-short-desc"><?php echo wp_kses_post(wpautop($short_description)); ?></div>
					<?php endif; ?>

					<div class="jsci-quick-specs">
						<?php
						$quick_specs = array(
							'Fabric' => $fabric,
							'GSM' => $gsm,
							'Available Sizes' => $available_sizes,
							'Available Colors' => $available_colors,
						);

						foreach ( $quick_specs as $label => $value ) :
							if ( empty($value) ) {
								continue;
							}
							?>
							<div class="jsci-spec">
								<span class="jsci-spec-label"><?php echo esc_html($label); ?></span>
								<div class="jsci-spec-value"><?php echo esc_html($value); ?></div>
							</div>
						<?php endforeach; ?>
					</div>

					<div class="jsci-cta-row">
						<a class="jsci-btn jsci-btn-primary" href="<?php echo esc_url($contact_url); ?>">
							Send Inquiry
						</a>
						<a class="jsci-btn jsci-btn-secondary" href="<?php echo esc_url(get_post_type_archive_link('jsci-apparel')); ?>">
							View More Products
						</a>
					</div>

					<div class="jsci-note">
						Interested in similar garments? Contact JS Cotton International for bulk manufacturing discussion and export inquiries.
					</div>

				</div>
			</div>

		</div>

		<?php
	endwhile;
endif;

get_footer();

// This file is a demo excerpt. The remaining implementation is private.
