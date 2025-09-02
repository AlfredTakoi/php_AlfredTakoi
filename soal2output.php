

<html>
  <head>
    <style>
      .wrapper {
        width: 300px;
        margin: auto;
        padding: 20px;
        border: 1px solid black;
      }
    </style>
  </head>
  <body>
    <div class="wrapper">
      Nama: <?php echo $_POST["your_name"]; ?><br>
      Umur: <?php echo $_POST["your_age"]; ?><br>
      Hobi: <?php echo $_POST["your_hobby"]; ?>
    </div>
  </body>
</html>
