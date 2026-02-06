<!DOCTYPE html>
<html lang="en">

<?php
// start session
session_start();
?>

<!-- ESSENTIAL VARIABLES FOR ALL TRIALS -->
<!---------------------------------------->
<?php

// name or id of the subject
$subject = $_SESSION['subject'];

// list of trial numbers in random order
// the csv file has 15 rows, each with a fixed trial number [1-15]
// these numbers are randomly ordered
$orderOfTrials = $_SESSION['orderOfTrials'];

// current trial number
// starts at 1 and goes to 15
// counts the number of trials completed in the current time point
$trialNum = $_SESSION['trialNum'];

// the time point is meant to be 1 or 2 only
// 1: first session -> same task for all participants
// 2: second session -> task varies by condition
$timePoint = $_SESSION['timePoint'];

// set condition number
$condnum = $_SESSION['condnum'];

// set condition variable
$condvar = $_SESSION['condvar'];

// Set array for choosing whether the more ecological option
// will be displayed on the right or on the left side of the screen
$ecoSide = $_SESSION['ecoSide'];

?>

<!-- PERMUTATION OF ATTRIBUTE ORDER -->
<!------------------------------------>
<?php

// permutation number
// determines the attribute order (1-6 or 1-24, depending on condition)
$permnum = $_SESSION['permnum'];

// Each permutation number maps to a specific order of attributes
// as long as the permnum stays the same for a subject,
// the attribute order will stay the same across trials
if ($_SESSION['condnum'] == 3) {
    $cond_perms = [
            1 => ["img", "price", "attr_trnsl", "cons", "pop"],
            2 => ["img", "price", "attr_trnsl", "pop", "cons"],
            3 => ["img", "price", "cons", "attr_trnsl", "pop"],
            4 => ["img", "price", "cons", "pop", "attr_trnsl"],
            5 => ["img", "price", "pop", "attr_trnsl", "cons"],
            6 => ["img", "price", "pop", "cons", "attr_trnsl"],
            7 => ["img", "attr_trnsl", "price", "cons", "pop"],
            8 => ["img", "attr_trnsl", "price", "pop", "cons"],
            9 => ["img", "attr_trnsl", "cons", "price", "pop"],
            10 => ["img", "attr_trnsl", "cons", "pop", "price"],
            11 => ["img", "attr_trnsl", "pop", "price", "cons"],
            12 => ["img", "attr_trnsl", "pop", "cons", "price"],
            13 => ["img", "cons", "price", "attr_trnsl", "pop"],
            14 => ["img", "cons", "price", "pop", "attr_trnsl"],
            15 => ["img", "cons", "attr_trnsl", "price", "pop"],
            16 => ["img", "cons", "attr_trnsl", "pop", "price"],
            17 => ["img", "cons", "pop", "price", "attr_trnsl"],
            18 => ["img", "cons", "pop", "attr_trnsl", "price"],
            19 => ["img", "pop", "price", "attr_trnsl", "cons"],
            20 => ["img", "pop", "price", "cons", "attr_trnsl"],
            21 => ["img", "pop", "attr_trnsl", "price", "cons"],
            22 => ["img", "pop", "attr_trnsl", "cons", "price"],
            23 => ["img", "pop", "cons", "price", "attr_trnsl"],
            24 => ["img", "pop", "cons", "attr_trnsl", "price"]
    ];
} else {
    $cond_perms = [
            1 => ["img", "price", "cons", "pop"],
            2 => ["img", "price", "pop", "cons"],
            3 => ["img", "cons", "price", "pop"],
            4 => ["img", "cons", "pop", "price"],
            5 => ["img", "pop", "price", "cons"],
            6 => ["img", "pop", "cons", "price"]
    ];
}

?>

<!-- LOAD DATA FOR CURRENT TRIAL -->
<!--------------------------------->

<?php

// load trial data from csv file
$csvPath = './data/trial.csv';
$csv = fopen(filename: $csvPath, mode: 'r'); // open csv for reading
$header = fgetcsv(stream: $csv, separator: ';'); // read header row

// Get the trial number we need from the randomized order
$fixedTrialNumber = $orderOfTrials[$trialNum - 1]; // -1 because array is 0-indexed

// variable to hold trial data
$trialData = null;

// Find the row with the matching trial number
while (($row = fgetcsv(stream: $csv, separator: ';')) !== false) {
    if ($row[0] == $fixedTrialNumber) { // Assumes trial number is in first column
        // Convert to associative array using header row
        $trialData = array_combine(keys: $header, values: $row);
        break;
    }
}

// release file handle
fclose(stream: $csv);

?>

<!-- LOAD JSON CONFIG FOR CURRENT TRIAL -->
<!---------------------------------------------------->
<?php
$json_config_path = './data/trial_config.json';
$json_config = json_decode(file_get_contents($json_config_path), true);
?>

<!-- UPDATE JSON CONFIG WITH TRIAL DATA -->
<!---------------------------------------->
<?php
// update opt name 
// the names of the two options (washing machine models)
$json_config['opt'][0]['label'] = $trialData['name_A'];
$json_config['opt'][1]['label'] = $trialData['name_B'];

// if condition number is 1, this is the control group and everything remains unchanged
if ($_SESSION['condnum'] == 1) {
    // update attribute values (price, cons, pop)
    $json_config['cell'][1]['A']['txt'] = $trialData['price_A_str'];
    $json_config['cell'][1]['B']['txt'] = $trialData['price_B_str'];
    $json_config['cell'][1]['A']['var'] = 'price_A';
    $json_config['cell'][1]['B']['var'] = 'price_B';
    $json_config['cell'][2]['A']['txt'] = $trialData['cons_A_str'];
    $json_config['cell'][2]['B']['txt'] = $trialData['cons_B_str'];
    $json_config['cell'][2]['A']['var'] = 'cons_A';
    $json_config['cell'][2]['B']['var'] = 'cons_B';
    $json_config['cell'][3]['A']['txt'] = $trialData['pop_A_str'];
    $json_config['cell'][3]['B']['txt'] = $trialData['pop_B_str'];
    $json_config['cell'][3]['A']['var'] = 'pop_A';
    $json_config['cell'][3]['B']['var'] = 'pop_B';
    // if condition number is 2, consumption is replaced by rating or emissions
} elseif ($_SESSION['condnum'] == 2 && $_SESSION['condvar'] == 'rating') {
    $json_config['cell'][1]['A']['txt'] = $trialData['price_A_str'];
    $json_config['cell'][1]['B']['txt'] = $trialData['price_B_str'];
    $json_config['cell'][1]['A']['var'] = 'price_A';
    $json_config['cell'][1]['B']['var'] = 'price_B';
    $json_config['cell'][2]['A']['txt'] = $trialData['rating_A_str'];
    $json_config['cell'][2]['B']['txt'] = $trialData['rating_B_str'];
    $json_config['cell'][2]['A']['box'] = 'Bewertung der Umweltfreundlichkeit';
    $json_config['cell'][2]['B']['box'] = 'Bewertung der Umweltfreundlichkeit';
    $json_config['cell'][2]['A']['var'] = 'rating_A';
    $json_config['cell'][2]['B']['var'] = 'rating_B';
    $json_config['cell'][3]['A']['txt'] = $trialData['pop_A_str'];
    $json_config['cell'][3]['B']['txt'] = $trialData['pop_B_str'];
    $json_config['cell'][3]['A']['var'] = 'pop_A';
    $json_config['cell'][3]['B']['var'] = 'pop_B';
} elseif ($_SESSION['condnum'] == 2 && $_SESSION['condvar'] == 'emission') {
    $json_config['cell'][1]['A']['txt'] = $trialData['price_A_str'];
    $json_config['cell'][1]['B']['txt'] = $trialData['price_B_str'];
    $json_config['cell'][1]['A']['var'] = 'price_A';
    $json_config['cell'][1]['B']['var'] = 'price_B';
    $json_config['cell'][2]['A']['txt'] = $trialData['emission_A_str'];
    $json_config['cell'][2]['B']['txt'] = $trialData['emission_B_str'];
    $json_config['cell'][2]['A']['box'] = 'Emissionen';
    $json_config['cell'][2]['B']['box'] = 'Emissionen';
    $json_config['cell'][2]['A']['var'] = 'emission_A';
    $json_config['cell'][2]['B']['var'] = 'emission_B';
    $json_config['cell'][3]['A']['txt'] = $trialData['pop_A_str'];
    $json_config['cell'][3]['B']['txt'] = $trialData['pop_B_str'];
    $json_config['cell'][3]['A']['var'] = 'pop_A';
    $json_config['cell'][3]['B']['var'] = 'pop_B';
    // if condition number is 3, attribute translation is added to consumption
} elseif ($_SESSION['condnum'] == 3 && $_SESSION['condvar'] == 'rating') {
    $json_config['cell'][1]['A']['txt'] = $trialData['price_A_str'];
    $json_config['cell'][1]['B']['txt'] = $trialData['price_B_str'];
    $json_config['cell'][1]['A']['var'] = 'price_A';
    $json_config['cell'][1]['B']['var'] = 'price_B';
    $json_config['cell'][2]['A']['txt'] = $trialData['cons_A_str'];
    $json_config['cell'][2]['B']['txt'] = $trialData['cons_B_str'];
    $json_config['cell'][2]['A']['var'] = 'cons_A';
    $json_config['cell'][2]['B']['var'] = 'cons_B';
    $json_config['cell'][3]['A']['txt'] = $trialData['pop_A_str'];
    $json_config['cell'][3]['B']['txt'] = $trialData['pop_B_str'];
    $json_config['cell'][3]['A']['var'] = 'pop_A';
    $json_config['cell'][3]['B']['var'] = 'pop_B';
    $json_config['cell'][4]['A']['txt'] = $trialData['rating_A_str'];
    $json_config['cell'][4]['B']['txt'] = $trialData['rating_B_str'];
    $json_config['cell'][4]['A']['var'] = 'rating_A';
    $json_config['cell'][4]['B']['var'] = 'rating_B';
} elseif ($_SESSION['condnum'] == 3 && $_SESSION['condvar'] == 'emission') {
    $json_config['cell'][1]['A']['txt'] = $trialData['price_A_str'];
    $json_config['cell'][1]['B']['txt'] = $trialData['price_B_str'];
    $json_config['cell'][1]['A']['var'] = 'price_A';
    $json_config['cell'][1]['B']['var'] = 'price_B';
    $json_config['cell'][2]['A']['txt'] = $trialData['cons_A_str'];
    $json_config['cell'][2]['B']['txt'] = $trialData['cons_B_str'];
    $json_config['cell'][2]['A']['var'] = 'cons_A';
    $json_config['cell'][2]['B']['var'] = 'cons_B';
    $json_config['cell'][3]['A']['txt'] = $trialData['pop_A_str'];
    $json_config['cell'][3]['B']['txt'] = $trialData['pop_B_str'];
    $json_config['cell'][3]['A']['var'] = 'pop_A';
    $json_config['cell'][3]['B']['var'] = 'pop_B';
    $json_config['cell'][4]['A']['txt'] = $trialData['emission_A_str'];
    $json_config['cell'][4]['B']['txt'] = $trialData['emission_B_str'];
    $json_config['cell'][4]['A']['box'] = 'Emissionen';
    $json_config['cell'][4]['B']['box'] = 'Emissionen';
    $json_config['cell'][4]['A']['var'] = 'emission_A';
    $json_config['cell'][4]['B']['var'] = 'emission_B';
}

// update opt order 
// the order in which to display options A and B
if ($trialData['more_ecological_option'] == "none") { // equal eco value, choose randomly
	$opt_order = ["A", "B"];
	shuffle($opt_order);  // randomizes the order
} else {
	// check the first element of $ecoSide
	if ($ecoSide[0] === "eco_left") {
        	// ecological option must be on the left
		if ($trialData['more_ecological_option'] == "A") {
			$opt_order = ["A", "B"];
		} else if ($trialData['more_ecological_option'] == "B") {
			$opt_order = ["B", "A"];
		}	
    	} else if ($ecoSide[0] === "eco_right") {
        	// ecological option must be on the right 
		if ($trialData['more_ecological_option'] == "A") {
			$opt_order = ["B", "A"];
		} else if ($trialData['more_ecological_option'] == "B") {
			$opt_order = ["A", "B"];
		}
    	}

	// remove the first element so next trial uses the next one
    	array_shift($ecoSide);

    	// save updated array back to session so it persists for the next trial
    	$_SESSION['ecoSide'] = $ecoSide;
}

$json_config['optOrders'][0]['opt'] = $opt_order;

// update attribute order based on permutation number
$json_config['optOrders'][0]['attr'] = $cond_perms[$permnum];

// no longer write JSON to file - instead, we will pass $json_config directly to JS

?>

<!-- DETERMINE NEXT PAGE -->
<!------------------------->
<?php
// If at end of the experiment, go to thanks.html
// Otherwise, go to intertrial.html
$nextPage = "intertrial.php";
if ($trialNum == 15) {
    $nextPage = "end.php";
} 

// Create a session variable that confirms that the trial page has been visited
// This variable will be used on the inter trial page again. 
// It is necessary to prevent participants from rushing through the experiment
// by refreshing the inter trial page
$_SESSION['trialWasVisited'] = true;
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
        <input id="expName" type=hidden name="expname" value="trial">
        <input type=hidden name="nextURL" value="<?php echo $nextPage; ?>">
        <input type=hidden name="to_email" value="">
	    <input type="hidden" name="trial" value="<?php echo $trialNum ?>">

        <!-- additional variables to save -->
        <input type=hidden name="subject" value="<?php echo $subject ?>">
        <input type="hidden" id="choice" name="choice" value="">
        <input type=hidden id="condnum" name="condnum" value="<?php echo $condnum ?>">
	    <input type=hidden id="condvar" name="condvar" value="<?php echo $condvar ?>">
	    <input type="hidden" name="session" value="<?php echo $timePoint ?>">
        <input type=hidden name="fixedTrialNum" value=<?php echo $orderOfTrials[$trialNum - 1]; ?>>
        <input type=hidden name="condPermutation" value=<?php echo implode("_", $cond_perms[$permnum]); ?>>
        <input type="hidden" name="price_A" value="<?php echo $trialData['price_A']; ?>">
        <input type="hidden" name="price_B" value="<?php echo $trialData['price_B']; ?>">
        <input type="hidden" name="cons_A" value="<?php echo $trialData['cons_A']; ?>">
        <input type="hidden" name="cons_B" value="<?php echo $trialData['cons_B']; ?>">
        <input type="hidden" name="pop_A" value="<?php echo $trialData['pop_A']; ?>">
        <input type="hidden" name="pop_B" value="<?php echo $trialData['pop_B']; ?>">
        <input type="hidden" name="emission_A" value="<?php echo $trialData['emission_A']; ?>">
        <input type="hidden" name="emission_B" value="<?php echo $trialData['emission_B']; ?>">
        <input type="hidden" name="rating_A" value="<?php echo $trialData['rating_A']; ?>">
        <input type="hidden" name="rating_B" value="<?php echo $trialData['rating_B']; ?>">

        <div class="cont-box">

            <h4 class="h4-info">
                Wenn Sie eine neue Waschmaschine kaufen würden, <br>
                welches der folgenden zwei Modelle würden Sie eher wählen?
            </h4>

            <!-- The container where the form is created inside -->
            <div id="container" class="main-content"></div>

        </div>

        <script type="text/javascript">
            // Pass trial config to JS safely
            const trialConfig = <?php echo json_encode($json_config, JSON_PRETTY_PRINT); ?>;
            console.log("Trial config:", trialConfig);

            // Set default trial order
            o = 1;
            if (o < 0) { o = "random"; }

            generateTrial(trialConfig, "dynSet", o);

            $(document).ready(function () {
                $(".choiceButton").bind("click", function() {
                    document.getElementById("mlwebform").submit();
	            });
            });

        </script>
    </FORM>
</body>

</html>