<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabulka</title>
   <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
    $pripojeni = new mysqli(
    "localhost",
    "root",
    "",
    "helloworld"
);
if (isset($_POST["name"]) and strlen($_POST["name"]) > 0) {

    $Name = $_POST["name"];
    
    if (strlen($Name) > 25) 
        {echo "<div class = error> Too long name </div>"; die;}

    $Description = null;
    $Deadline = null;
    $Priority = null;

    if (isset($_POST["description"])) {
        $Description = $_POST["description"];
        if (strlen($Description) > 250) 
           { echo "<div class = error> Too long description </div>"; die;}
    }
    else {$Description = "";};

    if (isset($_POST["deadline"])) {
        $Deadline = $_POST["deadline"];
    }
    else {echo "<div class = error> Wrong deadline formatting </div>"; die;};

    if (isset($_POST["priority"])) {
        $Priority = $_POST["priority"];        
        if ($Priority > 10 or $Priority < 1)
            {echo "<div class = error> Wrong priority </div>"; die;}
    }
    else {$Priority = 1;};

    $pripojeni->query("INSERT INTO tasks (name, description, deadline, priority) VALUES ('$Name', '$Description', '$Deadline','$Priority');");
}

$vysledek = $pripojeni->query("
SELECT * FROM tasks
");
    echo "<table>";
    echo "<tr> <th>name </th> <th> deadline </th> <th> priority </th> <th> description </th> </tr>";
    echo "</div>";
    while($radek = $vysledek->fetch_assoc()) {
    echo "<tr>";

    echo "<td>".$radek["name"]."</td>";

    echo "<td>".$radek["deadline"]."</td>";

    echo "<td>".$radek["priority"]."/10</td>";    

    echo "<td>".$radek["description"]."</td>";

    echo "</tr>";
};
    echo "</table>";

?>
</body>
</html>