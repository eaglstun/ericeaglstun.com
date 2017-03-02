<?php
/*
Plugin Name: Cadmium Blue
Plugin URI:
Description: 
Version: 0.5
Author: Eric Eaglstun
Author URI: http://ericeaglstun.com
*/

class cadmiumblue{
	private static $wpdb;
	private static $wp_query;
	
	private static $post_meta = array();					// key = post_id val = array
	
	private static $IS_AJAX = FALSE;
	
	/**
	*
	*	@return NULL
	*	@version 1.0
	*/
	static public function setup(){
		global $wpdb, $wp_query;

		self::$wpdb = &$wpdb;
		self::$wp_query = &$wp_query;
		
		if( !session_id() )
			session_start();
			
		// register `portfolio` post type
		add_action( 'init', 'cadmiumblue::customPostTypes', 15 );
		
		// add categories to pages
		add_action( 'admin_init', 'cadmiumblue::register_taxonomy' );

		// show all posts on taxonomy pages
		add_filter( 'post_limits', 'cadmiumblue::post_limits', 10, 2 );
		
		// show portfolio in main feed
		add_filter( 'posts_where', 'cadmiumblue::posts_where', 10, 2 );
		
		// ajax EVERYTHING
		add_filter( 'template_redirect', 'cadmiumblue::template_redirect', 10000 );
		add_action( 'wp_footer', 'cadmiumblue::wp_footer', 10000 );
		
		add_action( 'the_posts', 'cadmiumblue::the_posts', 10, 2 );
		
		// debugging
		add_filter( 'template_include', 'cadmiumblue::template_include' );
		add_filter( 'posts_request', 'cadmiumblue::posts_request', 10, 2 );
		
		// only admin actions below
		if( !is_admin() )
			return;
	}
	
	/**
	*	attached to `the_posts` action
	*	sets main nav
	*	@param array of WP_Post objects
	*	@param WP_Query
	*	@return array
	*/
	static public function the_posts( array $posts, WP_Query $wp_query ){
		if( !isset($wp_query->post) && count($wp_query->posts) )
			$wp_query->post = $wp_query->posts[0];
		
		$wp_query->set( 'main_nav', main_nav($wp_query) );
		
		return $posts;
	}
	
	/**
	*	register `portfolio` post type and `portfolio_category` taxonomy
	*	@return NULL
	*/
	static public function customPostTypes(){
		$labels = array(
			'add_new' => 'Add New Portfolio Piece',
			'add_new_item' => 'Add New Portfolio Piece',
			'edit_item' => 'Edit Portfolio Piece',
			'menu_name' => 'Portfolios',
			'name' => 'Portfolios',
			'new_item' => 'New Portfolio',
			'not_found' =>  'No Portfolios found',
			'not_found_in_trash' => 'No Portfolios found in Trash', 
			'parent_item_colon' => '',
			'search_items' => 'Search Portfolios',
			'singular_name' => 'Portfolio',
			'view_item' => 'View Portfolio',
		);
		
		$args = array(
			'capability_type' => 'post',
			'has_archive' => TRUE, 
			'hierarchical' => FALSE,
			'labels' => $labels,
			'menu_position' => NULL,
			'public' => TRUE,
			'publicly_queryable' => TRUE,
			'query_var' => TRUE,
			'rewrite' => array('slug'=>'portfolio',
							   'with_front' => 0),
			'show_ui' => TRUE, 
			'show_in_menu' => TRUE,
			'supports' => array( 'title', 'editor', 'author', 
								 'thumbnail', 'excerpt', 
								 'custom-fields', 'comments', 'revisions' ),
			'taxonomies' => array( 'category', 'post_tag' )
		); 
		
		register_post_type( 'portfolio', $args );
		
		register_taxonomy( 'portfolio_category', 'portfolio', array('hierarchical' => TRUE,
																	'label' => 'Portfolio Categories',
																	'rewrite' => array('with_front' => FALSE,
																					   'hierarchical' => TRUE)) );							
		register_taxonomy( 'page_category', 'page_cat', array('hierarchical' => TRUE, 
															  'label' => 'Page Categories') );		
		
		return;
		
		// @TODO figure out why posts archive is not working :(
		global $wp_post_types;
		$wp_post_types['post']->has_archive = TRUE;
		$wp_post_types['post']->rewrite = array('slug'=>'notes' );
	}
	
	/**
	*	show all posts on taxonomy pages (no limits)
	*	@param string
	*	@param WP_Query
	*	@param string
	*/
	public static function post_limits( $sql, $wp_query ){
		if( $wp_query->is_tax || $wp_query->is_archive )
			$sql = "";
			
		return $sql;
	}
	
	/**
	*	show most post types in
	*	@param string
	*	@param WP_Query
	*	@param string
	*/
	public static function posts_where( $sql, $wp_query ){
		if( $wp_query->is_feed ){
			$sql = str_replace( "posts.post_type = 'post'", 
								"posts.post_type NOT IN( 'page', 'nav_menu_item', 'attachment' )", 
								$sql );
		}
		
		return $sql;
	}
	
	/**
	*
	*	@todo wtf is this shit
	*	@param int
	*	@param
	*	@return mixed
	*/
	public static function post_meta( $post_id, $val ){
		if( !isset(self::$post_meta[$post_id]) ){
			$sql = self::$wpdb->prepare( "SELECT meta_key, meta_value 
										  FROM ".self::$wpdb->postmeta."
										  WHERE post_id = %d", $post_id );
			self::$post_meta[$post_id] = self::$wpdb->get_results( $sql, OBJECT_K );
			//dbug( $sql );
		}
		
		if( isset(self::$post_meta[$post_id][$val]) )
			return self::$post_meta[$post_id][$val]->meta_value;
		else 
			return FALSE;
	}
	
	/**
	*
	*/
	static public function register_taxonomy(){
		register_taxonomy_for_object_type( 'page_category', 'page' );
		add_post_type_support( 'page', 'page_category' );
	}
	
	/**
	*
	*/
	public static function template_redirect(){
		global $wp_query;
		
		// this once was specific to jQuery.
		// android sets this on every request :(
		$wp_query->is_ajax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest' ;
		
		if( $wp_query->is_ajax && !isset($_POST['wp_customize']) ){
			self::$IS_AJAX = TRUE;
			ob_start();
		}
	}
	
	/**
	*	output the ajax content if this is an XMLHttpRequest
	*/
	public static function wp_footer(){
		global $wp_query;
		
		if( self::$IS_AJAX == TRUE ){
			$page = ob_get_contents();
			ob_end_clean();
			
			$page = str_replace( array("\n","\t"), '', $page );
			$page = str_replace( '  ', ' ', $page );
			
			echo json_encode( array('html' => $page,
									'title' => cad_title(),
									'menu' => $wp_query->get('main_nav')) );
			die();
		}
	}
	
	/**
	*	for debugging the current template
	*	@param string
	*	@return string
	*/
	public static function template_include( $template ){
		//echo '<!-- template: '.$template.' -->';
		//dbug($template,'',20);
		return $template;
	}
	
	/**
	*	for debugging the main request query
	*	@param string
	*	@return string
	*/
	public static function posts_request( $sql, $wp_query ){
		//dbug( $sql, '$sql', 'post_request' );
		
		return $sql;
	}
}

/**
*
*/
function main_nav( &$wp_query ){
	global $wpdb;
	
	$o = get_queried_object();
	
	
	if( isset($o->term_id) ){
		$post_id = 0;
		$term_id_current = (int) $o->term_id;
		$tax = (string) $o->taxonomy;

		$term_ids_parents = implode( ', ', array_merge(get_ancestors($term_id_current, $tax), array($term_id_current)) );
	} elseif( isset($o->post_type) ){
		$post_id = (int) $o->ID;
		
		$sql = "SELECT P.ID, P.post_name, TX.*, T.*  FROM wp_posts P 
				LEFT JOIN wp_term_relationships TR ON P.ID = TR.object_id 
				LEFT JOIN wp_term_taxonomy TX ON TR.term_taxonomy_id = TX.term_taxonomy_id
				LEFT JOIN wp_terms T ON TX.term_id = T.term_id
				WHERE P.post_status = 'publish' AND P.ID = $post_id
				ORDER BY P.post_type ASC, P.post_name ASC, TX.taxonomy ASC, T.name ASC";
		$res = $wpdb->get_results( $sql );
		
		$term_id_current = $term_ids_parents = count( $res ) ? implode( ', ', array_map( 'term_ids', $res ) ) : 0;
		$term_tax_id = 0;
	} else {
		$post_id = 0;
		$term_id_current = 0;
		$term_ids_parents = 0;
	}
	
	

	$sql = "( SELECT T.term_id AS `id`, T.name, TX.parent, TX.taxonomy AS `type_name`, 'taxonomy' AS `type`, 
			  	IF( T.term_id IN( $term_id_current ) AND $post_id = 0, 1, '' ) AS `cur`, 
			  	TX.count AS `count`, 
			  	A.showing = 1 OR TX.parent = 0 OR TX.parent IN( $term_ids_parents ) AS `showing`,
			  	'' AS `showing_children`
			  	
			  FROM wp_terms T 
			  
			  LEFT JOIN wp_term_taxonomy TX ON T.term_id = TX.term_id 
			  LEFT JOIN (
			  		SELECT MAX(IF( TX.term_id IN( $term_id_current ), 1, '' )) AS `showing`, TX.parent
			  		FROM wp_term_taxonomy TX
			  		GROUP BY TX.parent
			  ) AS A ON TX.parent = A.parent
			  
			  WHERE T.`term_id` > 2 
			  	AND TX.taxonomy NOT IN ('page_category') 
			  	
			  ORDER BY TX.parent ASC, T.name ASC ) 
				
			UNION
				
		    ( SELECT ID AS `id`, post_title AS `name`, post_parent AS `parent`, 
		    	P.post_type AS `type_name`, 'post' AS `type`,
		    	IF( ID = $post_id, 1, '' ) AS `cur`,
		    	0 AS `count`,
		    	'showing' AS `showing`,
			  	'0' AS `showing_children`
			  	
			  FROM wp_posts P 
			  
			  LEFT JOIN wp_term_relationships TR 
			  	ON P.ID = TR.object_id 
			  LEFT JOIN wp_term_taxonomy TX 
			  	ON TR.term_taxonomy_id = TX.term_taxonomy_id
			  LEFT JOIN wp_terms T 
			  	ON TX.term_id = T.term_id 
			  
			  WHERE P.post_type = 'page' 
			  	AND P.post_status = 'publish' 
			  	AND T.slug IN ('main-menu') )
			
			ORDER BY `parent` ASC, 
				`type` != 'post' DESC, 
				`count` DESC, 
				`name` ASC";
	
	$res = $wpdb->get_results( $sql );
	//ddbug( $res, $sql );
	

	$menu = new CBNavWalker;
	$menu->db_fields = array( 'id' => 'id', 'parent' => 'parent' );
	$html = $menu->walk( $res, 0, array(0 => array()) );
	
	//ddbug( $html );

	return $html;
}

/*
*
*/
class CBNavWalker extends Walker{
	/*
	*
	*/
	function start_el( &$output, $category, $depth = 0, $args = NULL, $current_object_id = 0 ){
		if( !$category->showing )
			return;
		
		$link = $category->type == 'post' ? 
					get_permalink( $category->id ) : 
					get_term_link( (int) $category->id, $category->type_name );
		
		if( is_wp_error($link) )
			$output .= '<!-- error! -->';
		elseif( $category->cur == 1 )
			$output .= '<li><a class="current">'.$category->name.= '</a></li>';
		else
			$output .= '<li><a href="'.$link.'" class="" >'.$category->name.= '</a></li>';
			
		if( $depth == 0 || $category->cur == 1 ){
			// TODO look into <ul></ul> in markup - maybe $category->showing_children
			// for now using str_replace in end_el
			$output .= "<ul>";
		}
	}
	
	/*
	*
	*/
	function end_el( &$output, $category, $depth = 0, $args = NULL ){
		if( $depth == 0 || $category->cur == 1  )
			$output .= "</ul>";
			
		// TODO fix this for real, see start_el
		$output = str_replace( '<ul></ul>', '', $output );
	}
}

cadmiumblue::setup();