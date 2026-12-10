<?php

// 1. Boucle for
echo "<h3>1. Boucle for</h3>";

for ($i = 1; $i <= 5; $i++) {
    echo $i . "<br>";
}

// 2. Boucle while
echo "<h3>2. Boucle while</h3>";

$i = 1;

while ($i <= 5) {
    echo $i . "<br>";
    $i++;
}

// 3. Boucle do...while
echo "<h3>3. Boucle do...while</h3>";

$i = 1;

do {
    echo $i . "<br>";
    $i++;
} while ($i <= 5);


// 4. Boucle foreach avec les valeurs
echo "<h3>4. Boucle foreach (valeurs)</h3>";

$notes = [12, 15, 18];

foreach ($notes as $note) {
    echo $note . "<br>";
}


// 5. Boucle foreach avec les clés et les valeurs
echo "<h3>5. Boucle foreach (clé => valeur)</h3>";

$etudiant = [
    "nom" => "Sara",
    "age" => 20,
    "filiere" => "Informatique"
];

foreach ($etudiant as $key => $value) {
    echo $key . " : " . $value . "<br>";
}

?>