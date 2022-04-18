<?php if( !$wp_query->is_ajax ): ?>
<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" type="text/css" media="all" href="<? bloginfo( 'stylesheet_url' ); ?>" />
	
	<link rel="alternate" type="application/rss+xml" title="RSS" href="<? bloginfo( 'rdf_url' ); ?>" />
	<link rel="alternate" type="application/rss+xml" title="ATOM" href="<? bloginfo( 'atom_url' ); ?>" />
	
	<title><?php
	
	bloginfo( 'name' );
	
	wp_title( '|', true, 'left' );

	// Add the blog description for the home/front page.
	$site_description = get_bloginfo( 'description', 'display' );
	if( $site_description && ( is_home() || is_front_page()) )
		echo " | $site_description";
	?></title>
	
	<?php wp_head(); ?>
	<script type="text/javascript">
		var _gaq = _gaq || [];
		_gaq.push(['_setAccount', 'UA-1160347-3']);
		_gaq.push(['_trackPageview']);
		
		(function() {
			var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
			ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
			var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
		})();
	</script>
	
	<script src="/wp-includes/js/jquery/jquery.js"></script>
</head>

<body>
<div class="wrapper">
	<h1><a href="/"><? bloginfo( 'name' ); ?></a></h1>
	
	<ul id="mainnav">
		<?php echo main_nav(); ?>
	</ul>
<? endif; ?>
	<div id="main">
		