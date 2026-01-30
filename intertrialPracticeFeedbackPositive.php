<!DOCTYPE html>
<html lang="en">

<?php
session_start();

$subject = $_SESSION['subject'];
$condnum = $_SESSION['condnum'];
$condvar = $_SESSION['condvar'];
$trialNum = $_SESSION['trialNumPractice'];
$timePoint = $_SESSION['timePoint'];

// Increase trial number by one but only 
// if the previous page was the trial page
// These lines of code ensure that 
// refreshing the page does not increase the trial number
if ($trialNum == 0) {
	$_SESSION['trialNumPractice'] += 1;
} else {
	if ($_SESSION['trialWasVisited']) {
		$_SESSION['trialNumPractice'] += 1;
		$_SESSION['trialWasVisited'] = false;
	}
}

?>

<head>
	<title>Experiment</title>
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
		<input type=hidden name="nextURL" value="practiceTrial.php">
		<input type="hidden" name="trial" value="<?php echo $trialNum ?>">
		<input type="hidden" name="session" value="<?php echo $timePoint ?>">
		<input type=hidden name="to_email" value="">
		<!--these will be set by the script -->
		<input type=hidden name="subject" value="<?php echo $subject ?>">
		<input type=hidden name="condnum" value="<?php echo $condnum ?>">
		<input type=hidden id="condvar" name="condvar" value="<?php echo $condvar ?>">

		<div class="cont-box">

			<div class="intertrial-box">

                <h4 class="h4-info">
                    <strong>Richtig!</strong>
                </h4>

				<INPUT type="submit" value="+" class="intertrial-button">

                <h6 class="h6-info">
                    Machen Sie weiter mit dem nächsten Durchgang.
                </h6>

			</div>
		</div>

	</FORM>

</body>

</html>