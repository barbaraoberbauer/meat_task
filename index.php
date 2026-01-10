<?php
session_start();
?>

<!-- INITIALIZE SESSION VARIABLES -->
<!-- THESE CAN BE OVERRIDDEN BY URL PARAMETERS -->
<!-- OTHERWISE THEY USE DEFAULTS, RANDOMIZATION, OR VALUES FROM PREVIOUS SESSIONS -->
<?php
// set subject
// Get from URL parameter, else from session, else default to 'anonymous'
if (isset($_GET['PROLIFIC_PID'] && !empty($_GET['PROLIFIC_PID'])) {
    $subject = $_GET['PROLIFIC_PID'];
    $_SESSION['subject'] = $subject;
} else {
    $subject = $_SESSION['subject'] ?? 'anonymous';
    $_SESSION['subject'] = $subject;
}

// set condnum
// Get from URL parameter, else from session, else default to 1
// conditions: 1 = control, 2 = replacement, 3 = addition
if (isset($_GET['condnum'])) {
    $condnum = $_GET['condnum'];
    $_SESSION['condnum'] = $condnum;
} else {
    $condnum = $_SESSION['condnum'] ?? 1;
    $_SESSION['condnum'] = $condnum;
}

// set condvar
if (isset($_GET['condvar'])) {
    $condvar = $_GET['condvar'];
    // validate condvar
    if ($condvar !== 'rating' && $condvar !== 'emission') {
        // randomly assign condvar to 'rating' or 'emission' if invalid
        $condvar = (rand(min: 0, max: 1) === 0) ? 'rating' : 'emission';
    }
    $_SESSION['condvar'] = $condvar;
} else {
    $condvar = $_SESSION['condvar'] ?? 'random';
    if ($condvar === 'random') {
        // randomly assign condvar to 'rating' or 'emission'
        $condvar = (rand(min: 0, max: 1) === 0) ? 'rating' : 'emission';
    }
    $_SESSION['condvar'] = $condvar;
}

// set permutation number
if (isset($_GET['permnum'])) {
    $permnum = $_GET['permnum'];
    $_SESSION['permnum'] = $permnum;
} else {
    $permnum = $_SESSION['permnum'] ?? -1;
    if ($permnum === -1) {
        // randomly assign permnum based on condnum
        // if condnum is 1 (control) or 2 (replacement), permnum is between 1 and 6
        // if condnum is 3 (addition), permnum is between 1 and 24
        $permnum = $condnum == 3 ? rand(min: 1, max: 24) : rand(min: 1, max: 6);
    }
    $_SESSION['permnum'] = $permnum;
}
?>

<!-- FOLLOWING VARIABLES ARE INITIALIZED ONLY ONCE PER SESSION -->
<!-- IT IS NOT MEANT TO OVERRIDE THEM VIA URL PARAMETERS -->
<?php
// set time point 
// there are 2 time points: 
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

// set trial number
if (isset($_SESSION['trialNum'])) {
    // trialNum already set in session
    $trialNum = $_SESSION['trialNum'];
} else {
    // initialize trialNum to 1
    $trialNum = 1;
    // save trialNum as a session variable
    $_SESSION['trialNum'] = $trialNum;
}

// set order of trials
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

<body onLoad="timefunction('onload', 'body', 'body')">
    <script type="text/javascript">
        //override defaults
        mlweb_outtype = "CSV";
        mlweb_fname = "mlwebform";
        chkFrm = true; // not sure what this does
        warningTxt = "Some questions have not been answered. Please answer all questions before continuing!";
    </script>

    <FORM id="mlwebform" name="mlwebform" onSubmit="return checkForm(this)" method="POST" action="save.php">

        <INPUT type=hidden id='processData' name="procdata" value="">
        <!-- set all variables here -->
        <input id="expName" type=hidden name="expname" value="gamble">
        <input type=hidden name="nextURL" value="new_session.php">
        <input type=hidden name="to_email" value="">
        <!--these will be set by the script -->
        <input type=hidden name="subject" value="<?php echo $subject ?>">
        <input type=hidden id="condnum" name="condnum" value="<?php echo $condnum ?>">

        <div class="cont-box">

            <!-- The container where the form is created inside -->
            <div id="container" style="padding: 24px;"></div>

            <!-- Button to submit the form -->
            <button class="confirm-button" name="submit" value="confirm">
                Confirm
            </button>

        </div>

</body>

</html>