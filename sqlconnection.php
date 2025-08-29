<html>
    <head>
        <title>
</title>
</head>
<body>
<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "studentresults";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
  
}
$sql = "SELECT * FROM studentresults";
$result = $conn->query($sql)->fetch_assoc();

print_r($result);

echo $result['mobile_number']
    
?>
</body>
</html>