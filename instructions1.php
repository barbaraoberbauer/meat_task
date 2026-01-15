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
		<input type=hidden name="expname" value="instructions1">
		<input type=hidden name="nextURL" value="instructions2.php">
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

    	<h4>Instruktionen (1/4)</h4>

            <p>
                Im Verlauf des Experiments werden Sie <strong>15 Entscheidungen</strong> treffen – eine Entscheidung pro Runde.
            </p>

            <p>
                In jeder Runde wählen Sie zwischen zwei verschiedenen Waschmaschinen-Modellen, die sich in mehreren Merkmalen unterscheiden.
            </p>

            <p>
                Bitte treffen Sie Ihre Entscheidungen so, <strong>als würden Sie tatsächlich eine neue Waschmaschine kaufen.</strong>
            </p>

            <p>
                Überlegen Sie sich, welches Modell am besten zu Ihren persönlichen Vorlieben passt. Stellen Sie sich vor, dass Sie diese Waschmaschine zu Hause verwenden werden (wobei Sie wissen, dass die durchschnittliche Lebensdauer einer Waschmaschine 10 Jahre beträgt). Wählen Sie das Modell aus, für das Sie sich auch in einer echten Kaufsituation entscheiden würden.
            </p>

        <!-- Button to submit the form -->
        <button class="confirm-button" name="submit" value="confirm">
            Weiter
        </button>

    </div>

	</FORM>

</body>

</html>