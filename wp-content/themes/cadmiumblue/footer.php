		</div>
	<?php if (!$wp_query->is_ajax) : ?>

		<div class="push"></div>
		</div>

		<div id="footer">content &copy; 2003 - <?php echo date('Y'); ?></div>

	<?php endif; ?>
	<?php wp_footer(); ?>
</body>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
<script src="/wp-content/themes/cadmiumblue/js.js?v=<?php echo VERSION; ?>"></script>
<?php
if (method_exists($wpdb, 'stats')) echo $wpdb->stats();
?>
</html>