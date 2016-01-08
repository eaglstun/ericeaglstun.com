<div id="comments">
	<? if( post_password_required() ): ?>
		<p class="nopassword"><? _e( 'This post is password protected. Enter the password to view any comments.', 'twentyeleven' ); ?></p>
	</div><!-- #comments -->
		<?	return; ?>
	<? endif; ?>
	
	<? if( have_comments() ): ?>
		<h2 id="comments-title">
			<?
				printf( _n( 'One thought on &ldquo;%2$s&rdquo;', '%1$s thoughts on &ldquo;%2$s&rdquo;', get_comments_number() ),
					number_format_i18n( get_comments_number() ), '<span>' . get_the_title() . '</span>' );
			?>
		</h2>

		<? if( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ): ?>
		<nav id="comment-nav-above">
			<div class="nav-previous"><? previous_comments_link( __( '&larr; Older Comments', 'twentyeleven' ) ); ?></div>
			<div class="nav-next"><? next_comments_link( __( 'Newer Comments &rarr;', 'twentyeleven' ) ); ?></div>
		</nav>
		<? endif; // check for comment navigation ?>

		<ol class="commentlist">
			<? wp_list_comments(); ?>
		</ol>

		<? if( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ): // are there comments to navigate through ?>
		<nav id="comment-nav-below">
			<h1 class="assistive-text"><? _e( 'Comment navigation', 'twentyeleven' ); ?></h1>
			<div class="nav-previous"><? previous_comments_link( __( '&larr; Older Comments', 'twentyeleven' ) ); ?></div>
			<div class="nav-next"><? next_comments_link( __( 'Newer Comments &rarr;', 'twentyeleven' ) ); ?></div>
		</nav>
		<? endif; // check for comment navigation ?>

	<?
		/* If there are no comments and comments are closed, let's leave a little note, shall we?
		 * But we don't want the note on pages or post types that do not support comments.
		 */
		elseif( !comments_open() && ! is_page() && post_type_supports( get_post_type(), 'comments' ) ):
	?>
		<p class="nocomments"><? _e( 'Comments are closed.' ); ?></p>
	<? endif; ?>

	<? comment_form( array('comment_notes_after' => '') ); ?>

</div>
