<?php
require 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $player_name = $_POST["player_name"];
    $age = $_POST["age"];
    $city_id = $_POST["city_id"];

    $sql = "INSERT INTO exam_players ('player_name, age , city_id')
            VALUES (?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$player_name, $age, $city_id]);

    header("Location: index.php");
    exit;
}

?>

<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Players</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Players</h1>

    <form action="" method="POST">

        <label for="player_name">player Name:</label>
        <input type="text" id="player Name" name="player Name" required>

        <label for="age">age </label>
        <input type="number" id="age" name="age" step="0.01" required>

        <label for="city_id">city_id </label>
        <input type="number" id="city_id" name="city_id"step="0,1,2,3,4,5" required>

        <input type="submit" value="new player">

    </form>
    <!DOCTYPE html>
<html>
<head>
<style>
table {
  font-family: arial, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

td, th {
  border: 1px solid #dddddd;
  text-align: left;
  padding: 8px;
}

tr:nth-child(even) {
  background-color: #dddddd;
}
</style>
</head>
<body>

<table>
  <tr>
    <th>player_name</th>
    <th>age</th>
    <th>city_name</th>
  </tr>
  <tr>
    <td>Martina Tiwari</td>
    <td>19</td>
    <td>Kathmandu</td>
  </tr>
  <tr>
    <td>Simran Kc</td>
    <td>20</td>
    <td>Pokhara</td>
  </tr>
  <tr>
    <td>Niruta Bhandari</td>
    <td>22</td>
    <td>Chitwan</td>
  </tr>
  <tr>
    <td>Sara Bhandari</td>
    <td>24</td>
    <td>Dharan</td>
  </tr>
  <tr>
    <td>Rihanna Tuladar</td>
    <td>27</td>
    <td>Butwal</td>
  </tr>
</table>

</body>
</html>


