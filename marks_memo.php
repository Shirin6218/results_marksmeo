<!DOCTYPE html>
<html lang="en">

<head>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&display=swap" rel="stylesheet">

  <title>SSC Marks Memo</title>
  <style>
    body {
      font-family: 'Arial', sans-serif;
      background: rgb(247, 228, 228);
      padding: 20px;
    }

    .certificate {
      background-color: rgb(235, 224, 224);
      padding: 20px;
      border: 5px doublergb(231, 9, 176);
      max-width: 700px;
      margin: auto;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
      outline-style: ridge;
    }

    .header {
      text-align: center;
      border-bottom: 2px solidrgb(94, 144, 194);
      padding-bottom: 10px;
      font-family: 'Cinzel', serif;
      text-transform: uppercase;

    }

    .header h1 {
      margin: 0;
      color: rgb(185, 36, 16);
      font-size: 24px;
    }

    .header h2 {
      margin: 0;
      font-size: 18px;
      color: #333;
    }

    .details,
    .marks-table {
      margin-bottom: 15px;
      margin-top: -21px;
      width: 100%;
      background-color: rgb(161, 226, 191);
    }

    .wi {
      width: 100%;
    }

    .details td {
      padding: 5px;
      font-size: 16px;
      /* background-color:rgb(161, 226, 191); */
    }

    .marks-table {
      border-collapse: collapse;
    }

    .marks-table th,
    .marks-table td {
      border: 3px solid #333;
      padding: 8px;
      text-align: center;
      font-size: 14px;
    }

    .FO {
      font-family: "Trirong", serif;
      /* background-color:rgb(161, 226, 191); */

    }

    .im {
      height: 120px;
      /* padding-right:50px; */
      width=180px;
    }

    .qr {
      padding-right: 40%;
      height: 100px;
      width=120px;
      margin-top: 5px;
    }

    .li {
      border-width: solid5px;
    }

    .ph {
      width: 110px;
      height: 110px;
      border: 2px solid black;
      float: right;
      text-align: center;
      font-size: 12px;
      color: gray;
      margin-left: 160px;
    }

    .ss {
      font-family: 'Arial Black', 'Impact', sans-serif;
      font-weight: 200;
      font-size: 23px;
      text-align: center;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: rgb(236, 103, 14);
    }

    .mr {
      color: rgb(150, 62, 4);
      font-size: 25px;

    }

    .sub {
      color: rgb(87, 15, 5);
      font-size: 16px;
    }

    .no {
      background-color: rgb(161, 226, 191);
      width: 100%;
      margin-top: 5px;
      height: 10px;
    }
    .co{
      padding-right: 70%;
      height: 100px;
      width=120px;
      margin-top: -20px;
    }
  </style>
</head>

<body>

  <form method="POST" style="text-align: center; margin-bottom: 20px;">
    <input type="text" name="hallticket_number" placeholder="Enter Hall Ticket Number" required>
    <button type="submit">Search</button>
  </form>

  <?php
  $servername = "localhost";
  $username = "root";
  $password = "1234";
  $database = "school";

  $conn = mysqli_connect($servername, $username, $password, $database);
  if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
  }

  $student = null;
  if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['hallticket_number'])) {
    $hallticket = $_POST['hallticket_number'];
    $stmt = $conn->prepare("SELECT * FROM student_data WHERE hallticket_number = ?");
    $stmt->bind_param("s", $hallticket);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
      $student = $result->fetch_assoc();
    } else {
      echo "<p style='color:red; text-align: center;'>No record found for Hall Ticket Number: $hallticket</p>";
    }
  }

  if ($student):
    ?>
    <p style="text-align: center;"><strong>Hall Ticket Searched:</strong> <?= htmlspecialchars($hallticket) ?></p>
    <div class="br">
      <div class="certificate">
        <div class="header ">
          <div>
            <h1>Board of Secondary Education</h1>
            <h2>Andhra Pradesh</h2>
            <h2 style="padding-right:80%; color:black;"><a style="font-size:23px;">S</a>s 486216</h2>
            <div style="display:flex; padding:5px;">
              <div><img src="./QR code.jpg" class="qr"></div>
              <div style="margin-left:200px;"><img src="./sscicon.jpg" class="im"></div>
              <div class="ph">photo</div>
            </div>

            <p style="margin-top:-10px; "><b class="ss">SECONDARY SCHOOL CERTIFICATE </b></p>
            <p style="margin-top:-20px;, line-size:10px; "><b class="li">
                <div style="padding:1px; font-size:20px;">
                  <p style="margin-bottom:-15px;">REGULAR PC/23/22012/0486216/J4</p>
                </div>
                _________________________________________________________________________________________
              </b></p>
          </div>
        </div>

        <table class="details">

          <tr class="FO">
            <td class="mr"><b>Student Name:</b></td>
            <td><?= $student['Student_name'] ?></td>
          </tr>
          <tr class="FO">
            <td class="mr"><b>Father's Name:</b></td>
            <td><?= $student['Father_name'] ?></td>
          </tr>
          <tr class="FO">
            <td class="mr"><b>Mother's Name:</b></td>
            <td><?= $student['mothers_name'] ?></td>
          </tr>
          <tr class="FO">
            <td class="mr"><b>Date of Birth:</b></td>
            <td><?= $student['Date_of_birth'] ?></td>
          </tr>
          <tr class="FO">
            <td class="mr"><b>School Name:</b></td>
            <td style="padding-right:290px;"><?= $student['School_name'] ?></td>
          </tr>
          <tr class="FO">
            <td class="mr"><b>Hall Ticket No:</b></td>
            <td style="padding-right:250px;"><?= $student['hallticket_number'] ?></td>
          </tr>
        </table>
        <P style="color: rgb(121, 20, 7); margin-top:5px;"><b>THE CANDIDATE SECURED THE FOLLOWING TOTAL MARKS IN
            CURRICULAR AREA:</b></P>
        <table class="marks-table wi ">
          <thead>
            <tr style="background-color:rgb(83, 221, 145);">
              <th style="color: rgb(121, 20, 7); font-size:15px;">CURRICULAR SUBJECTS</th>
              <th style="color: rgb(121, 20, 7); font-size:15px;">Marks Obtained</th>
            </tr>
          </thead>
          <tbody class="wi" style="background-color:rgb(161, 226, 191); ">
            <tr>
              <td style="color: rgb(121, 20, 7); font-size:17px;">English</td>
              <td><b><?= $student['English_marks'] ?></b></td>
            </tr>
            <tr>
              <td style="color: rgb(121, 20, 7); font-size:17px;">Telugu</td>
              <td><b><?= $student['Telugu_marks'] ?></b></td>
            </tr>
            <tr>
              <td style="color: rgb(121, 20, 7); font-size:17px;">Science</td>
              <td><b><?= $student['Science_marks'] ?></b></td>
            </tr>
            <tr>
              <td style="color: rgb(121, 20, 7); font-size:17px;">Maths</td>
              <td><b><?= $student['Maths_marks'] ?></b></td>
            </tr>
            <tr>
              <td style="color: rgb(121, 20, 7); font-size:17px;">Social Studies</td>
              <td><b><?= $student['Socail_marks'] ?></b></td>
            </tr>
            <tr>
              <th style="color: rgb(121, 20, 7); font-size:17px;">Grade Total Marks</th>
              <th><b><?= $student['Total_marks'] ?></b></th>
            </tr>
            <!-- <tr><th>Percentage</th><th><?= $student['Percentage'] ?>%</th></tr> -->
          </tbody>
        </table>
        <p style="margin-left:10px; color: rgb(121, 20, 7);"><b>CO-CURRICULAR AREA:</b></p>
        <!-- <table border="1">
        <tr>
          <td>SUBJECT VALUE EDUCATION & LIFE SKILLS<br>ART & CULTURAL EDUCATION 
          <td>GRADE</td>A<br>A
          <td>SUBJECT</td>WORK & COMPUTER EDUCATION<br>HEALTH & PHYSICAL EDUCATION 
          <td>GRADE</td>A<br>A+
        </tr>
      </table>  -->
        <table border=1px; style="width:100%; border-color: rgb(87, 15, 5);  background-color:rgb(161, 226, 191);">
          <thead>
            <td class="sub" style="text-align:center;"><b>SUBJECT</b></td>
            <td class="sub"><b>GRADE</b></td>
            <td class="sub" style="text-align:center;"><b>SUBJECT</b></td>
            <td class="sub"><b>GRADE</b></td>
          </thead>
          <tr>
            <td class="sub" style="font-size:14px;">VALUE EDUCATION & LIFE SKILLS</td>
            <td class="sub" style="text-align:center;">A</td>
            <td class="sub" style="font-size:14px;">WORK & COMPUTER EDUCATION</td>
            <td class="sub" style="text-align:center;">A</td>
          </tr>
          <tr>
            <td class="sub" style="font-size:14px;">ART & CULTURAL EDUCATION</td>
            <td class="sub" style="text-align:center;">A</td>
            <td class="sub" style="font-size:14px;">PHYSICAL EDUCATION </td>
            <td class="sub" style="text-align:center;">A+</td>
          </tr>
        </table>
        <table border=1 class="no">
          <tr>
            <td style="color: rgb(121, 20, 7);">Marks of </td>
            <td><b>A MOLE ON THE LEFT CHIN</b> </td>
          </tr>
          <tr>
            <td style="color: rgb(121, 20, 7);">identification</td>
            <td><b>A MOLE ON THE LEFT CHEEK</b></td>
          </tr>
        </table>
        <div style="display:flex;   margin-top:50px; color:rgb(121, 20, 7);">
          <div style="margin-right: 30px;">HEAD MASTER SIGHN WITH SCHOOL STAMP</div>
          <div><img src="./QR code.jpg" class="co" ></div>
          <div style="margin-left: 100px;"><b>SECRETARY <br>BOARD OF SECONDARY EDUCATION A.P.AMARAVATHI</b></div>
        </div>
        <div style="margin-top:-20px;">_______________________________________________________________________________</div>

      </div>


    <?php endif; ?>

</body>

</html>