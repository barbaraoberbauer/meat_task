<!DOCTYPE html>
<html>

<?php
session_start();

$subject = $_SESSION['subject'] ?? 'anonymous';
$trialNum = $_SESSION['trialNum'];

# condition number
// Get from URL parameter, else from session, else default to 1
// Ensure condnum is between 1 and 6
$condnum = $_GET["condnum"] ?? $_SESSION['condnum'] ?? 1;
$condnum = ($condnum < 1) ? 1 : $condnum;
$condnum = ($condnum > 6) ? 6 : $condnum;

// Increase trial number by one but only 
// if the previous page was the trial page
// These lines of code ensure that 
// refreshing the page does not increase the trial number
if ($_SESSION['trialWasVisited']) {
	$_SESSION['trialNum'] += 1;
	$_SESSION['trialWasVisited'] = false;
}

?>

<head>
	<title>MlWeb2</title>
	<meta lang="en">
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<script type="text/javascript" src="scripts/main.js"></script>
	<script type="text/javascript" src="scripts/jquery-3.1.1.min.js"></script>
	<script src="scripts/jquery.foggy.min.js"></script>
	<script type="text/javascript" src="scripts/mlweb20.js"></script>
	<link rel="stylesheet" href="w3.css">
</head>

<body onLoad="timefunction('onload','body','body')">
	<script type="text/javascript">
		//override defaults
		mlweb_outtype = "CSV";
		mlweb_fname = "mlwebform";
		chkFrm = false;
		warningTxt = "Some questions have not been answered. Please answer all questions before continuing!";
	</SCRIPT>

	<FORM name="mlwebform" method="POST" onSubmit="return checkForm(this)" action="save.php">
		<INPUT type=hidden name="procdata" value="">
		<!-- set all variables here -->
		<input type=hidden name="expname" value="intertrial">
		<input type=hidden name="nextURL" value="trial.php">
		<input type=hidden name="to_email" value="">
		<!--these will be set by the script -->
		<input type=hidden name="subject" value="<?php echo $subject ?>">
		<input type=hidden name="condnum" value="<?php echo $condnum ?>">

		<div class="cont-box">
			<div class="intertrial-box">
				<INPUT type="submit" value="+" class="intertrial-button">
				<p class="intertrial-info">Click the + to proceed</p>
			</div>
		</div>

	</FORM>

</body>

</html>