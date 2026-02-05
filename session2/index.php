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

// Set condition number (fixed) and attribute translation based off of the condition_assignment.csv
// condition number: 1 = control; 2 = replacement; 3 = addition
// condition variable (attribute translation): control, rating, emission

// load trial data from csv file
$csvPath = './data/condition_assignment.csv';
$found = false;
$condnum = null;
$condvar = null;

if (($csv = fopen($csvPath, 'r')) !== false) {

    // Read header and map column names to indexes
    $header = fgetcsv($csv, 0, ';');
    $columns = array_flip($header);

    while (($row = fgetcsv($csv, 0, ';')) !== false) {
        if ($row[$columns['prolific_id']] === $subject) {
            $condnum = (int)$row[$columns['condnum']];
            $condvar = $row[$columns['condvar']];
            $found = true;
            break;
        }
    }

    fclose($csv);
}

/* -----------------------------
   If not found → random assign
------------------------------*/
if (!$found) {

    // Avoid re-randomizing within a session
    if (!isset($_SESSION['condnum'])) {

        // condition numbers are either 1, 2, or 3
        $conditions = [1, 2, 3];

        $idx = rand(0, count($conditions) - 1);

        $condnum = $conditions[$idx];

        $_SESSION['condnum'] = $condnum;
    } else {
        $condnum = $_SESSION['condnum'];
    }
}

/* -----------------------------
   Now randomly assign condvar based off condnum
------------------------------*/

if ($_SESSION['condnum'] == 1) {

    $condvar = 'control';

} else {

    // Avoid re-randomizing within a session
    if (!isset($_SESSION['condvar'])) {

        // condition variables are either rating or emission
        $condition_variables = ['rating', 'emission'];
        $idx = rand(0, count($condition_variables) - 1);
        $condvar = $condition_variables[$idx];

    } else {
        $condvar = $_SESSION['condvar'];
    }

}

/* -----------------------------
   Store in session for later use
------------------------------*/
$_SESSION['condnum'] = $condnum;
$_SESSION['condvar'] = $condvar;

// Set attribute order
// In Session 2, three or four attributes are displayed, hence there are
// 6 possible orders or 24 possible orders
// Randomly assign order
if ($_SESSION['condnum'] == 3) {
    $permnum = rand(min: 1, max: 24);
} else {
    $permnum = rand(min: 1, max: 6);
}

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
    // initialize timePoint to 2 as this is the second session
    $timePoint = 2;
    // save timePoint as a session variable
    $_SESSION['timePoint'] = $timePoint;
}

// Set trial number
$trialNum = 0;
// save trialNum as a session variable
$_SESSION['trialNum'] = $trialNum;

// Set order of trials
$orderOfTrials = range(start: 1, end: 15);
shuffle(array: $orderOfTrials);
// save orderOfTrials as a session variable
$_SESSION['orderOfTrials'] = $orderOfTrials;

var_dump($subject, $condnum, $condvar);
print_r($subject);
print_r($condnum);
print_r($condvar);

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
    <!--these will be set by the script -->
    <input type=hidden name="subject" value="<?php echo $subject ?>">
    <input type=hidden id="condnum" name="condnum" value="<?php echo $condnum ?>">
    <input type=hidden id="condvar" name="condvar" value="<?php echo $condvar ?>">

    <div class="cont-box">

    <!-- The container where the form is created inside -->
    <div id="container" style="padding: 24px;"></div>

        <h4>Willkommen zur zweiten Sitzung dieser Studie!</h4>

        <p><strong>Um eine optimale Darstellung zu gewährleisten, bitten wir Sie, Ihren Browser in den Vollbildmodus zu schalten.</strong>
            Verwenden Sie dafür <strong>F11 (Windows/Linux)</strong> oder <strong>Control + Command + F (macOS)</strong>. <br>
            <strong> Wichtig:</strong> Verzichten Sie während der Bearbeitung des Experiments bitte darauf, die Seite neu zu laden. </p>

        <div class="instruction-box">
            <p>Lesen und bestätigen Sie bitte erneut die Einverständniserklärung, <br> bevor Sie mit dem zweiten und letzten Teil der Studie beginnen.</p>
        </div>

        <h5>Einverständniserkärung</h5>

        <p>Bitte lesen Sie die folgenden Informationen sorgfältig durch, bevor Sie beginnen.</p>

        <p><strong>Hiermit bestätige ich, dass:</strong><br>
            ich schriftlich über die Studie und den Versuchsablauf informiert wurde und diese Informationen vollständig verstanden habe.<br>
            ich meine Rechte gemäß Art. 13 Abs. 2 lit. b der Datenschutz-Grundverordnung (DSGVO) der Europäischen Union (EU) gelesen und verstanden habe.<br>
            ich die Möglichkeit hatte, die hauptverantwortliche Forscherin (Barbara Oberbauer) bei Fragen oder Unklarheiten zu kontaktieren.
        </p>

        <p><strong>Ich verstehe, dass:</strong><br>
            ich meine Einwilligung jederzeit während der Studie ohne negative Konsequenzen für mich widerrufen kann und weiterhin Anspruch auf eine anteilige finanzielle Vergütung für meine Teilnahme habe.<br>
            ich die Löschung meiner Daten entweder bis zu dem Zeitpunkt verlangen kann, an dem sie analysiert und weitergegeben wurden, oder bis 5 Jahre nach der Datenerhebung vergangen sind (je nachdem, was zuerst eintritt).
        </p>

        <p><strong>Darüber hinaus erkläre ich mich damit einverstanden,</strong><br>
            dass meine Daten von der hauptverantwortlichen Forscherin sowie gegebenenfalls von mit ihr verbundenen Parteien erhoben und weiterverarbeitet werden.<br>
            dass meine anonymisierten Daten zu Forschungszwecken verwendet und für mindestens 10 Jahre gespeichert werden.
        </p>

        <p> Wenn Sie den oben genannten Bedingungen zustimmen, klicken Sie bitte auf die Schaltfläche <strong>„Studie starten“</strong>.<br>
            Wenn Sie mit einer oder mehreren dieser Bedingungen nicht einverstanden sind, schließen Sie bitte das Browserfenster, um die Studie zu beenden.
        </p>


        <!-- Button to submit the form -->
        <button class="confirm-button" name="submit" value="confirm">
            Studie starten
        </button>

    </div>

</body>

</html>