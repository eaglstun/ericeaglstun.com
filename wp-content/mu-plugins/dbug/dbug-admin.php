<?php
/*
*	Version: 1.74
*/

class DbugAdmin extends Dbug{

	private static $path = '';					// web accessible path to current to current directory, for admin screen
	
	/*
	*
	*/
	public static function setup(){
		add_action( 'admin_menu', 'DbugAdmin::admin_menu' );
		add_filter( 'plugin_action_links_dbug/dbug.php', 'DbugAdmin::plugin_action_links' );
		
		// set web accessible directory for admin
		$path = str_replace( $_SERVER['DOCUMENT_ROOT'], '', dirname(__FILE__)).'/';
		if( strpos($path, ABSPATH) == 0 )
			$path = str_replace( ABSPATH, '', $path );
		if( substr($path, 0, 1) != '/' )
			$path = '/'.$path;
		self::$path = $path;
	}
	
	/*
	*	setup page for dbug settings
	*	add link to settings page under 'Settings' admin sidebar
	*	update settings from $_POST
	*	attached to `admin_menu` action
	*/
	public static function admin_menu(){
		add_options_page( 'dbug Settings', 'dbug', 'manage_options', 'dbug', 'DbugAdmin::options_menu' );
		
		// update settings $_POST
		if( isset($_GET['page']) && $_GET['page'] == 'dbug' && isset($_POST['submit']) ){
			// remove empty posts
			$allowed = array( 'dbug_error_level', 'dbug_logging', 'dbug_log_path' );
			foreach( $allowed as $allow ){
				if( !isset($_POST[$allow]) ) self::delete_option( $allow );
			}
			
			// update dbug_log_path
			if( isset($_POST['dbug_error_level']) ){
				self::update_option( 'dbug_error_level', $_POST['dbug_error_level'] );
			}
			
			// update screen or logs
			if( isset($_POST['dbug_logging']) ){
				self::update_option( 'dbug_logging', $_POST['dbug_logging'] );
			}
			
			// update dbug_log_path
			if( isset($_POST['dbug_log_path']) ){
				//make sure the path exists and is writable.
				
				$dir = $_POST['dbug_log_path'];
				$dir = parent::checkLogDirectory( $dir );
				self::update_option( 'dbug_log_path', $dir );
			}
			
			// update log filesize
			if( isset($_POST['dbug_log_filesize']) ){
				$megabytes = (float) $_POST['dbug_log_filesize'];
				$bytes = $megabytes * 1024 * 1024;
				self::update_option( 'dbug_log_filesize', $bytes );
			}
		}
	}
	
	/*
	*	render settings page in wp-admin
	*	callback for `add_options_page`
	*/
	public static function options_menu(){
		wp_register_style( 'dbugStyleAdmin', plugins_url('dbug/dbug-admin.css') );
		wp_enqueue_style( 'dbugStyleAdmin' );
			
		$vars = (object) array(
			'dbug_logging' => (object) array(
								'screen' => '',
								'log' => ''
							   ),
			'dbug_log_path' => parent::getLogPath(),
			'e_all' => E_ALL,
			'path' => self::$path
		);
		
		// possible values
		$error_levels = array(
			2 => '',
			8 => '',
			E_ALL => '',
			2048 => ''
		);
		
		// stored values
		$dbug_error_levels = parent::get_option( 'dbug_error_level' );
		
		// mereged values
		$dbug_error_levels = is_array($dbug_error_levels) ? $dbug_error_levels + $error_levels : $error_levels;
		foreach( $dbug_error_levels as $k=>$v )
			if( (int) $dbug_error_levels[$k] > 0 )
				$dbug_error_levels[$k] = 'checked="checked"';
		
		$vars->dbug_error_level = $dbug_error_levels;
		
		if( $selected = parent::get_option( 'dbug_logging') ) 
			$vars->dbug_logging->$selected = 'checked="checked"';
		
		$log_bytes = parent::get_option( 'dbug_log_filesize' );
		$vars->dbug_log_filesize = $log_bytes / (1024 * 1024);
		
		parent::render( 'admin_settings.php', $vars );
	}
	
	/*
	*	add direct link to 'Settings' in plugins table - plugins.php
	*	attached to 'plugin_action_links_dbug/dbug.php' action
	*	@param array
	*	@return array
	*/
	public static function plugin_action_links( $links ){
		$settings_link = '<a href="options-general.php?page=dbug">Settings</a>';  
		array_unshift( $links, $settings_link );
		return $links;
	}
}