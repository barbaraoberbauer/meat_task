<!DOCTYPE html>
<html lang="en">

<?php
session_start();

$subject = $_SESSION['subject'];
$condnum = $_SESSION['condnum'];
$condvar = $_SESSION['condvar'];
$trialNum = $_SESSION['trialNum'];
$timePoint = $_SESSION['timePoint'];

// Set practice trial number
$trialNumPractice = 0;
$_SESSION['trialNumPractice'] = $trialNumPractice;

// Set order of trials practice
// Trials 1–3 (1-4 for addition group) should be randomized
// Set order here to make it possible for participants to repeat instructions and practice trials
if ($_SESSION['condnum'] == 3) {
    $orderOfTrialsPractice = range(1, 4);
    shuffle($orderOfTrialsPractice);
    // preference trial should always be last
    $orderOfTrialsPractice[] = 5;

} else {
    $orderOfTrialsPractice = range(1, 3);
    shuffle($orderOfTrialsPractice);
    // preference trial should always be last
    $orderOfTrialsPractice[] = 4;
}

// Save order as session variable
$_SESSION['orderOfTrialsPractice'] = $orderOfTrialsPractice;

// Set images
// if condition number is 1, this is the control group
if ($_SESSION['condnum'] == 1) {
    $image = "imgs/responding_control.png";
    // if condition number is 2, consumption is replaced by rating or emissions
} elseif ($_SESSION['condnum'] == 2 && $_SESSION['condvar'] == 'rating') {
    $image = "imgs/responding_replace_rating.png";
} elseif ($_SESSION['condnum'] == 2 && $_SESSION['condvar'] == 'emission') {
    $image = "imgs/responding_replace_emission.png";
    // if condition number is 3, attribute translation is added to consumption
} elseif ($_SESSION['condnum'] == 3 && $_SESSION['condvar'] == 'rating') {
    $image = "imgs/responding_add_rating.png";
} elseif ($_SESSION['condnum'] == 3 && $_SESSION['condvar'] == 'emission') {
    $image = "imgs/responding_add_emission.png";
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
    <input type=hidden name="expname" value="instructions4">
    <input type=hidden name="nextURL" value="preparePracticeTrials.php">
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

        <h4>Instruktionen (4/4)</h4>

        <p> Die Reihenfolge, in der die Informationen zu beiden Waschmaschinen-Modellen angezeigt werden, bleibt über die Runden hinweg gleich.
            Dabei kann die Reihenfolge von den Beispielbildern abweichen.
            Sie können die Informationen zu jedem Modell sehen, <strong>indem Sie mit der Maus über die jeweiligen Felder fahren</strong>.
        </p>

        <p> Sie können Ihre Entscheidung abgeben, indem Sie auf die Modellnummer unter den Feldern klicken.
            Sobald Sie ein Feld anklicken, wird dieses grün hinterlegt und der nächste Durchgang beginnt.
            Im Beispiel unten wird die <strong>rechte Waschmaschine</strong> ausgewählt.
        </p>

        <!-- Instruction image -->
        <div style="text-align: center; margin: 20px 0;">
            <img
                    src="<?php echo $image ?>"
                    alt="Beispielansicht der Antworteingabe"
                    style="max-width: 100%; height: auto;">
        </div>

        <p> Jede Runde beginnt mit einem <strong>Pluszeichen</strong>, wie unten dargestellt. Sie müssen auf dieses Pluszeichen klicken, um eine Runde zu starten (die Schaltfläche auf dieser Seite ist nicht aktiv).
        </p>

        <div class="w3-container w3-center w3-padding">
            <!-- <p class= "w3-large w3-text-black">Click the + to proceed</p> -->
            <input type="button" value="+" class="w3-button w3-circle w3-black w3-large w3-border w3-border-black">
        </div>

        <p> Sie werden zunächst <strong>4 Übungsrunden</strong> durchlaufen, um sich mit der Aufgabe vertraut zu machen.
        </p>


        <!-- Button to submit the form -->
        <button type="button"
                class="confirm-button"
                onclick="window.location.href='instructions3.php'">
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
