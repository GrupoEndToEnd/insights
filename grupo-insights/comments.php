<?php
/**
 * Área de comentários.
 *
 * @package Grupo_Insights
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="comments-area">

	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			$comments_number = get_comments_number();
			printf(
				esc_html( _n( '%s comentário', '%s comentários', $comments_number, 'grupo-insights' ) ),
				esc_html( number_format_i18n( $comments_number ) )
			);
			?>
		</h2>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'      => 'ol',
					'short_ping' => true,
					'callback'   => 'grupo_insights_comment',
				)
			);
			?>
		</ol>

		<?php the_comments_pagination(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p class="no-comments"><?php esc_html_e( 'Os comentários estão fechados para este post.', 'grupo-insights' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'title_reply'        => __( 'Deixe seu comentário', 'grupo-insights' ),
			'class_submit'       => 'btn btn--primary',
			'comment_field'      => '<p class="comment-form-comment"><label for="comment">' . esc_html__( 'Comentário', 'grupo-insights' ) . '</label><textarea id="comment" name="comment" rows="6" required></textarea></p>',
		)
	);
	?>
</div>
