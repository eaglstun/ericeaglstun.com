<?php

if( !defined('VERSION') )
	define( 'VERSION', '1483591332' );

/**
*
*/
function cad_title(){
	$title = get_bloginfo( 'name', 'display' );
	$title .= wp_title( '|', false, 'left' );

	// Add the blog description for the home/front page.
	$site_description = get_bloginfo( 'description', 'display' );
	if( $site_description && ( is_home() || is_front_page()) )
		$title .= " | $site_description";
	
	return $title;
}

/**
*	@param array
*/
function contact_form( $data ){
	foreach( $data as $k=>$v){
		flash( $k, $v );
	}
	
	// TODO implement hidden `contact_test` field for robots
	if( trim($data['contact_name']) && trim($data['contact_contact']) && trim($data['contact_message']) ){
		$message = "From: {$data['contact_name']}";
		$message .= "\n\nContact: {$data['contact_contact']}";
		$message .= "\n\nh: ".$data['contact_test'];
		$message .= "\n\n\n\n{$data['contact_message']}";
		
		wp_mail( 'postpostmodern@gmail.com', 'Contact Request', $message );
		
		$_SESSION['flash'] = array();
		
		flash( 'post_message', '<p class="error" id="form-message">Thank you! Your message was sent.</p>' );
	} else {
		flash( 'post_message', '<p class="error" id="form-message">Please fill out all the fields.</p>' );
	}
}

/**
*	set a flash message if $message is set
*	get and erase a flash message if only $key is set
*	@param string $key
*	@param mixed $message
*	@return mixed
*	@version 1.0
*/
function flash( $key, $message = null ){
	if( !isset($_SESSION['flash']) || !is_array($_SESSION['flash']) ){
		$_SESSION['flash'] = array();
	}
	
	if( is_null($message) ){
		// getting the messsage
		if( isset($_SESSION['flash'][$key]) ){
			$message = $_SESSION['flash'][$key];
			unset($_SESSION['flash'][$key] );
			return $message;
		} else {
			return FALSE;
		}
	} else {
		// setting the message
		$_SESSION['flash'][$key] = $message;
	}
}

/**
*
*/
function post_images( $post_id, $per_page = -1 ){
	$args = array(
		'order' => 'ASC',
		'orderby' => 'menu_order',
		'post_parent' => $post_id,
		'posts_per_page' => $per_page,
		'post_status' => 'inherit',
		'post_type' => 'attachment'
	);
	
	$images = new WP_Query( $args );
	return $images;
}

/**
*
*/
function secure_permalink( $post_id = NULL ){
	$url = get_permalink( $post_id );
	
	if( FORCE_SSL_ADMIN )
		$url = str_replace( 'http://', 'https://', $url );
	
	return $url;
}

/**
*
*/
function term_ids( $r ){
	return (int) $r->term_id;
}

/**
*
*/
function the_dimensions(){
	global $post;
	echo cadmiumblue::post_meta( $post->ID, 'Dimensions' );
}

/**
*
*/
function the_medium(){
	global $post;
	echo cadmiumblue::post_meta( $post->ID, 'Medium' );
}

/**
*
*	@param string
*	@return
*/
function the_repos( $tag = 'h3' ){
	global $post;
	$repos = get_post_meta( $post->ID, 'Repo' );

	foreach( $repos as $repo ){
		echo sprintf( '<%s><a href="%s">%s</a></%s>', $tag, esc_attr($repo), esc_html($repo), $tag );
	}
}

/**
*
*/
function the_url(){
	global $post;
	$url = cadmiumblue::post_meta( $post->ID, 'URL' );
	
	if( $url )
		echo '<a href="'.$url.'">'.$url.'</a>';
}

/**
*	filter for `wp_get_object_terms`
*	prevents `Uncategorized` ( term id 1 ) from showing
*	@param array of term objects
*	@param string not used
*	@param string not used
*	@param array not used
*	@return array
*/
function wp_get_object_terms_no_uncategorized( $terms, $object_ids, $taxonomies, $args ){
	foreach( $terms as $k => $term ){
		if( $term ){
			// dbug( $term ); sometimes its an integer???
			if( isset($term->term_id) && $term->term_id == 1 )
				unset( $terms[$k] );
		}
	}
	return $terms;
}
add_filter( 'wp_get_object_terms', 'wp_get_object_terms_no_uncategorized', 10, 4 );