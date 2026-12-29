<?php
/**
 * Fallback template (blog, archives, search outside the shop).
 *
 * @package sharea-store
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( is_singular() ) {
	while ( have_posts() ) {
		the_post();
		sharea_page_head( (string) get_the_title() );
		echo '<article class="wrap narrow prose legal sharea-editor" style="padding-bottom:48px">';
		if ( has_post_thumbnail() ) {
			echo '<div class="sharea-thumb">';
			the_post_thumbnail( 'large' );
			echo '</div>';
		}
		the_content();
		wp_link_pages();
		echo '</article>';
		if ( comments_open() || get_comments_number() ) {
			echo '<div class="wrap narrow sharea-comments">';
			comments_template();
			echo '</div>';
		}
	}
} else {
	if ( is_search() ) {
		/* translators: %s: search query. */
		$sharea_title = sprintf( __( 'نتائج البحث عن: %s', 'sharea-store' ), get_search_query() );
	} elseif ( is_archive() ) {
		$sharea_title = wp_strip_all_tags( (string) get_the_archive_title() );
	} else {
		$sharea_title = __( 'المقالات', 'sharea-store' );
	}
	sharea_page_head( $sharea_title );
	echo '<section class="wrap narrow sharea-posts" style="padding-bottom:48px">';
	if ( have_posts() ) {
		while ( have_posts() ) {
			the_post();
			echo '<article class="sharea-post-item"><h2><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h2>';
			echo '<p class="muted">' . esc_html( wp_strip_all_tags( get_the_excerpt() ) ) . '</p></article>';
		}
		the_posts_pagination(
			array(
				'prev_text' => __( 'السابق', 'sharea-store' ),
				'next_text' => __( 'التالي', 'sharea-store' ),
			)
		);
	} else {
		echo sharea_empty_state( __( 'لا توجد نتائج', 'sharea-store' ), __( 'جرّب كلمة أخرى أو تصفّح المتجر.', 'sharea-store' ), 'search_off', '<a class="btn btn-gold" href="' . esc_url( sharea_shop_url() ) . '">' . sharea_ms( 'storefront' ) . esc_html__( 'المتجر', 'sharea-store' ) . '</a>' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</section>';
}

get_footer();
