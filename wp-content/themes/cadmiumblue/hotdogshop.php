<html>

<?php switch ($state): ?>
<?php
	case 'ask': ?>
		<h2>Do you like hot dogs??</h2>

		<img src="http://ericeaglstun.com/wp-content/uploads/hotdog-lg.jpg" />
		<form action="" method="post">
			<button type="submit" name="doeslike" value="yes">Yes</button> |
			<button type="submit" name="doeslike" value="no">No</button>
		</form>
		<?php break; ?>
<?php endswitch; ?>

</html>