<?php
session_start();
?>

<!-- INITIALIZE SESSION VARIABLES -->
<!-- THESE CAN BE OVERRIDDEN BY URL PARAMETERS -->
<!-- OTHERWISE THEY USE DEFAULTS, RANDOMIZATION, OR VALUES FROM PREVIOUS SESSIONS -->
<?php

// Set subject ID from Prolific PID if available
if (!empty($_GET['PROLIFIC_PID'])) {
    $subject = $_GET['PROLIFIC_PID'];
    $_SESSION['subject'] = $subject;
} else {
    // Use existing session value or default to 'anonymous'
    $subject = $_SESSION['subject'] ?? 'anonymous';
    $_SESSION['subject'] = $subject;
}

// Set condition number (fixed)
// 1 = control
$condnum = 1;
$_SESSION['condnum'] = $condnum;

// Set attribute translation (fixed)
// Will be deleted later as this is only session 1
$condvar = 'control';
$_SESSION['condvar'] = $condvar;

// Set attribute order
// In Session 1, three attributes are displayed, hence there are
// 6 possible orders
// Randomly assign order
$permnum = rand(min: 1, max: 6);
$_SESSION['permnum'] = $permnum;

// Set array we use for choosing whether the more ecological option
// will be displayed on the right or on the left side of the screen
$ecoSide = ["eco_left", "eco_left", "eco_left", "eco_left", "eco_left", "eco_left",
		"eco_right", "eco_right", "eco_right", "eco_right", "eco_right", "eco_right"];
// shuffle the array
shuffle($ecoSide);
// store it in session
$_SESSION['ecoSide'] = $ecoSide;


?>

<!-- FOLLOWING VARIABLES ARE INITIALIZED ONLY ONCE PER SESSION -->
<!-- IT IS NOT MEANT TO OVERRIDE THEM VIA URL PARAMETERS -->

<?php

// Set session number 
// Two possible sessions: 
// 1 (first session) and 2 (second session)
if (isset($_SESSION['timePoint'])) {
    // timePoint already set in session
    $timePoint = $_SESSION['timePoint'];
} else {
    // initialize timePoint to 1
    $timePoint = 1;
    // save timePoint as a session variable
    $_SESSION['timePoint'] = $timePoint;
}

// Set trial number
if (isset($_SESSION['trialNum'])) {
    // trialNum already set in session
    $trialNum = $_SESSION['trialNum'];
} else {
    // initialize trialNum to 0 and increment in intertrial.php
    $trialNum = 0;
    // save trialNum as a session variable
    $_SESSION['trialNum'] = $trialNum;
}

// Set order of trials
if (isset($_SESSION['orderOfTrials'])) {
    // orderOfTrials already set in session
    $orderOfTrials = $_SESSION['orderOfTrials'];
} else {
    // create random order of 15 trials in an array
    $orderOfTrials = range(start: 1, end: 15);
    shuffle(array: $orderOfTrials);
    // save orderOfTrials as a session variable
    $_SESSION['orderOfTrials'] = $orderOfTrials;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Experiment</title>
    <html lang="en">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script type="text/javascript" src="scripts/main.js"></script>
    <script type="text/javascript" src="scripts/jquery-3.1.1.min.js"></script>
    <script src="scripts/jquery.foggy.min.js"></script>
    <script type="text/javascript" src="scripts/mlweb20.js"></script>
    <link rel="stylesheet" href="w3.css">
</head>

<body onLoad="timefunction('onload', 'body', 'body')">
    <script type="text/javascript">
        //override defaults
        mlweb_outtype = "CSV"; // must match what save.php expects
        mlweb_fname = "mlwebform";
        chkFrm = true; // enables validation
        warningTxt = "Some questions have not been answered. Please answer all questions before continuing!";
    </script>
	
	<!-- wrap all data to be sent, send via POST, call save.php -->
    <FORM id="mlwebform" name="mlwebform" onSubmit="return checkForm(this)" method="POST" action="save.php">

        <INPUT type=hidden id='processData' name="procdata" value="">
        <!-- set all variables here -->
        <input id="expName" type=hidden name="expname" value="prolific_meat_s1">
	<input type="hidden" name="trial" value="<?php echo $trialNum ?>">
	<input type="hidden" name="session" value="<?php echo $timePoint ?>">
        <input type=hidden name="nextURL" value="intertrial.php">
        <input type=hidden name="to_email" value="">
	<input id= "trial" type="hidden" name="trial" value="<?php echo $trialNum ?>">
        <!--these will be set by the script -->
        <input type=hidden name="subject" value="<?php echo $subject ?>">
        <input type=hidden id="condnum" name="condnum" value="<?php echo $condnum ?>">
	<input type=hidden id="condnvar" name="condvar" value="<?php echo $condvar ?>">
	


        <div class="cont-box">

            <!-- The container where the form is created inside -->
            <div id="container" style="padding: 24px;"></div>

		<!-- Your text above the button -->
    		<p style="margin-bottom: 12px; font-size:16px;">Consent Form</p>

            <!-- Button to submit the form -->
            <button class="confirm-button" name="submit" value="confirm">
                Confirm
            </button>

        </div>

</body>

</html>