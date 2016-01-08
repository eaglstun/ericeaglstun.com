<? get_header(); ?>
	<? while( have_posts() ): ?>
		<? the_post(); ?>
		<div id="content">
			<h2><? the_title(); edit_post_link( 'edit', ' ' ); ?></h2>
			
			<p><?= $post->post_content; ?></p>
			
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
	 		<? comments_template(); ?>
			<div id="prev_next">
				<? 
					next_post_link( '<div class="next">%link</div>', '&laquo; %title', TRUE ); 
					previous_post_link( '<div class="prev">%link</div>', '%title &raquo;', TRUE ); 	 
				?>
				<br style="clear:both"/>
			</div>
		</div>
	<? endwhile;
get_footer();

?>