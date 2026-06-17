<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form method = "POST" action = "tabulka.php">
<label> Zadej název úkolu: (max 25 charakterů)</label>
<input type = "text" name = "name">
<br>

<label> Zadej popis úkolu: (max 250 charakterů)</label>
<input type = "text" name = "description">
<br>

<label> Zadej termín úkolu: (formát: rok/měsíc/den)</label>
<input type = "text" name = "deadline">
<br>

<label> Zadej prioritu úkolu: (nejmenší 1 - 10 největší)</label>
<input type = "number" name = "priority">
<br>

<button> Odeslat </button>

<form method = "POST" action = "prioritysorted.php">
    <button> Open table, Sort by priority </button>
</form>

<form method = "POST" action = "datesorted.php">
    <button> Open table, Sort by date </button>
</form>

</body>
</html>
