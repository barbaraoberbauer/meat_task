<!DOCTYPE html>
<html>

<?php
session_start();

// set trial variables
$subject = $_SESSION['subject'] ?? 'anonymous';
$orderOfTrials = $_SESSION['orderOfTrials'];
$trialNum = $_SESSION['trialNum'];

# condition number
// Get from URL parameter, else from session, else default to 1
// Ensure condnum is between 1 and 6
$condnum = $_GET["condnum"] ?? $_SESSION['condnum'] ?? 1;
$condnum = ($condnum < 1) ? 1 : $condnum;
$condnum = ($condnum > 6) ? 6 : $condnum;

// Define condition permutations
// Each condition number maps to a specific order of attributes
// as long as the condnum stays the same for a subject, 
//  the attribute order will stay the same across trials
$cond_perms = [
    1 => ["img", "price", "cons", "pop"],
    2 => ["img", "price", "pop", "cons"],
    3 => ["img", "cons", "price", "pop"],
    4 => ["img", "cons", "pop", "price"],
    5 => ["img", "pop", "price", "cons"],
    6 => ["img", "pop", "cons", "price"]
];

// get data from csv file for current trial
$csvPath = './data/trial.csv';
$csv = fopen(filename: $csvPath, mode: 'r');
$header = fgetcsv(stream: $csv, separator: ';'); // read header row

// Get the trial number we need from the randomized order
$fixedTrialNumber = $orderOfTrials[$trialNum - 1]; // -1 because array is 0-indexed

// Find the row with the matching trial number
$trialData = null;
while (($row = fgetcsv(stream: $csv, separator: ';')) !== false) {
    if ($row[0] == $fixedTrialNumber) { // Assumes trial number is in first column
        // Convert to associative array using header row
        $trialData = array_combine(keys: $header, values: $row);
        break;
    }
}
fclose(stream: $csv);

// Load JSON config and update with trial data
$jsonPath = './data/config_t1.json';
$jsonData = file_get_contents(filename: $jsonPath);
$jsonData = json_decode(json: $jsonData, associative: true);
// update opt name 
$jsonData['opt'][0]['label'] = $trialData['name_A'];
$jsonData['opt'][1]['label'] = $trialData['name_B'];
// update attribute values
$jsonData['cell'][1]['A']['txt'] = $trialData['price_A_str'];
$jsonData['cell'][1]['B']['txt'] = $trialData['price_B_str'];
$jsonData['cell'][2]['A']['txt'] = $trialData['cons_A_str'];
$jsonData['cell'][2]['B']['txt'] = $trialData['cons_B_str'];
$jsonData['cell'][3]['A']['txt'] = $trialData['pop_A_str'];
$jsonData['cell'][3]['B']['txt'] = $trialData['pop_B_str'];
// update opt order 
$opt_order = $trialData['opt_order_left'] == "A" ? ["A", "B"] : ["B", "A"];
$jsonData['optOrders'][0]['opt'] = $opt_order;
// update attribute order based on condnum
$jsonData['optOrders'][0]['attr'] = $cond_perms[$condnum];
// Save updated JSON to file again 
file_put_contents(
    filename: $jsonPath,
    data: json_encode(value: $jsonData, flags: JSON_PRETTY_PRINT)
);

// Define next page (intertrial or end of task)
// If trialNum is less then or equal the maximum number of trials, 
// then the next page should be the inter trial page.
// Else, the next page should proceed the experiment to the post trial stage.
$nextPage = $trialNum < 15 ? "intertrial.php" : "thanks.html";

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
        <input type=hidden name="condPermutation" value=<?php echo implode("_", $cond_perms[$condnum]); ?>>
        <input type="hidden" name="price_A" value="<?php echo $trialData['price_A']; ?>">
        <input type="hidden" name="price_B" value="<?php echo $trialData['price_B']; ?>">
        <input type="hidden" name="cons_A" value="<?php echo $trialData['cons_A']; ?>">
        <input type="hidden" name="cons_B" value="<?php echo $trialData['cons_B']; ?>">
        <input type="hidden" name="pop_A" value="<?php echo $trialData['pop_A']; ?>">
        <input type="hidden" name="pop_B" value="<?php echo $trialData['pop_B']; ?>">
        <input type="hidden" name="emission_A" value="<?php echo $trialData['emission_A']; ?>">
        <input type="hidden" name="emission_B" value="<?php echo $trialData['emission_B']; ?>">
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

            generateTrial("data/config_t1.json", "dynSet", o);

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