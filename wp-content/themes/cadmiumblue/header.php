<? if( !$wp_query->is_ajax ): ?>
<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" type="text/css" media="all" href="<? bloginfo( 'stylesheet_url' ); ?>?<?= constant('VERSION'); ?>" />
	
	<link rel="alternate" type="application/rss+xml" title="RSS" href="<? bloginfo( 'rdf_url' ); ?>" />
	<link rel="alternate" type="application/rss+xml" title="ATOM" href="<? bloginfo( 'atom_url' ); ?>" />
	
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
	
	<title><?= cad_title(); ?></title>
	
	<? wp_head(); ?>
	<script type="text/javascript">
		var _gaq = _gaq || [];
		_gaq.push(['_setAccount', 'UA-1160347-3']);
		_gaq.push(['_trackPageview']);
		
		(function(){
			var ga = document.createElement('script' ); ga.type = 'text/javascript'; ga.async = true;
			ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
			var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
		})();
	</script>
	
</head>

<body <? body_class(); ?>>
<div class="wrapper">
	
	<ul id="mainnav">
		<h1><a href="/"><? bloginfo( 'name' ); ?></a></h1>
		<?= $main_nav; ?>
	</ul>
<? endif; ?>
	
	<div id="main">
		