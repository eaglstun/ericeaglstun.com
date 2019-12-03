<?php
/*
Plugin Name: mu loader
Plugin URI:
Description: 
Version: 1.0
Author: Eric Eaglstun
Author URI: http://ericeaglstun.com
*/

/*
*	@TODO figure out how to allow symlinking plugins
*/ 

return;

add_filter( 'plugins_url', function($url, $path, $plugin){
	//dbug( func_get_args() );
	
	return $url;
}, 10, 3 );

foreach( array('custom_prev_next/custom_prev_next.php', 
			   'importer/importer.php',
			   'dbug/dbug.php',
			   'aitch-ref/aitch-ref.php') as $plugin )
	require $plugin;
	
unset( $plugin );