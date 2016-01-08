<? get_header(); ?>
	<? while( have_posts() ): ?>
		<? the_post(); $main_post = $post; ?>
			<? $images = post_images( $post->ID, 1 ); $image = ''; $image_id = ''; ?>
			<? while( $images->have_posts() ): ?>
				<? $images->the_post(); $image_id = $post->ID; ?>
				<? $image =  wp_get_attachment_image( $image_id, 'thumbnail' ).'<br/>'; ?>
			<? endwhile; ?>
			<? $post = $main_post; ?>
			<a class="thumb" href="<? the_permalink(); ?>"><?= $image; ?>
			<span><? the_title(); ?><!-- <?= $image_id; ?> --></span></a>
	<? endwhile; ?>
	<br style="clear:both;"/>
<? get_footer(); ?>