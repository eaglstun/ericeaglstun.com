<? get_header(); ?>
	<? while( have_posts() ): ?>
		<? the_post(); ?>
		<? the_content(); ?>
		<? /* the_title(); */ edit_post_link( 'edit', ' ' ); ?>
	<? endwhile; ?>
<? get_footer(); ?>