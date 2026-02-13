<!DOCTYPE html>
<html lang="en">

<?php
session_start();

$subject = $_SESSION['subject'];
$condnum = $_SESSION['condnum'];
$condvar = $_SESSION['condvar'];
$trialNum = $_SESSION['trialNum'];
$timePoint = $_SESSION['timePoint'];

// Set images
// if condition number is 1, this is the control group
if ($_SESSION['condnum'] == 1) {
    $image = "imgs/instr_open_attributes_control.png";
    // if condition number is 2, consumption is replaced by rating or emissions
} elseif ($_SESSION['condnum'] == 2 && $_SESSION['condvar'] == 'rating') {
    $image = "imgs/instr_open_attributes_replace_rating.png";
} elseif ($_SESSION['condnum'] == 2 && $_SESSION['condvar'] == 'emission') {
    $image = "imgs/instr_open_attributes_replace_emission.png";
    // if condition number is 3, attribute translation is added to consumption
} elseif ($_SESSION['condnum'] == 3 && $_SESSION['condvar'] == 'rating') {
    $image = "imgs/instr_open_attributes_add_rating.png";
} elseif ($_SESSION['condnum'] == 3 && $_SESSION['condvar'] == 'emission') {
    $image = "imgs/instr_open_attributes_add_emission.png";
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
		<input type=hidden name="expname" value="instructions3">
		<input type=hidden name="nextURL" value="instructions4.php">
		<input type="hidden" name="trial" value="<?php echo $trialNum ?>">
		<input type="hidden" name="session" value="<?php echo $timePoint ?>">
		<input type=hidden name="to_email" value="">
		<!--these will be set by the script -->
		<input type=hidden name="subject" value="<?php echo $subject ?>">
		<input type=hidden name="condnum" value="<?php echo $condnum ?>">
		<input type=hidden id="condvar" name="condvar" value="<?php echo $condvar ?>">

		<div class="cont-box">

    <!-- The container where the form is created inside -->
    <div id="container" style="padding: 24px;"></div>

    	<h4>Instruktionen (3/4)</h4>

    <p> Um Details zu den einzelnen Waschmaschinen-Modellen zu sehen, <strong>bewegen Sie den Mauszeiger über die jeweiligen Felder</strong> (siehe Abbildungen 1 und 2 unten).  
    </p>

	<!-- Instruction image -->
	<div style="text-align: center; margin: 20px 0;">
    	<img 
        	src="<?php echo $image ?>"
        	alt="Beispielansicht der Informationsfelder"
        	style="max-width: 100%; height: auto;">
	</div>


    <p> In jeder Runde werden Ihnen unterschiedliche Modelle mit jeweils anderen Eigenschaften präsentiert.     
	</p>

    <!-- Button to submit the form -->
    <button type="button"
            class="confirm-button"
            onclick="window.location.href='instructions2.php'">
        Zurück
    </button>

    <button type="submit"
            class="confirm-button"
            name="submit"
            value="confirm">
        Weiter
    </button>

</div>

	</FORM>

</body>

</html>