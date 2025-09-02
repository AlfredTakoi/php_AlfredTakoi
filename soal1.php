<?php

  $jml = 5;
  if (isset($_GET['jml'])) {
    $jml = $_GET['jml'];
  }

  echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse:'>\n";
  for ($a = $jml; $a > 0; $a--) { 
    echo "<tr>\n";
    $rowTotal = 0;
    for ($b = $a; $b > 0; $b--) {
      $rowTotal += $b;
    }
    echo "<tr><td colspan='".$jml."'>Total: $rowTotal</td></tr>\n";
    for ($b = $a; $b > 0; $b--) { 
      echo "<td>$b</td>\n";
    }
    echo "</tr>\n";
  }
  echo "</table>\n";
?>