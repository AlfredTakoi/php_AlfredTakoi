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
    <form action="soal2b.php" method="post">
      <table border="0" cellpadding="5" cellspacing="0" style="border-collapse: collapse;">
        <tbody>
          <tr>
            <td>Nama Anda</td>
            <td><input type="text" id="name" name="your_name" required></td>
          </tr>
        </tbody>
      </table>
      <input type="submit" value="Submit">
    </form>
  </body>
</html>