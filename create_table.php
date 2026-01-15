<?php 
// 		create_table.php create a mouselabWEB table 
//
//       v 2.00, Nov 2017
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

include('mlwebdb.inc.php');

// Create a table with AUTO_INCREMENT (automatically increments id and prevents data loss under
// heavy traffic)

$sqlquery = "CREATE TABLE IF NOT EXISTS $table (
	id INT NOT NULL AUTO_INCREMENT, 
	expname VARCHAR(50), 
	subject VARCHAR(50),
	session INTEGER, 
	ip varchar(30), 
	condnum INTEGER,
	condvar VARCHAR(20), 
	trial INTEGER,
	fixedTrialNum INTEGER,
	condPermutation VARCHAR(50),
	price_A INTEGER,
	price_B INTEGER,
	cons_A INTEGER,
	cons_B INTEGER,
	pop_A INTEGER,
	pop_B INTEGER,
	emission_A INTEGER,
	emission_B INTEGER,
	rating_A VARCHAR(10),
	rating_B VARCHAR(10),
	opt_order_left VARCHAR(2),
	optionOrder VARCHAR(20),
	attributeOrder VARCHAR(30),
	choice VARCHAR(50),
    correctChoice VARCHAR(50),
	submitted DATETIME, 
	procdata TEXT, 
	addvar TEXT, 
	adddata TEXT,
	PRIMARY KEY (id)
)";

$result=mysqli_query($link,$sqlquery) or die("Invalid Query : ".mysqli_error($link));
 
echo('Table created');
mysqli_close($link);
?>
