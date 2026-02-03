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
		<input type=hidden name="expname" value="preparePracticeTrials">
		<input type=hidden name="nextURL" value="intertrialPractice.php">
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

        <h4>Übungsrunden</h4>

        <p>
            Für die Übungsrunden folgen Sie bitte den Anweisungen, die oben auf dem Bildschirm
            hervorgehoben angezeigt werden – zum Beispiel so:
        </p>

        <h4 class="h4-info">
            Wählen Sie das <strong>günstigste</strong> Modell.
        </h4>

        <p>Die Anweisungen können lauten:</p>

        <div class="instruction-box">
            <p>Wählen Sie das <strong>günstigste</strong> Modell.</p>
            <p>Wählen Sie das <strong>beliebteste</strong> Modell.</p>
            <p>Wählen Sie das Modell mit dem <strong>geringsten</strong> Energieverbrauch.</p>
            <p>Keine Anweisung – wählen Sie das Modell, <strong>das Sie bevorzugen</strong>.</p>
        </div>

        <p>Sie müssen sich diese Anweisungen nicht merken – sie werden jeweils oben auf dem Bildschirm angezeigt.<br>
            Die Reihenfolge ist zufällig.
        </p>

        <!-- Button to submit the form -->
        <button type="button"
                class="confirm-button"
                onclick="window.location.href='instructions4.php'">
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