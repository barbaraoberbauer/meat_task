<?php
// 		save.php: saves MouselabWEB data in database
//
//       v 2.00 Nov 2017 
//
//     (c) 2003-2017 Martijn C. Willemsen and Eric J. Johnson 
//
//    This program is free software; you can redistribute it and/or modify
//    it under the terms of the GNU General Public License as published by
//    the Free Software Foundation; either version 2 of the License, or
//    (at your option) any later version.
//
//    This program is distributed in the hope that it will be useful,
//    but WITHOUT ANY WARRANTY; without even the implied warranty of
//    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
//    GNU General Public License for more details.
//
//    You should have received a copy of the GNU General Public License
//    along with this program; if not, write to the Free Software
//    Foundation, Inc., 59 Temple Place, Suite 330, Boston, MA  02111-1307  USA

// include database connection and start session
include('mlwebdb.inc.php'); // contains mysqli $link and table name $table
session_start();

// Initialize all expected variables with defaults
$expname = $subject = $condvar = $condPermutation = $rating_A = $rating_B = "";
$opt_order_left = $optionOrder = $attributeOrder = $choice = $correctChoice = "";
$procdata = $nextURL = "";
$addvar = $adddata = "";
$session = $condnum = $trial = $fixedTrialNum = $price_A = $price_B = "";
$cons_A = $cons_B = $pop_A = $pop_B = "";
$emission_A = $emission_B = "";

// Loop through POSTed variables
foreach ($_POST as $key => $value) { 
    switch ($key) {
        case "expname":        $expname = $value; break;
        case "subject":        $subject = $value; break;
        case "condnum":        $condnum = $value; break;
	    case "condvar":	       $condvar = $value; break;
        case "session":        $session = $value; break;
        case "trial":          $trial = $value; break;
        case "fixedTrialNum":  $fixedTrialNum = $value; break;
        case "condPermutation":$condPermutation = $value; break;
        case "price_A":        $price_A = $value; break;
        case "price_B":        $price_B = $value; break;
        case "cons_A":         $cons_A = $value; break;
        case "cons_B":         $cons_B = $value; break;
        case "pop_A":          $pop_A = $value; break;
        case "pop_B":          $pop_B = $value; break;
        case "emission_A":     $emission_A = $value; break;
        case "emission_B":     $emission_B = $value; break;
        case "rating_A":       $rating_A = $value; break;
        case "rating_B":       $rating_B = $value; break;
        case "opt_order_left": $opt_order_left = $value; break;
        case "optionOrder":    $optionOrder = $value; break;
        case "attributeOrder": $attributeOrder = $value; break;
        case "choice":         $choice = $value; break;
        case "correctChoice":  $correctChoice = $value; break;
        case "procdata":       $procdata = $value; break;
        case "nextURL":        $nextURL = $value; break;
        case "to_email":       break; // ignore
        default:
            $addvar  .= mysqli_real_escape_string($link, $key) . ";";
            $adddata .= "\"" . mysqli_real_escape_string($link, $value) . "\";";
    }
}

// Ensure numeric variables are valid or NULL
$session       = ($session !== "") ? intval($session) : "NULL";
$condnum       = ($condnum !== "") ? intval($condnum) : "NULL";
$trial         = ($trial !== "") ? intval($trial) : "NULL";
$fixedTrialNum = ($fixedTrialNum !== "") ? intval($fixedTrialNum) : "NULL";
$price_A       = ($price_A !== "") ? intval($price_A) : "NULL";
$price_B       = ($price_B !== "") ? intval($price_B) : "NULL";
$cons_A        = ($cons_A !== "") ? intval($cons_A) : "NULL";
$cons_B        = ($cons_B !== "") ? intval($cons_B) : "NULL";
$pop_A         = ($pop_A !== "") ? intval($pop_A) : "NULL";
$pop_B         = ($pop_B !== "") ? intval($pop_B) : "NULL";
$emission_A    = ($emission_A !== "") ? intval($emission_A) : "NULL";
$emission_B    = ($emission_B !== "") ? intval($emission_B) : "NULL";

// Escape all string variables
$expname         = mysqli_real_escape_string($link, $expname);
$subject         = mysqli_real_escape_string($link, $subject);
$condvar	 = mysqli_real_escape_string($link, $condvar);
$condPermutation = mysqli_real_escape_string($link, $condPermutation);
$rating_A        = mysqli_real_escape_string($link, $rating_A);
$rating_B        = mysqli_real_escape_string($link, $rating_B);
$opt_order_left  = mysqli_real_escape_string($link, $opt_order_left);
$optionOrder     = mysqli_real_escape_string($link, $optionOrder);
$attributeOrder  = mysqli_real_escape_string($link, $attributeOrder);
$choice          = mysqli_real_escape_string($link, $choice);
$correctChoice   = mysqli_real_escape_string($link, $correctChoice);
$procdata        = mysqli_real_escape_string($link, $procdata);
$addvar          = mysqli_real_escape_string($link, $addvar);
$adddata         = mysqli_real_escape_string($link, $adddata);

// Capture participant's IP
$ipstr = $_SERVER['REMOTE_ADDR'];

// Build INSERT query
$sqlquery = "INSERT INTO $table
    (expname, subject, session, ip, condnum, condvar, trial, fixedTrialNum, condPermutation,
     price_A, price_B, cons_A, cons_B, pop_A, pop_B, emission_A, emission_B,
     rating_A, rating_B, opt_order_left, optionOrder, attributeOrder, choice, correctChoice, submitted, procdata, addvar, adddata)
VALUES
    ('$expname', '$subject', $session, '$ipstr', $condnum, '$condvar', $trial, $fixedTrialNum, '$condPermutation',
     $price_A, $price_B, $cons_A, $cons_B, $pop_A, $pop_B, $emission_A, $emission_B,
     '$rating_A', '$rating_B', '$opt_order_left', '$optionOrder', '$attributeOrder', '$choice', '$correctChoice', NOW(), '$procdata', '$addvar', '$adddata')";

// Execute query
$result = mysqli_query($link, $sqlquery) or die("Insert failed: " . mysqli_error($link));
mysqli_close($link);

// Update session variables
$_SESSION['subject'] = $subject;
$_SESSION['condnum'] = $condnum;

// Redirect to next page
if ($nextURL === "" || $nextURL === null) {
    $nextURL = "intertrial.php";
}

// If next page is set after confirm (for practice trials, based on correct answer)
if ($nextURL === "setAfterConfirm") {
    if ($choice === $correctChoice) {
        $nextURL = "intertrialPracticeFeedbackPositive.php";
    } else {
        $nextURL = "intertrialPracticeFeedbackNegative.php";
    }
}

// If nextURL is an absolute URL (e.g., Prolific), redirect directly
if (preg_match('/^https?:\/\//i', $nextURL)) {
    header("Location: $nextURL");
} else {
    // Otherwise treat it as a local relative path
    $host = $_SERVER['HTTP_HOST'];
    $uri  = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
    header("Location: http://$host$uri/$nextURL");
}

exit;

?>