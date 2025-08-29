<html>

<head>
  <title>

  </title>
</head>
<style>
  .in {
    background: rgb(163, 153, 153);
    padding: 30px;
    width: 700px;
    margin: auto;
    box-shadow: 0 0 10px rgba(121, 46, 46, 0.2);
  }

  .but {
    color: white;
    width: 22%;
    height: 40px;
    background-color: green;
    font-size: 19px;
    border-radius: 10px;
  }

  .rd {
    border-radius: 5px;
    height: 25px;
    width: 35%;
    margin: 10px;
  }
</style>

<body>
  <div style="text-align:center;">
    <div class="in">
      <h2 style="font-style: oblique; color:; font-size: 24px;">Enter Student Details</h2>
      <form method="POST" action="add_result.php">
        <label>Student name</label><input type="text" name="Student_name" class="rd"><br>
        <label>Father name</label><input type="text" name="Father_name" class="rd"><br>
        <label>mother name</label><input type="text" name="mothers_name" class="rd"><br>
        <label>Hall Ticket No:</label> <input type="number" name="hall_ticket" class="rd"><br>
        <label>Date of birth</label> <input type="date" name="birth" class="rd"><br>
        <label>school name</label> <input type="text" name="school_name" class="rd"><br>
        <label>English marks</label><input type="number" name="english" class="rd"><br><br>
        <label>Telugu marks</label><input type="number" name="telugu" class="rd"><br><br>
        <label>Science marks</label><input type="number" name="science" class="rd"><br><br>
        <label>maths marks</label><input type="number" name="maths" class="rd"><br><br>
        <label>Social marks</label><input type="number" name="social" class="rd"><br><br>

        <button type="submit" class="but">Submit</button>
    </div>
  </div>
  </form>
</body>

</html>