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
		<input type=hidden name="expname" value="instructions2">
		<input type=hidden name="nextURL" value="instructions3.php">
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

    	<h4>Instruktionen (2/4)</h4>

    <p> Zu jedem Waschmaschinen-Modell erhalten Sie folgende Informationen: 
    </p>

    <p> <strong>Kaufpreis</strong>: Der Marktpreis in Euro, inklusive Mehrwertsteuer (MwSt) (zwischen 529 und 1349 Euro).     
	</p>

    <p> <strong>Energieverbrauch</strong>: Der jährliche Stromverbrauch in Kilowattstunden (kWh) und Wasserverbrauch in Litern (l), basierend auf dem durchschnittlichen Nutzungsverhalten in Deutschland (zwischen 160 and 220 kWh und zwischen 9.400 und 11.200 Litern).     
	</p>

	<p> <strong>Beliebtheit</strong>: Die Beliebtheit der Waschmachine bei den Kunden, basierend auf den Verkaufszahlen (zwischen "unter den 100 meistverkauften" und "unter den 10 meistverkauften").     
	</p>

    <p> Die beiden Waschmaschinen-Modelle unterscheiden sich in allen oder manchen dieser Merkmale. </p>

    <!-- Button to submit the form -->
    <button type="button"
            class="confirm-button"
            onclick="window.location.href='instructions1.php'">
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