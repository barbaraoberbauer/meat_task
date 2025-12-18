<?php
session_start();

// set subject
// Get from URL parameter, else from session, else default to 'anonymous'
if (isset($_GET['subject'])) {
    $subject = $_GET['subject'];
    $_SESSION['subject'] = $subject;
} else {
    $subject = $_SESSION['subject'] ?? 'anonymous';
}

// set condnum
// Get from URL parameter, else from session, else default to -1
if (isset($_GET['condnum'])) {
    $condnum = $_GET['condnum'];
    $_SESSION['condnum'] = $condnum;
} else {
    $condnum = $_SESSION['condnum'] ?? -1;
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
        <input type=hidden name="nextURL" value="trial.php">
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