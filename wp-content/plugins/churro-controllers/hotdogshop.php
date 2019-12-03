<?php

class Hotdogshop_Churro extends Churro{
	const APPAPIKEY = '48e94ddfc2be4fdda0e980c92343aa1e';
	const APPSECRET = '2ea35771a05b929e990399970f537085';
	
	public function init(){
		
	}
	
	public function indexAction(){
		$config = array(
			'appId' => self::APPAPIKEY,
			'secret' => self::APPSECRET,
			'fileUpload' => FALSE
		);

		$Facebook = new Facebook( $config );
		
		if( !$Facebook->getUser() ){
			$this->Redirect( $Facebook->getLoginUrl() );
		}
		
		$user_id = $Facebook->getUser();
		dbug( $user_id );
		
		if( !isset($_POST['doeslike']) ){
			$this->vars->state = 'ask';
		} elseif( $_POST['doeslike'] == 'no' ){
			$Facebook->api( $user_id.'/feed', 'POST', array('message' => 'does not like hot dogs :(') );
			$this->vars->state = 'no';
		} else {
			$Facebook->api( $user_id.'/feed', 'POST', array('message' => 'likes hot dogs!!! :D') );
			$this->vars->state = 'yes';
		}
		
		$this->Theme( 'hotdogshop' );
		$this->View( 'index' );
	}
}

require_once 'facebook/facebook.php';