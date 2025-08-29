<!DOCTYPE html>
<html lang="en">
<head>
  <title>SSC Marks Memo</title>
  <style>
    body {
      font-family: 'Arial', sans-serif;
      background: #f8f8f8;
      padding: 20px;
    }
    .certificate {
      background: white;
      padding: 20px;
      border: 5px doublergb(231, 9, 176);
      max-width: 800px;
      margin: auto;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    }
    .header {
      text-align: center;
      border-bottom: 2px solidrgb(94, 144, 194);
      padding-bottom: 10px;
    }
    .header h1 {
      margin: 0;
      color:rgb(126, 148, 170);
      font-size: 24px;
    }
    .header h2 {
      margin: 0;
      font-size: 18px;
      color: #333;
    }
    .details, .marks-table {
      margin-top: 20px;
      width: 100%;
    }
    .details td {
      padding: 5px;
      font-size: 14px;
    }
    
    .marks-table {
      border-collapse: collapse;
    }
    .marks-table th, .marks-table td {
      border: 1px solid #333;
      padding: 8px;
      text-align: center;
      font-size: 14px;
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
  $password = "";
  $database = "studentresults";

  $conn = mysqli_connect($servername, $username, $password, $database);
  if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
  }

  $student = null;
  if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['hallticket_number'])) {
    $hallticket = $_POST['hallticket_number'];
    $stmt = $conn->prepare("SELECT * FROM studentresults WHERE hallticket_number = ?");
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

  <div class="certificate">
    <div class="header">
      <h1>Board of Secondary Education</h1>
      <h2>Andhra Pradesh</h2>
      <p><b>SSC PUBLIC EXAMINATIONS - MARKS MEMO</b></p>
    </div>

    <table class="details">
      <tr>
        <td><b>Student Name:</b> <?= $student['Student_name'] ?></td>
        <td><b>Father's Name:</b> <?= $student['Father_name'] ?></td>
      </tr>
      <tr>
        <td><b>Mother's Name:</b> <?= $student['mothers_name'] ?></td>
        <td><b>Date of Birth:</b> <?= date("d-m-Y", strtotime($student['Date_of_Birth'])) ?></td>
      </tr>
      <tr>
        <td><b>School Name:</b> <?= $student['School_name'] ?></td>
        <td><b>Hall Ticket No:</b> <?= $student['hallticket_number'] ?></td>
      </tr>
    </table>

    <table class="marks-table">
      <thead>
        <tr>
          <th>Subject Name</th>
          <th>Marks Obtained</th>
        </tr>
      </thead>
      <tbody>
        <tr><td>English</td><td><?= $student['English_marks'] ?></td></tr>
        <tr><td>Telugu</td><td><?= $student['Telugu_marks'] ?></td></tr>
        <tr><td>Science</td><td><?= $student['Science_marks'] ?></td></tr>
        <tr><td>Maths</td><td><?= $student['Maths_marks'] ?></td></tr>
        <tr><td>Social Studies</td><td><?= $student['Socail_marks'] ?></td></tr>
        <tr><th>Total</th><th><?= $student['Total_marks'] ?></th></tr>
        <!-- <tr><th>Percentage</th><th><?= $student['Percentage'] ?>%</th></tr> -->
      </tbody>
    </table>

    

  <?php endif; ?>

</body>
</html>
