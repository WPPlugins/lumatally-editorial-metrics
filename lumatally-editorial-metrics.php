<?php
/**
 * Plugin Name: LumaTally Editorial Metrics
 * Description: Track article word counts and show estimated reading times in WordPress, with a simple shortcode for readers.
 * Version: 1.0.2
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: leonblake786
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: lumatally-editorial-metrics
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class LumaTally_Editorial_Metrics {
	const WORDS_PER_MINUTE = 200;

	public function __construct() {
		add_shortcode( 'lumatally_reading_time', array( $this, 'render_reading_time_shortcode' ) );

		add_filter( 'manage_posts_columns', array( $this, 'add_editorial_columns' ) );
		add_action( 'manage_posts_custom_column', array( $this, 'render_editorial_columns' ), 10, 2 );

		add_filter( 'manage_pages_columns', array( $this, 'add_editorial_columns' ) );
		add_action( 'manage_pages_custom_column', array( $this, 'render_editorial_columns' ), 10, 2 );
	}

	/**
	 * Count the words in a post's saved content.
	 *
	 * @param int $post_id Post ID.
	 * @return int
	 */
	private function get_word_count( $post_id ) {
		$content = get_post_field( 'post_content', $post_id );

		if ( ! is_string( $content ) || '' === $content ) {
			return 0;
		}

		$content = strip_shortcodes( $content );
		$content = wp_strip_all_tags( $content, true );
		$content = html_entity_decode( $content, ENT_QUOTES, get_bloginfo( 'charset' ) );

		$words = preg_split( '/\s+/u', trim( $content ), -1, PREG_SPLIT_NO_EMPTY );

		return is_array( $words ) ? count( $words ) : 0;
	}

	/**
	 * Estimate reading time, rounded up to a minimum of one minute.
	 *
	 * @param int $post_id Post ID.
	 * @return int
	 */
	private function get_reading_minutes( $post_id ) {
		return max( 1, (int) ceil( $this->get_word_count( $post_id ) / self::WORDS_PER_MINUTE ) );
	}

	/**
	 * Render [lumatally_reading_time] for the current post or page.
	 *
	 * @return string
	 */
	public function render_reading_time_shortcode() {
		$post_id = get_the_ID();

		if ( ! $post_id ) {
			return '';
		}

		$minutes = $this->get_reading_minutes( $post_id );
		$label   = sprintf(
			/* translators: %s: estimated reading time in minutes */
			_n( '%s min read', '%s mins read', $minutes, 'lumatally-editorial-metrics' ),
			number_format_i18n( $minutes )
		);

		return '<span class="lumatally-reading-time">' . esc_html( $label ) . '</span>';
	}

	/**
	 * Add word-count and reading-time columns to post and page lists.
	 *
	 * @param array $columns Existing columns.
	 * @return array
	 */
	public function add_editorial_columns( $columns ) {
		$columns['lumatally_word_count']   = __( 'Word Count', 'lumatally-editorial-metrics' );
		$columns['lumatally_reading_time'] = __( 'Reading Time', 'lumatally-editorial-metrics' );

		return $columns;
	}

	/**
	 * Display values for the custom editorial columns.
	 *
	 * @param string $column  Column name.
	 * @param int    $post_id Post ID.
	 * @return void
	 */
	public function render_editorial_columns( $column, $post_id ) {
		if ( 'lumatally_word_count' === $column ) {
			echo esc_html( number_format_i18n( $this->get_word_count( $post_id ) ) );
		}

		if ( 'lumatally_reading_time' === $column ) {
			$minutes = $this->get_reading_minutes( $post_id );
			$label   = sprintf(
				/* translators: %s: estimated reading time in minutes */
				_n( '%s min', '%s mins', $minutes, 'lumatally-editorial-metrics' ),
				number_format_i18n( $minutes )
			);

			echo esc_html( $label );
		}
	}
}

new LumaTally_Editorial_Metrics();
