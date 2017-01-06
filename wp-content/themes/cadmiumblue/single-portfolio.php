<? get_header(); ?>
	<? while( have_posts() ): ?>
		<? the_post(); $main_post = $post; ?>
		
		<? $images = post_images( $post->ID ); ?>
		
		<div id="images">
		<? while( $images->have_posts() ): ?>
			<? $images->the_post(); ?>
			<? $image = wp_get_attachment_image_src( $post->ID, 'large' ); ?>
			<img class="art" src="<?= $image[0]; ?>"/>
		<? endwhile; ?>
		</div>
		
		<div id="content">
			<? $post = $main_post; ?>
			<h2><? the_title(); edit_post_link( 'edit', ' ' ); ?></h2>
			<h3><? the_date( 'Y' ); ?></h3>
			<h3><? the_medium(); ?></h3>
			<h3><? the_dimensions(); ?></h3>
			<h3><? the_url(); ?></h3>
			<h3><? the_repos(); ?></h3>
			
			<?php the_content(); ?>
			
			<? 
			$terms = wp_get_object_terms( $post->ID, 
										  array('post_tag', 'category', 'portfolio_category'), 
										  array('orderby' => 'parent', 'order' => 'asc') );
			//dbug($terms);
			if( count($terms) ): ?>
			<p id="terms">Posted in: 
			<?
	 		foreach( $terms as $term ){
	 			echo '<a href="'.get_term_link($term, $term->taxonomy).'">'.$term->name.'</a> ';
	 		} 
	 		?>
	 		</p>
	 		<? endif; ?>
	 		
			<div id="prev_next">
				<? 
					next_post_link( '<div class="next">%link</div>', '&laquo; %title', TRUE, array(1), 'portfolio_category' ); 
					previous_post_link( '<div class="prev">%link</div>', '%title &raquo;', TRUE, array(1), 'portfolio_category' ); 	 
				?>
				<br style="clear:both"/>
			</div>
		</div>
	<? endwhile;
get_footer();
