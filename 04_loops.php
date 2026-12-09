<?php

echo "<h2>2.1 Arrayer</h2>";

$frukter = ["äpple", "banan", "päron"];
echo "Indexerad: " . $frukter[1] . "<br>";

$person = [
    "name" => "Sigge",
    "age" => 18,
    "city" => "Göteborg"
];
echo "Associativ: " . $person["name"] . "<br>";


echo "<h2>2.2 foreach</h2>";
foreach ($person as $key => $value) {
    echo "$key: $value <br>";
}



$elever = [
    ["name" => "Anna", "age" => 17],
    ["name" => "Alex", "age" => 18],
    ["name" => "Clara", "age" => 17],
    ["name" => "David", "age" => 19],
    ["name" => "Elin", "age" => 18]
];

echo "<h2>2.3 Elever med foreach</h2>";
echo "<ul>";
foreach ($elever as $elev) {
    echo "<li>" . $elev["name"] . ", " . $elev["age"] . " år</li>";
}
echo "</ul>";


echo "<h2>2.3 Elever med for</h2>";
echo "<ul>";
for ($i = 0; $i < count($elever); $i++) {
    echo "<li>" . $elever[$i]["name"] . ", " . $elever[$i]["age"] . " år</li>";
}
echo "</ul>";



$students = [
    [
        "name" => "Stina",
        "age" => 18,
        "courses" => [
            "programming" => "A",
            "webdevelopment" => "C"
        ]
    ],
    [
        "name" => "Pelle",
        "age" => 17,
        "courses" => [
            "programming" => "B",
            "webdevelopment" => "A"
        ]
    ]
];

echo "<h2>2.4 Betyg</h2>";
echo "Stinas betyg i programmering: " . $students[0]["courses"]["programming"];
?>

<table border="1">
    <tr>
        <th>Namn</th>
        <th>Kurs</th>
        <th>Betyg</th>
    </tr>
    <?php foreach ($students as $student): ?>
        <tr>
            <td><?= $student["name"] ?></td>
            <td>webdevelopment</td>
            <td><?= $student["courses"]["webdevelopment"] ?></td>
        </tr>
    <?php endforeach; ?>
</table>