<!DOCTYPE html>
<html lang="en">

<?php
session_start();

$subject = $_SESSION['subject'];
$condnum = $_SESSION['condnum'];
$condvar = $_SESSION['condvar'];
$trialNum = $_SESSION['trialNum'];
$timePoint = $_SESSION['timePoint'];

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
		<input type=hidden name="expname" value="end_of_task">
		<input type=hidden name="nextURL" value="https://app.prolific.com/submissions/complete?cc=CWK47MH4">
		<input type="hidden" name="trial" value="<?php echo $trialNum ?>">
		<input type="hidden" name="session" value="<?php echo $timePoint ?>">
		<input type=hidden name="to_email" value="">
		<!--these will be set by the script -->
		<input type=hidden name="subject" value="<?php echo $subject ?>">
		<input type=hidden name="condnum" value="<?php echo $condnum ?>">
		<input type=hidden id="condvar" name="condvar" value="<?php echo $condvar ?>">

		<div class="cont-box">

            <!-- Placeholder text (you can change this anytime) -->
            <h4 class="h4-info">
                Vielen Dank für Ihre Teilnahme an dieser Studie!
            </h4>

            <p>Sie können die Studie nun beenden und werden durch Klicken <br>
                auf die untenstehende Schaltfläche zu Prolific weitergeleitet.</p>

            <h6 class="h6-info">
                Um den Vollbildmodus zu verlassen, drücken Sie erneut <br> <strong>F11 (Windows/Linux)</strong> oder <strong>Control + Command + F (macOS)</strong>.
            </h6>

            <!-- Optional placeholder area (keep if layout expects it) -->
            <div id="container" class="main-content"></div>

            <!-- End Experiment button -->
            <button class="confirm confirm-button" name="submit" value="end">
                Studie beenden
            </button>

		</div>

	</FORM>

</body>

</html>