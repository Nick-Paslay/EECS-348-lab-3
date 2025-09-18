<!DOCTYPE html>
<html>
<head>
  <title>Multiplication Table</title>
</head>
<body>
  <h2>Multiplication Table</h2>
  <form method="post">
    Enter table size: <input type="number" name="size" min="1" max="20">
    <input type="submit" value="Generate">
  </form>
  <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $n = $_POST["size"];
      echo "<table border='1' cellpadding='5'>";
      for ($i = 1; $i <= $n; $i++) {
        echo "<tr>";
        for ($j = 1; $j <= $n; $j++) {
          echo "<td>" . ($i * $j) . "</td>";
        }
        echo "</tr>";
      }
      echo "</table>";
    }
  ?>
</body>
</html>
