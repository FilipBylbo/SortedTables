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
$vysledek = $pripojeni->query("
    SELECT * FROM tasks SORT BY priority DESC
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