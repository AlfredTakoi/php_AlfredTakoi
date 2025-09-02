<?php
  include("connection.php");
?>

<html>
  <head>
    <style>
      body {
        font-family: sans-serif;
      }
      .wrapper {
        width: 300px;
        padding: 20px;
        border: 1px solid black;
        margin-top: 20px;
      }
      button {
        margin-top: 20px;
        padding: 5px 20px;
        margin-left: 7px;
      }

      form {
        margin-bottom: 0;
      }
    </style>
  </head>
  <body>
    <table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse'>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Hobi</th>
      </tr>
      <?php
        $where = [];
    
        if (!empty($_GET['nama'])) {
            $nama = mysqli_real_escape_string($conn, $_GET['nama']);
            $where[] = "nama LIKE '%$nama%'";
        }
    
        if (!empty($_GET['alamat'])) {
            $alamat = mysqli_real_escape_string($conn, $_GET['alamat']);
            $where[] = "alamat LIKE '%$alamat%'";
        }
    
        if (!empty($_GET['hobi'])) {
            $alamat = mysqli_real_escape_string($conn, $_GET['hobi']);
            $where[] = "hobi LIKE '%$alamat%'";
        }
    
        $sql = "SELECT * FROM person 
                LEFT JOIN hobi ON person.id = hobi.person_id";
    
        if (!empty($where)) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }

        $sql .= " LIMIT 10";
    
        $result = mysqli_query($conn, $sql);
        $no = 1;
        while ($row = mysqli_fetch_array($result)) {
      ?>
        <tr>
          <td><?php echo $no++; ?></td>
          <td><?php echo $row['nama'] ?? "-"; ?></td>
          <td><?php echo $row['alamat'] ?? "-"; ?></td>
          <td><?php echo $row['hobi'] ?? "-"; ?></td>
        </tr>
      <?php } ?>
    </table>

    <div class="wrapper">
      <form action="soal3a.php" method="GET">
        <table border="0" cellpadding="5" cellspacing="0" style="border-collapse: collapse;">
          <tbody>
            <tr>
              <td>Nama</td>
              <td><input type="search" id="name" name="nama" value="<?= $_GET['nama'] ?? "" ?>"></td>
            </tr>
            <tr>
              <td>Alamat</td>
              <td><input type="search" id="age" name="alamat" value="<?= $_GET['alamat'] ?? "" ?>"></td>
            </tr>
             <tr>
              <td>Hobi</td>
              <td><input type="search" id="hobby" name="hobi" value="<?= $_GET['hobi'] ?? "" ?>"></td>
            </tr>
          </tbody>
        </table>
        <button type="submit">Cari</button>
      </form>
    </div>
  </body>
</html>
