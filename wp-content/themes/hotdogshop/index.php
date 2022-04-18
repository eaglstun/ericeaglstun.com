<?php echo $this->Render('header' ); ?>
	<? switch( $state ): 
		 case 'yes': ?>
		<img src="https://www.ericeaglstun.com/wp-content/uploads/hotdogshop/hotdog-good.jpg"/>
		<p>Fuck yeah I like em too!</p>
		<a href="https://www.facebook.com/">back to facebook</a>
		<? break; 
		case 'no': ?>
			<img src="https://www.ericeaglstun.com/wp-content/uploads/hotdogshop/hotdog-bad.jpg"/>
			<p>What kind of asshole doesn't like hot dogs?!</p>
			<a href="https://www.facebook.com/">get outta here</a>
		<? break; 
		default: ?>
			<h2>Do you like hot dogs??</h2>
			<img src="https://www.ericeaglstun.com/wp-content/uploads/hotdogshop/hotdog-chili.jpg"/>
			<form action="" method="post">
				<button type="submit" name="doeslike" value="yes">Yes</button> | 
				<button type="submit" name="doeslike" value="no">No</button>
			</form>
	<? endswitch; ?>
<?php echo $this->Render('footer' ); ?>
