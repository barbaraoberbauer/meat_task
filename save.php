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
include('mlwebdb.inc.php'); // contains MySCL connectin ($link) and database table name ($table)
session_start(); // access to $_SESSION[...]

$expname = "";
$subject = "";
$condnum = "";
$trial = "";
$choice = "";
$procdata = ""; // will hold the trial-by-trial CSV data
$nextURL = "";
$addvar = ""; // store extra form fields not explicitly handled
$adddata = "";

foreach ($_POST as $key => $value) { 
     switch ($key) {
			case "expname":
				$expname = $value;
				break;
			case "subject":
				$subject = $value;
				break;
			case "condnum":
				$condnum= $value;
				break;
			case "trial":          // <<< ADD THIS
            			$trial = $value;
            			break;
			case "choice":
				$choice= $value;
				break;
			case "procdata":
				$procdata= mysqli_real_escape_string($link,$value);
				break;
			case "nextURL":
				$nextURL= $value;
				break;
			case "to_email":
				// ignore emailaddress 
				break;
			default:
			$addvar .= mysqli_real_escape_string($link,$key).";";
			$adddata .= "\"".mysqli_real_escape_string($link,$value)."\";" ; 
			}	
    }

// REMOVE LATER
// if trial is not set, set it to 1
// this way, there is always a trial variable to record and the experiment won't break
if (!isset($trial) || $trial === "") {
    $trial = 1; // default to 1 if not set
}

// capture participant's IP	
$ipstr = $_SERVER['REMOTE_ADDR'];

// determine new row ID -> caution: only fine for low traffic, could cause collisions if many people submit at the same exact time
$sqlquery = "select MAX(id) from $table";
$result = mysqli_query($link, $sqlquery);

$id = mysqli_fetch_array($result)[0];
if (is_null($id)) $id=0; else $id++; 

// insert data into the database
$sqlquery = "INSERT INTO $table (id, expname, subject, ip, condnum, trial, choice, submitted, procdata, addvar, adddata) VALUES ($id,'$expname','$subject','$ipstr',$condnum,$trial, '$choice',NOW(),'$procdata', '$addvar', '$adddata')";
$result = mysqli_query($link, $sqlquery);
mysqli_close($link); // saves resources

// overrule session variable with form output
if ($_SESSION['subject']!=$subject) {$_SESSION['subject']=$subject;}
if ($_SESSION['condnum']!=$condnum) {$_SESSION['condnum']=$condnum;}

/* Redirect to a different page in the current directory that was requested */
$host  = $_SERVER['HTTP_HOST'];
$uri   = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
header("Location: http://$host$uri/$nextURL");
exit;
?>