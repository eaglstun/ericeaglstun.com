<?php get_header(); ?>
	<?php while( have_posts() ): ?>
		<?php the_post(); ?>
		
		<?php $images = post_images( $post->ID ); ?>
		
		<div id="images">
		<?php while( $images->have_posts() ): ?>
			<?php $images->the_post(); ?>
			<?php $image = wp_get_attachment_image_src( $post->ID, 'large' ); ?>
			<img class="art" src="<?= $image[0]; ?>"/>
		<?php endwhile; ?>
		</div>
		
		<?php wp_reset_query(); ?>
		
		<div id="content">
			
			<h2><?php the_title(); edit_post_link( 'edit', ' ' ); ?></h2>
			<h3><?php the_date( 'Y' ); ?></h3>
			<h3><?php the_medium(); ?></h3>
			<h3><?php the_dimensions(); ?></h3>
			<h3><?php the_url(); ?></h3>
			<h3><?php the_repos(); ?></h3>
			
			<?php the_content(); ?>
			
			<?php 
			$terms = wp_get_object_terms( $post->ID, 
										  array('post_tag', 'category', 'portfolio_category'), 
										  array('orderby' => 'parent', 'order' => 'asc') );
			//dbug($terms);
			if( count($terms) ): ?>
			<p id="terms">Posted in: 
			<?php
	 		foreach( $terms as $term ){
	 			echo '<a href="'.get_term_link($term, $term->taxonomy).'">'.$term->name.'</a> ';
	 		} 
	 		?>
	 		</p>
	 		<?php endif; ?>
	 		
			<div id="prev_next">
				<?php 
					next_post_link( '<div class="next">%link</div>', '&laquo; %title', TRUE, array(1), 'portfolio_category' ); 
					previous_post_link( '<div class="prev">%link</div>', '%title &raquo;', TRUE, array(1), 'portfolio_category' ); 	 
				?>
				<br style="clear:both"/>
			</div>
		</div>
	<?php endwhile;
get_footer();
