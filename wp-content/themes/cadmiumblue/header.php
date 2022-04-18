<?php if (!$wp_query->is_ajax) : ?>
	<!DOCTYPE html>
	<html>

	<head>
		<link rel="stylesheet" type="text/css" media="all" href="<?php bloginfo('stylesheet_url'); ?>?<?php echo constant('VERSION'); ?>" />

		<link rel="alternate" type="application/rss+xml" title="RSS" href="<?php bloginfo('rdf_url'); ?>" />
		<link rel="alternate" type="application/rss+xml" title="ATOM" href="<?php bloginfo('atom_url'); ?>" />

		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />

		<title><?php echo cad_title(); ?></title>

		<?php wp_head(); ?>
	</head>

	<body <?php body_class(); ?>>
		<div class="wrapper">

			<ul id="mainnav">
				<h1><a href="/"><?php bloginfo('name'); ?></a></h1>
				<?php echo $main_nav; ?>
			</ul>
		<?php endif; ?>

		<div id="main">