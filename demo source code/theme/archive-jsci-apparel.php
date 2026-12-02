<?php
/**
 * Archive template for JSCI Apparel
 * File: archive-jsci-apparel.php
 */

get_header();

$current_term = get_queried_object();
$is_tax_page  = is_tax('jsci-apparel-category');

$page_title   = post_type_archive_title('', false);
$page_desc    = 'Explore our apparel manufacturing portfolio showcasing export-quality garments, production capability, and shipment records for international buyers.';

if ( $is_tax_page && $current_term && ! empty($current_term->name) ) {
	$page_title = $current_term->name;
	if ( ! empty($current_term->description) ) {
		$page_desc = $current_term->description;
	} else {
		$page_desc = 'Browse our ' . $current_term->name . ' production showcase, including garment details, technical specifications, and export-ready manufacturing capability.';
	}
}

$parent_filter_terms = get_terms(array(
	'taxonomy'   => 'jsci-apparel-category',
	'parent'     => 0,
	'hide_empty' => false,
));

$category_filter_groups = array();
$filter_text_parts      = array();

if ( ! empty($parent_filter_terms) && ! is_wp_error($parent_filter_terms) ) {
	foreach ( $parent_filter_terms as $parent_term ) {
		$child_terms = get_terms(array(
			'taxonomy'   => 'jsci-apparel-category',
			'parent'     => $parent_term->term_id,
			'hide_empty' => false,
			'orderby'    => 'name',
			'order'      => 'ASC',
		));

		if ( empty($child_terms) || is_wp_error($child_terms) ) {
			continue;
		}

		$query_key     = function_exists('jsci_apparel_filter_query_key') ? jsci_apparel_filter_query_key($parent_term) : 'filter_' . sanitize_key($parent_term->slug);
		$selected_slug = isset($_GET[$query_key]) ? sanitize_title(wp_unslash($_GET[$query_key])) : '';

		$category_filter_groups[] = array(
			'parent'   => $parent_term,
			'children' => $child_terms,
			'key'      => $query_key,
			'selected' => $selected_slug,
		);

		if ( $selected_slug ) {
			foreach ( $child_terms as $child_term ) {
				if ( $selected_slug === $child_term->slug ) {
					$filter_text_parts[] = '<strong>' . esc_html($parent_term->name) . ':</strong> ' . esc_html($child_term->name);
					break;
				}
			}
		}
	}
}

$filter_text = ! empty($filter_text_parts)
	? 'Showing products for ' . implode(' <span class="jsci-separator">|</span> ', $filter_text_parts)
	: 'Showing all products';
// Inline styles and the unused archive heading are omitted from this excerpt.
?>

<div class="jsci-archive-wrap">

	<?php if ( ! empty($category_filter_groups) ) : ?>
		<form class="jsci-advanced-filter" method="get">
			<?php foreach ( $category_filter_groups as $filter_group ) : ?>
				<select name="<?php echo esc_attr($filter_group['key']); ?>">
					<option value=""><?php echo esc_html('All ' . $filter_group['parent']->name); ?></option>
					<?php foreach ( $filter_group['children'] as $child_term ) : ?>
						<option value="<?php echo esc_attr($child_term->slug); ?>" <?php selected($filter_group['selected'], $child_term->slug); ?>>
							<?php echo esc_html($child_term->name); ?>
						</option>
					<?php endforeach; ?>
				</select>
			<?php endforeach; ?>

			<button type="submit">Filter</button>

			<a class="jsci-reset-filter" href="<?php echo esc_url(get_post_type_archive_link('jsci-apparel')); ?>">Reset</a>
		</form>
	<?php endif; ?>

	<div class="jsci-result-text">
		<?php echo wp_kses_post($filter_text); ?>
	</div>

	<?php if ( have_posts() ) : ?>
		<div class="jsci-archive-grid">
			<?php
			while ( have_posts() ) :
				the_post();

				$post_id = get_the_ID();

				$product_subtitle   = get_field('product_subtitle', $post_id);
				$product_code       = get_field('product_code', $post_id);
				$short_description  = get_field('short_description', $post_id);
				$main_product_image = get_field('main_product_image', $post_id);

				$fabric             = get_field('fabric', $post_id);
				$gsm                = get_field('gsm', $post_id);
				$available_sizes    = get_field('available_sizes', $post_id);

				$item_terms = get_the_terms($post_id, 'jsci-apparel-category');

				$term_names = array();

				if ( $item_terms && ! is_wp_error($item_terms) ) {
					foreach ( $item_terms as $term ) {
						if ( 0 !== (int) $term->parent ) {
							$term_names[] = $term->name;
						}
					}
				}

				$term_name = implode(' / ', array_slice(array_unique($term_names), 0, 2));

				$image_url = '';
				$image_alt = get_the_title();

				if ( ! empty($main_product_image['sizes']['medium_large']) ) {
					$image_url = $main_product_image['sizes']['medium_large'];
					$image_alt = ! empty($main_product_image['alt']) ? $main_product_image['alt'] : get_the_title();
				} elseif ( ! empty($main_product_image['url']) ) {
					$image_url = $main_product_image['url'];
					$image_alt = ! empty($main_product_image['alt']) ? $main_product_image['alt'] : get_the_title();
				} elseif ( has_post_thumbnail() ) {
					$image_url = get_the_post_thumbnail_url($post_id, 'medium_large');
				}

				$card_excerpt = '';
				if ( ! empty($short_description) ) {
					$card_excerpt = wp_strip_all_tags($short_description);
				} else {
					$card_excerpt = wp_trim_words(get_the_excerpt(), 18, '...');
				}
				?>
				<a class="jsci-card" href="<?php the_permalink(); ?>">
					<div class="jsci-card-media">
						<?php if ( $image_url ) : ?>
							<img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($image_alt); ?>">
						<?php endif; ?>

						<?php if ( $term_name ) : ?>
							<span class="jsci-card-term"><?php echo esc_html($term_name); ?></span>
						<?php endif; ?>
					</div>

					<div class="jsci-card-body">
						<h2 class="jsci-card-title"><?php the_title(); ?></h2>

						<!-- <?php if ( $product_subtitle ) : ?>
							<p class="jsci-card-subtitle"><?php echo esc_html($product_subtitle); ?></p>
						<?php endif; ?>

						<?php if ( $card_excerpt ) : ?>
							<p class="jsci-card-excerpt"><?php echo esc_html(wp_trim_words($card_excerpt, 20, '...')); ?></p>
						<?php endif; ?> -->

						<div class="jsci-card-specs">
							<?php if ( $fabric ) : ?>
								<div class="jsci-card-spec">
									<span class="jsci-card-spec-label">Fabric</span>
									<span class="jsci-card-spec-value"><?php echo esc_html($fabric); ?></span>
								</div>
							<?php endif; ?>

							<?php if ( $gsm ) : ?>
								<div class="jsci-card-spec">
									<span class="jsci-card-spec-label">GSM</span>
									<span class="jsci-card-spec-value"><?php echo esc_html($gsm); ?></span>
								</div>
							<?php endif; ?>

							<?php if ( $available_sizes ) : ?>
								<div class="jsci-card-spec">
									<span class="jsci-card-spec-label">Sizes</span>
									<span class="jsci-card-spec-value"><?php echo esc_html($available_sizes); ?></span>
								</div>
							<?php endif; ?>

						</div>

						<div class="jsci-card-footer">
							<span class="jsci-card-link">View Details →</span>

							<?php if ( $product_code ) : ?>
								<span class="jsci-card-code"><?php echo esc_html($product_code); ?></span>
							<?php endif; ?>
						</div>
					</div>
				</a>
			<?php endwhile; ?>
		</div>

		<div class="jsci-pagination">
			<?php
			echo paginate_links(array(
				'prev_text' => '←',
				'next_text' => '→',
				'type'      => 'plain',
			));
			?>
		</div>

	<?php else : ?>
		<div class="jsci-empty">
			<h2>No Products Found</h2>
			<p>We are updating this section with more apparel manufacturing showcases. Please check back soon.</p>
		</div>
	<?php endif; ?>

</div>

<?php
get_footer();

// This file is a demo excerpt. The remaining implementation is private.
