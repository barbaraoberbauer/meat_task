
# read me

## Prerequisites

The experiment requires a webserver (local or remote)
with `PHP` and a `MySQL` database.

### Install XAMPP

- for a local webserver install [XAMPP](https://www.apachefriends.org/)
and start Apache and MySQL
- place this folder inside the localhost folder of XAMPP,
for example under Windows it could be: `C:\Program Files\xampp\htdocs\`
- open the application in the browser, under eg.:
`http://localhost/mlwebphp_100c_barb/startPage.php`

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
This would for example be <http://localhost/mlwebphp_100c_barb/create_table.php>.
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

### Installation

_Below is an example of how you can instruct your audience on installing and setting up your app. This template doesn't rely on any external dependencies or services._

1. Get a free API Key at [https://example.com](https://example.com)
2. Clone the repo

   ```sh
   git clone https://github.com/github_username/repo_name.git
   ```

3. Install NPM packages

   ```sh
   npm install
   ```

4. Enter your API in `config.js`

   ```js
   const API_KEY = 'ENTER YOUR API';
   ```

5. Change git remote url to avoid accidental pushes to base project

   ```sh
   git remote set-url origin github_username/repo_name
   git remote -v # confirm the changes
   ```

<!-- ACKNOWLEDGMENTS -->
## Acknowledgments

- [Choose an Open Source License](https://choosealicense.com)
- [GitHub Emoji Cheat Sheet](https://www.webpagefx.com/tools/emoji-cheat-sheet)
