<?php
/*
*	Version: 1.74
*/
?>
<div class="wrap">
	<h2>dbug</h2>
	<h6>Version: 1.74</h6>
	
	<form action="" method="post" class="dbug">
		<div>
			<label class="option">Error Level:</label>
			
			<label>E_WARNING 
				<input name="dbug_error_level[2]" type="checkbox" value="2" <?php echo $dbug_error_level[2]; ?>/>
			</label>
			
			<label>E_NOTICE 
				<input name="dbug_error_level[8]" type="checkbox" value="8" <?php echo $dbug_error_level[8]; ?>/>
			</label>
			
			<label>E_ALL (<?php echo $e_all; ?>)
				<input name="dbug_error_level[<?php echo $e_all; ?>]" type="checkbox" value="<?php echo $e_all; ?>" <?php echo $dbug_error_level[$e_all]; ?>/>
			</label>
			
			<label>E_STRICT 
				<input name="dbug_error_level[2048]" type="checkbox" value="2048" <?php echo $dbug_error_level[2048]; ?>/>
			</label>
		</div>
		
		<div>
			<label class="option">Error Logging:</label>
			
			<label>Screen (DEV):
				<input type="radio" name="dbug_logging" value="screen" <?php echo $dbug_logging->screen; ?>/>
			</label>
			
			<label>Logs (PROD):
				<input type="radio" name="dbug_logging" value="log" <?php echo $dbug_logging->log; ?>/>
			</label>
		</div>
		
		<div>
			<label class="option">Log Path:</label>
			<input name="dbug_log_path" value="<?php echo $dbug_log_path; ?>" size="80"/>
			
			<br/><code><?php echo dirname(__FILE__); ?></code>
		</div>
		
		<div>
			<label class="option">Max Log Filesize:</label>
			<input name="dbug_log_filesize" value="<?php echo $dbug_log_filesize; ?>"/> ( megabytes )
		</div>
		
		<input type="submit" name="submit" value="Update Options"/>
	</form>
	
	<marquee direction="right"><img src="<?php echo $path; ?>bug.png"/></marquee>
	<a class="photo" href="https://www.flickr.com/photos/jruud/186673543/">photo by jrundruud</a>
</div>