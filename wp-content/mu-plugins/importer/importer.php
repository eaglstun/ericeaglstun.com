<?php

/*
*	imports external content
*	from tubmlr, eventualy build out mturk integration
*/
class TumblrTurk{
	const TUMBLR_KEY = 'pqyzfAJgelf6bx1287DsEYB3VcKukkOcillVcfrOrva3RMRs6R';
	
	public static function setup(){
		// only admin stuff below
 		if( !is_admin() )
 			return;
	 			
		add_action( 'admin_menu', 'TumblrTurk::admin_menu' );
	}
	
	public static function admin_menu(){
		add_options_page( 'Import Settings', 'Import', 'manage_options', 'import_sites', 'TumblrTurk::options_menu' );
		
		if( !isset($_POST['ee_importer']) )
			return;
			
		switch( $_POST['ee_importer'] ){
			case 'Tumblr':
				self::import_tumblr();
				break;
			case 'Upload':
				self::import_csv();
				break;
			default:
				dbug($_POST);
				ddbug($_FILES);
				break;
		}
	}
	
	/*
	*	render settings page in wp-admin
	*	callback for `add_options_page`
	*/
	public static function options_menu(){
		$vars = (object) 1;
		
		echo self::Render( 'options_menu', $vars );
	}
	
	/*
	*
	*/
	private static function import_csv(){
		dbug($_POST);
		dbug($_FILES['ee_csv']['tmp_name']);
		
		$csv = str_getcsv( file_get_contents($_FILES['ee_csv']['tmp_name']), "\n" );
		foreach( $csv as &$row ){
			$row = str_getcsv( $row, "\t" );
		}
		
		dbug($csv);
		
		die();
	}
	
	/*
	*
	*/
	private static function import_tumblr(){
		$url = 'http://api.tumblr.com/v2/blog/eaglstun.tumblr.com/posts/?';
		$params = array( 'api_key' => self::TUMBLR_KEY,
						 'type' => 'photo',
						 //'offset' => '1',
						 //'' => '' 
					   );
		
		$url .= http_build_query( $params );
		
		$c = new WP_Http_Curl;
		$resp = $c->request( $url );
		dbug( $url );
		
		$resp = json_decode( $resp['body'] )->response->posts;
		foreach( $resp as $post ){
			dbug( $post->id );
			dbug( $post->photos );
			
			$post = (object) array();
			$postmeta = (object) array();
			
			$postmeta->site = 'tumblr';
			$postmeta->o_id = $post->id;
		}
		
		die();
	}
	
	private static function Render( $template, $vars = array() ){
		extract( (array) $vars, EXTR_SKIP );
		include $template.'.php';
	}
}

TumblrTurk::setup();