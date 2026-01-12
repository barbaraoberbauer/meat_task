<!DOCTYPE html>
<html>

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
	<html lang="en">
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
		<input type=hidden name="nextURL" value="intertrial.php">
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

    <p> In jeder Runde werden die Informationen in den Feldern zu beiden Waschmaschinen-Modellen in einer festen Reihenfolge angezeigt. Sie können die Informationen zu jedem Modell sehen, <strong>indem Sie mit der Maus über die jeweiligen Felder fahren</strong>.   
    </p>

	

    <p> Sie können Ihre Entscheidung abgeben, indem Sie auf die Modellnummer unter den Feldern klicken (diese Schaltflächen sind auf dieser Seite noch nicht aktiv, werden aber auf den folgenden Seiten aktiviert). Nach dem Klick können Sie Ihre Auswahl mithilfe der Schaltfläche "Confirm" bestätigen.      
	</p>

	<p> Jede Runde beginnt mit einem <strong>Pluszeichen</strong>, wie unten dargestellt. Sie müssen auf dieses Pluszeichen klicken, um eine Runde zu starten (die Schaltfläche auf dieser Seite ist nicht aktiv).       
	</p>

	<div class="w3-container w3-center w3-padding">
				<!-- <p class= "w3-large w3-text-black">Click the + to proceed</p> -->
				<input type="button" value="+" class="w3-button w3-circle w3-black w3-large w3-border w3-border-black">
			</div>

	<p> Sie werden zunächst <strong>3 Übungsrunden</strong> durchlaufen, um sich mit der Aufgabe vertraut zu machen.       
	</p>


    <!-- Button to submit the form -->
    <button class="confirm-button" name="submit" value="confirm">
        Weiter
    </button>

</div>

	</FORM>

	

</body>

</html>