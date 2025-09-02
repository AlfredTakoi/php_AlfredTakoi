<html>
  <head>
    <style>
      form {
        width: 300px;
        margin: auto;
        padding: 20px;
        border: 1px solid black;
      }
      table {
        width: 100%;
        margin-bottom: 20px;
      }
      table, td {
        border: none;
        padding: 0;
      }
    </style>
  </head>
  <body>
    <form action="soal2c.php" method="post">
      <table border="0" cellpadding="5" cellspacing="0" style="border-collapse: collapse;">
        <tbody>
          <tr>
            <td>Umur Anda</td>
            <td><input type="number" id="age" name="your_age" required></td>
          </tr>
        </tbody>
      </table>
      <input type="hidden" id="your_name" name="your_name" value="<?php echo $_POST['your_name']; ?>">
      <input type="submit" value="Submit">
    </form>
  </body>
</html>