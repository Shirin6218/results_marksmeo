<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>SSC Marks Memo</title>
  <style>
    .head {
      background-color: grey;

    }

    th,
    td {
      border: none;
      text-align: left;
      padding: 8px 10px;
    }

    .di {
      text-align: center;
    }

    .st {
      background-color: #E4B1AB;
    }

    .cl {
      background-color: #FDE1DE;
    }

    .wi {
      width: 50%;
    }

    .f {
      font-size: 24px;
    }

    .te {
      font-size: 20px;
    }

    .bt {
      border-radius: 10px;
      width: 80%;
      height: 40%;
      font-size: 16px;
      background-color: #FEF0EF;
    }

    .bt:hover {
      background-color: #E887D4;
    }
  </style>
</head>

<body>
  <?php
  $servername = "localhost";
$username = "root";      
$password = "1234";          
$database = "school";    
$conn = new mysqli($servername, $username, $password, $database);
  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }
  $name = $_POST['Student_name'];
  $Father_name = $_POST['Father_name'];
  $mothers_name = $_POST['mothers_name'];
  $hall_ticket = $_POST['hall_ticket'];
  $DOB = $_POST['birth'];
  $School_name = $_POST['school_name'];
  $eng = $_POST['english'];
  $tel = $_POST['telugu'];
  $sci = $_POST['science'];
  $maths = $_POST['maths'];
  $social = $_POST['social'];

  $total_marks = $eng + $tel + $sci + $maths + $social;
  if (!empty($hall_ticket) && !empty($name) && !empty($Father_name) && !empty($mothers_name) && !empty($DOB) && !empty($School_name) && !empty($eng) && !empty($tel) && !empty($sci) && !empty($maths) && !empty($social)) {
    $sql = "INSERT INTO student_data (Student_name,	Father_name,	mothers_name,	Date_of_birth	,School_name,	hallticket_number,	English_marks,	Telugu_marks,	Science_marks,	Maths_marks,	Socail_marks,	Total_marks)	
        VALUES ( '$name','$Father_name','$mothers_name','$DOB','$School_name','$hall_ticket',  $eng,  $tel, $sci, $maths, $social,$total_marks)";
  }

  if ($conn->query($sql) === TRUE) {
  } else
    echo "Error: " . $conn->error;

  $sql = "SELECT hallticket_number	,Student_name,total_marks FROM student_data";
  $result = $conn->query($sql);
  if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo "<div ><table border=1 class='cl wi'><tr class='st f'><td class='te'>hallticket number</td><td>student name</td><td>total marks</td></tr></div>"
      ?>
    <?php
    foreach ($result as $row) {
      ?>

      <tr>
        <td><?php echo $row["hallticket_number"] ?></td>
        <td><?php echo $row["Student_name"] ?></td>
        <td><?php echo $row["total_marks"] ?> </td>
        <form action="marks_memo.php" method="GET" target="_blank">
          <td><input type="hidden" name="hall_ticket" value="<?= $ht ?>"></td>
          <td><button type="submit">Get Full Certificate</button></td>
        </form>
        <!-- <td> <button type="submit" class="bt"< ahref=""></ahref>>Get to data</button></td> -->
      </tr>

      <?php
    }
    ?>
    <?php
  } else {
    echo "No record ";
  }
  ?>
  <?php

  $conn->close();

  ?>

  </div>
</body>

</html>