<?php
session_start();
?>

<!-- INITIALIZE SESSION VARIABLES -->
<!-- THESE CAN BE OVERRIDDEN BY URL PARAMETERS -->
<!-- OTHERWISE THEY USE DEFAULTS, RANDOMIZATION, OR VALUES FROM PREVIOUS SESSIONS -->
<?php

// Set subject ID from Prolific PID if available
if (empty($_GET['PROLIFIC_PID'])) {
    // Use existing session value or default to 'anonymous'
    $subject = $_SESSION['subject'] ?? 'anonymous';
} else {
    $subject = $_GET['PROLIFIC_PID'];
}
$_SESSION['subject'] = $subject;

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
<html lang="en">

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
    <input type=hidden name="nextURL" value="instructions1.php">
    <input type=hidden name="to_email" value="">
    <input id= "trial" type="hidden" name="trial" value="<?php echo $trialNum ?>">
    <!--these will be set by the script -->
    <input type=hidden name="subject" value="<?php echo $subject ?>">
    <input type=hidden id="condnum" name="condnum" value="<?php echo $condnum ?>">
    <input type=hidden id="condvar" name="condvar" value="<?php echo $condvar ?>">

    <div class="cont-box">

    <!-- The container where the form is created inside -->
    <div id="container" style="padding: 24px;"></div>

        <h4>Informed Consent</h4>

            <p><strong>I hereby confirm that:</strong><br>
                I was informed in writing about the study and the test procedure and that I understood the information completely.<br>
                I have read and understood my rights, as given by Art. 13 paragraph 2 lit. b of the General Data Protection Regulation (GDPR) by the European Union (EU).<br>
                I was given the opportunity to contact the primary researcher (Barbara Oberbauer) with any questions or concerns.
            </p>

            <p><strong>I understand that:</strong><br>
                I am allowed to withdraw consent at any time during the study without any negative consequences for myself, while still being entitled to partial monetary compensation for my participation.<br>
                I will be allowed to request the deletion of my data either until they have been analyzed and shared, or until 5 years have passed since data collection (whichever comes first).
            </p>

            <p><strong>Furthermore, I agree:</strong><br>
                to the collection and further processing of my data by the primary researcher and any affiliated parties.<br>
                that my anonymous data can be used for research purposes and will be stored for at least 10 years.
            </p>

            <p>
                If you agree to the above, please click on the button <strong>“Begin Experiment”</strong>.
                If you do not agree to any of these conditions, please close the browser window to terminate the experiment.
            </p>

        <!-- Button to submit the form -->
        <button class="confirm-button" name="submit" value="confirm">
            Begin Experiment
        </button>

    </div>

</body>

</html>