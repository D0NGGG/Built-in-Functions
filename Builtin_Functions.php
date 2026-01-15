<?php
$caseString = "HOLY ANGEL UNIVERSITY";
$nameString = "Catacutan, Carlo J.";
$customString = "PHP is Bulldog and Flexible!";
$advancedString = "Learning PHP 8 is hard & productive!";
$csvString = "HTML,CSS,JavaScript,PHP,MySQL";

$data = [
  "Changing the Case of Characters" => [
    ["strtolower()", strtolower($caseString)],
    ["strtoupper()", strtoupper($caseString)],
    ["ucwords()", ucwords(strtolower($caseString))]
  ],

  "Counting Characters and Words" => [
    ["strlen()", strlen($nameString)],
    ["str_word_count()", str_word_count($nameString)]
  ],

  "Removing and Replacing Characters" => [
    ["ltrim()", ltrim($customString)],
    ["rtrim()", rtrim($customString)],
    ["trim()", trim($customString)],
    ["str_replace()", str_replace("Bulldog", "Maganda", $customString)],
    ["str_ireplace()", str_ireplace("php", "PHP", $customString)],
    ["str_repeat()", str_repeat("PHP ", 3)]
  ],

  "Other Built-in Functions" => [
    ["substr()", substr($advancedString, 0, 15)],
    ["strpos()", strpos($advancedString, "PHP")],
    ["str_contains()", str_contains($advancedString, "productive") ? "Yes" : "No"],
    ["str_starts_with()", str_starts_with($advancedString, "Learning") ? "Yes" : "No"],
    ["str_ends_with()", str_ends_with($advancedString, "!") ? "Yes" : "No"],
    ["htmlspecialchars()", htmlspecialchars($advancedString)],
    ["hash()", hash("sha256", $advancedString)],
    ["explode() / implode()", implode(" | ", explode(",", $csvString))],
    ["wordwrap()", nl2br(wordwrap($advancedString, 20))]
  ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>PHP Built-in Functions</title>

<style>
@import url("https://fonts.googleapis.com/css?family=Open+Sans:400,700");

:root {
  --blue: rgba(79,192,210,1);
  --green: rgba(82,210,154,1);
  --yellow: rgba(231,196,104,0.85);
  --dark-bg: rgba(0,0,0,0.9);
  --light-bg: rgba(255,255,255,0.08);
  --text: rgba(255,255,255,0.9);
}

body {
  margin: 0;
  background: var(--dark-bg);
  font-family: "Open Sans", sans-serif;
  color: var(--text);
}

header {
  background: rgba(255,255,255,0.05);
  padding: 20px 40px;
  border-bottom: 1px solid rgba(255,255,255,0.1);
}

header h2 {
  margin: 0;
  letter-spacing: 2px;
  color: var(--blue);
}

header p {
  margin: 5px 0 0;
  font-size: 13px;
  color: rgba(255,255,255,0.7);
}

.container {
  max-width: 1100px;
  margin: 40px auto;
  background: var(--light-bg);
  padding: 30px;
  border-radius: 10px;
  box-shadow: 0 15px 30px rgba(0,0,0,0.5);
  animation: fadeIn 0.6s ease-out forwards;
}

h1 {
  text-align: center;
  margin-bottom: 30px;
  letter-spacing: 2px;
  color: var(--green);
}

table {
  width: 100%;
  border-collapse: collapse;
}

th {
  background: rgba(255,255,255,0.12);
  padding: 15px;
  font-size: 13px;
  text-transform: uppercase;
  border-bottom: 1px solid rgba(255,255,255,0.2);
}

td {
  padding: 14px;
  border-bottom: 1px solid rgba(255,255,255,0.08);
  font-size: 14px;
}

tr {
  transition: 0.25s ease;
}

tr:hover {
  background: rgba(255,255,255,0.08);
  transform: scale(1.01);
}

td[rowspan] {
  font-weight: bold;
  color: var(--green);
}

td:nth-child(2) {
  color: var(--yellow);
  font-weight: 600;
}

td:nth-child(3) {
  font-family: monospace;
}

footer {
  text-align: center;
  padding: 20px;
  font-size: 12px;
  color: rgba(255,255,255,0.6);
  border-top: 1px solid rgba(255,255,255,0.1);
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
</head>

<body>

<header>
  <h2>PHP Built-in String Functions</h2>
  <p>Laboratory Activity</p>
</header>

<div class="container">
  <h1>Function Demonstration Table</h1>

  <table>
    <tr>
      <th>Category</th>
      <th>Function</th>
      <th>Output</th>
    </tr>

    <?php foreach ($data as $category => $functions): ?>
      <?php $rowspan = count($functions); ?>
      <?php foreach ($functions as $index => $func): ?>
        <tr>
          <?php if ($index === 0): ?>
            <td rowspan="<?= $rowspan ?>"><?= $category ?></td>
          <?php endif; ?>
          <td><?= $func[0] ?></td>
          <td><?= $func[1] ?></td>
        </tr>
      <?php endforeach; ?>
    <?php endforeach; ?>

  </table>
</div>

<footer>
  © <?= date("Y") ?> Carlo Catacutan | CYB201 | PHP Built-in Functions Activity
</footer>

</body>
</html>