<?php get_header(); ?>
<?php while (have_posts()) : ?>
	<?php the_post();
	$main_post = $post; ?>
	<?php $images = post_images($post->ID, 1);
	$image = '';
	$image_id = ''; ?>
	<?php while ($images->have_posts()) : ?>
		<?php $images->the_post();
		$image_id = $post->ID; ?>
		<?php $image =  wp_get_attachment_image($image_id, 'thumbnail') . '<br/>'; ?>
	<?php endwhile; ?>
	<?php $post = $main_post; ?>
	<a class="thumb" href="<?php the_permalink(); ?>"><?php echo $image; ?>
		<span><?php the_title(); ?>
			<!-- <?php echo $image_id; ?> -->
		</span></a>
<?php endwhile; ?>
<br style="clear:both;" />
<?php get_footer(); ?>