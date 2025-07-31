<?php
// Displays errors if occurred
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// DB setup
$servername = "localhost";
$username = "root";
$password = "";

// Statement to create the database if does not exist
$sql = "CREATE DATABASE IF NOT EXISTS assignment8";

// Establish connection to the server on MYSQL
$connection = new mysqli($servername, $username, $password);

// DB creation error/confirmation
if($connection->query($sql) === TRUE){
    echo "Database created successfully";
} else {
    echo "Error creating the database: " . $connection->error;
}

// DB selection
mysqli_select_db($connection, 'assignment8');

// Table creation 
$table = "
CREATE TABLE IF NOT EXISTS Items (
ID INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
NAME VARCHAR(40),
TYPE VARCHAR(40),
MAKE VARCHAR(40),
MODEL VARCHAR(40),
BRAND VARCHAR(40)
)";
// Checks if the table was created successfully
if(!$connection->query($table)){
    die("Error creating the table: " . $connection->error);
}

// CSV and data insertion
$filename = "input.csv";

// Checks if the csv exists
if(!file_exists($filename)){
    echo "<p>Error: File 'input.csv' not found.</p>";
}

// Opens the file for reading
if(($file = fopen($filename, "r")) !== false){
    echo "<table border='1' cellpadding='10'>";

    //Reads and displays the header row from the csv file
    if (($header = fgetcsv($file)) !== false){
        echo "<tr>";
        foreach ($header as $col){
            echo "<th>" . htmlspecialchars($col) . "</th>";
        }
        echo "</tr>";
    }

    // Reads each data row, displays in table and insert it into the db
    while(($data = fgetcsv($file)) !== false){

        //displays the logic is the output data as HTML table row
        echo "<tr>";
        foreach($data as $cell){
            echo "<td>" . htmlspecialchars($cell) . "</td>";
        }
        echo "</tr>";

        // Data insertion: insert row into Items table using prepared statement
        $stmt = $connection->prepare("INSERT INTO Items (Name, Type, Make, Model, Brand) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $data[0], $data[1], $data[2], $data[3], $data[4]);
        $stmt->execute();
        $stmt->close();
    }
    // Close the cvs file
    fclose($file);
    echo "</table>";
} else {
    //Displays error if file could not be opened
    echo "<p>Error: Could not open the file.</p>";
}
//Closes the DB connection
$connection->close();


?>