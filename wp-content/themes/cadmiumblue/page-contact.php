<?php

if (isset($_POST['contact_message']))
	contact_form(stripslashes_deep($_POST));

get_header(); ?>

<div id="contact-content">
	<?php while (have_posts()) : ?>
		<?php the_post(); ?>
		<?php the_content(); ?>
		<?php edit_post_link('edit', ' '); ?>
	<?php endwhile; ?>
</div>

<form id="contact" action="<?php echo secure_permalink(); ?>#form-message" method="post">
	<img class="size-medium wp-image-27" title="" src="/wp-content/uploads/2011/08/278690_10150236762477636_509782635_7585978_1893854_o-300x200.jpg" alt="" width="300" height="200" />

	<p>contact</p>
	<?php echo flash('post_message'); ?>

	<label>your name:</label><input type="text" name="contact_name" value="<?php echo flash('contact_name'); ?>" /><br />
	<label>email or phone:</label><input type="text" name="contact_contact" value="<?php echo flash('contact_contact'); ?>" /><br />
	<input type="hidden" name="contact_test" value="<?php echo flash('contact_test'); ?>" />

	<label>message</label><textarea name="contact_message"><?php echo flash('contact_message'); ?></textarea><br />

	<input type="submit" name="" value="Send" />
</form>
<?php

get_footer();
