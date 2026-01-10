<!DOCTYPE html>
<html>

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

?>

<!-- PERMUTATION OF ATTRIBUTE ORDER -->
<!------------------------------------>
<?php

// permutation number
// determines the attribute order (1-6)
$permnum = $_SESSION['permnum'];

// Ensure permnum is within valid range 
// if permnum is below 1, assign it to be 1
// if permnum is above 6, assign it to 6
$maxPerm = 6;
$permnum = ($permnum < 1) ? 1 : $permnum;
$permnum = ($permnum > $maxPerm) ? $maxPerm : $permnum;

// Each permutation number maps to a specific order of attributes
// as long as the permnum stays the same for a subject, 
// the attribute order will stay the same across trials
$cond_perms = [
        1 => ["img", "price", "cons", "pop"],
        2 => ["img", "price", "pop", "cons"],
        3 => ["img", "cons", "price", "pop"],
        4 => ["img", "cons", "pop", "price"],
        5 => ["img", "pop", "price", "cons"],
        6 => ["img", "pop", "cons", "price"]
];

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
fclose(stream: $csv);

?>

<!-- LOAD AND PREPARE JSON CONFIG FOR CURRENT TRIAL -->
<!---------------------------------------------------->
<?php
// Path to JSON config file
$json_config_path = './data/trial_config.json';

// Load JSON config and update with trial data
$json_config = file_get_contents(filename: $json_config_path);
$json_config = json_decode(json: $json_config, associative: true);
?>

<!-- UPDATE JSON CONFIG WITH TRIAL DATA -->
<!---------------------------------------->
<?php
// update opt name 
// the names of the two options (washing machine models)
$json_config['opt'][0]['label'] = $trialData['name_A'];
$json_config['opt'][1]['label'] = $trialData['name_B'];

// update attribute values (price, cons, pop)
$json_config['cell'][1]['A']['txt'] = $trialData['price_A_str'];
$json_config['cell'][1]['B']['txt'] = $trialData['price_B_str'];
$json_config['cell'][2]['A']['txt'] = $trialData['cons_A_str'];
$json_config['cell'][2]['B']['txt'] = $trialData['cons_B_str'];
$json_config['cell'][3]['A']['txt'] = $trialData['pop_A_str'];
$json_config['cell'][3]['B']['txt'] = $trialData['pop_B_str'];

// update opt order 
// the order in which to display options A and B
$opt_order = $trialData['opt_order_left'] == "A" ? ["A", "B"] : ["B", "A"];
$json_config['optOrders'][0]['opt'] = $opt_order;

// update attribute order based on permutation number
$json_config['optOrders'][0]['attr'] = $cond_perms[$permnum];
?>

<!-- ATTRIBUTE TRANSLATION FOR CONDITION 2 OR 3 -->
<!------------------------------------------------>
<?php
// the condition variable is either 'rating' or 'emission'
// it determines which attribute is added or replaced in time point 2
if ($timePoint == 2 && ($condnum == 2 || $condnum == 3)) {
    // update for attribute translation (replacement or addition)
    switch ($_SESSION['condvar']) {
        case 'rating':
            $json_config['cell'][4]['A']['txt'] = $trialData['rating_A_str'];
            $json_config['cell'][4]['B']['txt'] = $trialData['rating_B_str'];
            $json_config['cell'][4]['A']['box'] = 'Environmental Friendliness Rating';
            $json_config['cell'][4]['B']['box'] = 'Environmental Friendliness Rating';
            break;
        case 'emission':
            $json_config['cell'][4]['A']['txt'] = $trialData['emission_A_str'];
            $json_config['cell'][4]['B']['txt'] = $trialData['emission_B_str'];
            $json_config['cell'][4]['A']['box'] = 'Carbon Emission';
            $json_config['cell'][4]['B']['box'] = 'Carbon Emission';
            break;
    }
}
?>

<!-- Save updated JSON config back to file -->
<!------------------------------------------->
<?php
file_put_contents(
    filename: $json_config_path,
    data: json_encode(value: $json_config, flags: JSON_PRETTY_PRINT)
);
?>

<!-- DETERMINE NEXT PAGE -->
<!------------------------->
<?php
// If at end of time point 1, go to new_session.php
// If at end of time point 2, go to thanks.html
// Otherwise, go to intertrial.html
$nextPage = "intertrial.php";
if ($trialNum == 15 && $timePoint == 1) {
    $nextPage = "new_session.php";
} else if ($trialNum == 15 && $timePoint == 2) {
    $nextPage = "thanks.html";
}

// Create a session variable that confirms that the trial page has been visited
// This variable will be used on the inter trial page again. 
// It is necessary to prevent participants from rushing through the experiment
// by refreshing the inter trial page
$_SESSION['trialWasVisited'] = true;
?>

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
        <input id="expName" type=hidden name="expname" value="t1_barb">
        <input type=hidden name="nextURL" value="<?php echo $nextPage; ?>">
        <input type=hidden name="to_email" value="">
        <!-- additional variables to save -->
        <input type=hidden name="subject" value="<?php echo $subject ?>">
        <input type=hidden id="condnum" name="condnum" value="<?php echo $condnum ?>">
        <input type=hidden name="trialNum" value=<?php echo $trialNum; ?>>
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
        <input type="hidden" name="opt_order_left" value="<?php echo $trialData['opt_order_left']; ?>">

        <div class="cont-box">

            <h4 class="h4-info">
                If you were buying a new washing machine, <br>
                which of the following two models would you choose?
            </h4>
            <h6 class="h6-info">
                Please indicate your choice by clicking the corresponding button below.
            </h6>

            <!-- The container where the form is created inside -->
            <div id="container" class="main-content"></div>

            <!-- Button to submit the form -->
            <!-- class .confirm is used to check if a choice has been made before proceeding -->
            <button class="confirm confirm-button" name="submit" value="confirm">
                Confirm
            </button>

        </div>

        <script type="text/javascript">

            // here the json file to generate the trial, for a particular set in the json file is generated. If the third attribute is set to random, it will select an order at random.
            // if you enter a number, it will choose one of the orders using modulo of that number
            o = $("#condnum").val();
            if (o < 0) { o = "random" };

            generateTrial(<?php echo json_encode($json_config_path); ?>, "dynSet", o);

            //function that starts the page
            $(document).ready(function () {
                $(".confirm").click(function (event) {
                    if (choice == "" && $(".choiceButton").length > 0) {
                        event.preventDefault();
                        return false;
                    }
                });
            });

        </script>
</body>

</html>