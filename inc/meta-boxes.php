<?php
/**
 * Admin meta box for film post fields.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'add_meta_boxes', function () {
	add_meta_box(
		'sf_film_details',
		__( 'Film Details', 'standalone-films' ),
		'sf_film_details_meta_box',
		'film',
		'normal',
		'high'
	);
} );

function sf_film_details_meta_box( $post ) {
	wp_nonce_field( 'sf_film_details_save', 'sf_film_details_nonce' );
	$video    = get_post_meta( $post->ID, '_sf_video_url',  true );
	$poster   = get_post_meta( $post->ID, '_sf_poster_url', true );
	$year     = get_post_meta( $post->ID, '_sf_year',       true );
	$runtime  = get_post_meta( $post->ID, '_sf_runtime',    true );
	$director = get_post_meta( $post->ID, '_sf_director',   true );
	?>
	<table class="form-table" role="presentation">
		<tr>
			<th><label for="sf_video_url"><?php esc_html_e( 'Video URL (.mp4)', 'standalone-films' ); ?></label></th>
			<td>
				<input type="url" id="sf_video_url" name="sf_video_url"
					value="<?php echo esc_url( $video ); ?>"
					class="large-text" placeholder="https://…">
				<p class="description"><?php esc_html_e( 'Direct .mp4 link — used as hover preview on film cards and as the hero video on the single-film page.', 'standalone-films' ); ?></p>
			</td>
		</tr>
		<tr>
			<th><label for="sf_poster_url"><?php esc_html_e( 'Poster / Still URL', 'standalone-films' ); ?></label></th>
			<td>
				<input type="url" id="sf_poster_url" name="sf_poster_url"
					value="<?php echo esc_url( $poster ); ?>"
					class="large-text" placeholder="https://…">
				<p class="description"><?php esc_html_e( 'Used when no featured image is set. Falls back to the featured image if left blank.', 'standalone-films' ); ?></p>
			</td>
		</tr>
		<tr>
			<th><label for="sf_year"><?php esc_html_e( 'Year', 'standalone-films' ); ?></label></th>
			<td><input type="text" id="sf_year" name="sf_year" value="<?php echo esc_attr( $year ); ?>" class="regular-text" placeholder="2025 or IN DEV"></td>
		</tr>
		<tr>
			<th><label for="sf_runtime"><?php esc_html_e( 'Runtime', 'standalone-films' ); ?></label></th>
			<td><input type="text" id="sf_runtime" name="sf_runtime" value="<?php echo esc_attr( $runtime ); ?>" class="regular-text" placeholder="14 MIN"></td>
		</tr>
		<tr>
			<th><label for="sf_director"><?php esc_html_e( 'Studio / Director', 'standalone-films' ); ?></label></th>
			<td><input type="text" id="sf_director" name="sf_director" value="<?php echo esc_attr( $director ); ?>" class="regular-text" placeholder="Standalone Films"></td>
		</tr>
	</table>
	<?php
}

add_action( 'save_post_film', function ( $post_id ) {
	if ( ! isset( $_POST['sf_film_details_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sf_film_details_nonce'] ) ), 'sf_film_details_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$url_fields  = [ 'sf_video_url' => '_sf_video_url', 'sf_poster_url' => '_sf_poster_url' ];
	$text_fields = [ 'sf_year' => '_sf_year', 'sf_runtime' => '_sf_runtime', 'sf_director' => '_sf_director' ];

	foreach ( $url_fields as $input => $meta_key ) {
		if ( isset( $_POST[ $input ] ) ) {
			update_post_meta( $post_id, $meta_key, esc_url_raw( wp_unslash( $_POST[ $input ] ) ) );
		}
	}
	foreach ( $text_fields as $input => $meta_key ) {
		if ( isset( $_POST[ $input ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $input ] ) ) );
		}
	}
} );
