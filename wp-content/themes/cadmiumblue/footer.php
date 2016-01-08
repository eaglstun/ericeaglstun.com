		</div>
<? if( !$wp_query->is_ajax ): ?>	
	
	<div class="push"></div>
</div>
	
<div id="footer">content &copy; 2003 - <?= date( 'Y' ); ?></div>

<? endif; ?>
<? wp_footer(); ?>
</body>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.8.1/jquery.min.js"></script>
<script src="/wp-content/themes/cadmiumblue/js.js?v=<?= VERSION; ?>"></script>
<?
if( method_exists($wpdb, 'stats') ) echo $wpdb->stats(); 
?>
</html>