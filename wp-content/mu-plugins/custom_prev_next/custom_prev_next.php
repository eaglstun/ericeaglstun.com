<?php
/*
Plugin Name: Custom Prev Next
Plugin URI:
Description: Allows next_post_link() and previous_post_link() to use the custom taxonomy of the post
Version: .9
Author: Eric Eaglstun
Author URI: https://ericeaglstun.com
*/

class CustomPrevNext{
	public static function setup(){
		// custom taxonomies on next / prev post links
		add_filter( 'get_previous_post_join', 'CustomPrevNext::get_post_join', 10, 3 );
		add_filter( 'get_next_post_join', 'CustomPrevNext::get_post_join', 10, 3 );
		add_filter( 'get_previous_post_where', 'CustomPrevNext::get_post_where', 10, 3 );
		add_filter( 'get_next_post_where', 'CustomPrevNext::get_post_where', 10, 3 );
		add_filter( 'get_previous_post_sort', 'CustomPrevNext::get_post_sort' ); 
		add_filter( 'get_next_post_sort', 'CustomPrevNext::get_post_sort' ); 
	}
	
	/*
	*	custom taxonomies on next / prev post links
	*	attached to `get_previous_post_join` and `get_next_post_join` filters
	*	@param string
	*	@param bool
	*	@param string
	*	@return string
	*/
	public static function get_post_join( $sql, $in_same_cat, $excluded_categories ){
		$sql = str_replace( 'AND tt.taxonomy = \'category\'', '', $sql );
		
		// @TODO dont use global and dont make this query for both links
		// also, it would be nice, if it iterates through wp_get_object_terms()
		// results if a next or prev post is not found
		global $post, $wp_query;

		// @TODO make 'portfolio_category' dynamic
		$cats = wp_get_object_terms( $post->ID, 'portfolio_category', array('fields' => 'ids') );
		
		if( $cats ){
			$wp_query->set( 'preferred_cat', $cats );
			$cats = implode( ',' , $cats );
			
			$sql = preg_replace( '/AND tt.term_id IN(.*)\)/', "", $sql );
			$sql .= " AND tt.term_id IN( $cats ) /* cb */ ";
		}
		
		return $sql;
	}
	
	/*
	*
	*	@param string
	*	@return string
	*/
	public static function get_post_sort( $sql ){
		global $wp_query,$wpdb;
		
		$cats = $wp_query->get( 'preferred_cat' );
		//$in_cat = $wp_query->get( '_in_same_cat' );
		
		if( !$cats ) /* || !$in_cat */
			return $sql;
		
		$order = array();
		foreach( $cats as $cat ){
			$order[] = $wpdb->prepare( "tt.term_id = %d DESC", $cat );
		}
		
		$order = implode( ', ', $order );
		$sql = str_replace( 'ORDER BY ', 'ORDER BY '.$order.', ', $sql );
		
		return $sql;
	}
	
	/*
	*	custom taxonomies on next / prev post links
	*	attached to `get_previous_post_where` and `get_next_post_where` filters
	*	@param string
	*	@param bool
	*	@param string
	*	@return string
	*/
	public static function get_post_where( $sql, $in_same_cat, $excluded_categories ){
		//global $wp_query;
		//$wp_query->set( '_in_same_cat', $in_same_cat );
		
		$sql = str_replace( 'AND tt.taxonomy = \'category\'', '', $sql );
		
		return $sql;
	}
}

//CustomPrevNext::setup();