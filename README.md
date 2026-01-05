# read me

## URL Parameters

`?subject=test12&condnum=3&condvar=rating&permnum=4`

## Experiment variables

Add variables to the URL to pass them to the experiment.  
`http://[domain]/[folder]/[file].php?subject=[subjname]&condnum=[condition number]` etc  

> The filename is not necessary in this case,
because `index.php` is called by default.

The following variables are recommended to set in the URL.  
If not set, default, random or previously existing session values
will be used.

- `subject`: Name or ID of subject
  - if no url-parameter available, takes session variable if previously set
  - defaults to: anonymous
- `condnum`: Number of the condition
  - Conditions:
    1. control
    2. replacement
    3. addition
  - if no url-parameter available, takes session variable if previously set
  - defaults to: 1
- `condvar`: Variable for attribute translation
  - only necessary if condnum is 2 or 3
    - otherwise no impact if condnum is 1
    - sets whether translation variable is 'rating' or 'emission'
  - if no url-parameter available, takes session variable if previously set
  - if no url or session variable present, defaults to randomly one of both values
- `permnum`: A number to set one of the possible attribute permutations
  - if no url-parameter available, takes session variable if previously set
  - if no url or session variable present, defaults to randomly one value

The following variables can not be set in the URL.  
They are only used inside the sessions.

- `timePoint`: 1 for first session and 2 for second session
- `trialNum`: The number of the current trial 1-15 (two times, for session 1 and 2)
- `orderOfTrials`: Random permutation of [1...15] to select CSV data

> All variables are only set in the file index.php.  
> After that, URL-parameters are ignored and session variables are used.
>
> This could mean, that the participant could change url-parameters
> before or while on index.php.

## mouselabWEB20

This project is based on the development version of
[MouselabWEB 2.0](https://github.com/MCWillemsen/mouselabWEB20/).

It  seems to be a functioning beta version.

The main difference to MouselabWeb v1 is that it uses
a JSON configuration file,
instead of cryptic HTML syntax.
A demo if provided
[here](https://mlweb2.mouselabweb.org/demo/tv.php?subject=test&condnum=0).

## Prerequisites

The experiment requires a webserver (local or remote)
with `PHP` and a `MySQL` database.

### Install XAMPP

- for a local webserver install [XAMPP](https://www.apachefriends.org/)
and start Apache and MySQL
- place this folder inside the localhost folder of XAMPP,
for example under Windows it could be: `C:\Program Files\xampp\htdocs\`
- open the application in the browser, under eg.:
`http://localhost/this_folder/`
- the file `index.php` is opened automatically

### Create a database

1. Go to <http://localhost/phpmyadmin> and create a database; name it MouselabWEB
for example.
2. Open `mlwebdb.inc.php` in a text editor and change the values there in the appropriate ones.
(This file contains the database information and is used by all other php-files to
access the database (for example, the save script uses it, but the datalyser also uses it). In most cases—xampp default settings have no password on the database, which might be a security issue on your local network)
\- the values will be:  
$DBhost = "localhost";  
$DBuser = "root";  
$DBpass = "";  
$DBName = "MouselabWEB";  
$table = "mlweb";  
The last line assigns a name for the table with your experiment data within the
database. You could set this to any value you like.
3. Run `create_table.php` on the server to create a table in the database
based on the settings in `mlwebdb.inc.php`.
This would for example be <http://localhost/this_folder/create_table.php>.
This script creates a table named in line: `$table = "mlweb";`.
You could use differently named tables within the same database for different sets
of experiments
(which would have different subfolders, each with their own mlwebdb.inc.php)
4. Once the table is created you are set. Any mouselabweb php file you generate with
the Designer can be copied to the current experiment folder and will automatically
save the data into the database in the table you just created.

#### Database troubleshooting

- check for correct values in `mlwebdb.inc.php`
- check if database is created and exists
- while development, previously existing databeses can cause problems;
the easiest fix is to delete the DB and create a new one
  - BUT THIS WILL ALSO DELETE ALL DATA IN THE OLD DB
  1. open phpMyAdmin in your browser (usually <http://localhost/phpmyadmin>)
  2. find the correct DB
  3. click `Drop` or `Delete` to remove it completely
  4. run `create_table.php` to create a new database
- alternatively if you know the error and don't want to delete the old DB,
you can update it manually

### Online prerequisites

- set database values and passwords accordingly
- change Datalyser password to ensure data protection
- a webserver with access to run PHP scripts
- a mysql-database with password in which you can create the mlweb table
(using the create_table.php script).
- a subdirectory called tmp with read/write access for all users.
You might have to set these priorities yourself using an FTP program
(chmod 777 on the tmp folder).
This is needed for the datalyser.
