<?php
$conn = mysqli_connect("localhost","root","","php");

if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

$query = "SELECT * FROM bank";
$res = mysqli_query($conn,$query);

$table = "";

if(mysqli_num_rows($res) > 0){

    $table = "<table>
                <tr>
                    <th>Account No</th>
                    <th>Name</th>
                    <th>Balance</th>
                </tr>";

    while($row = mysqli_fetch_assoc($res)){
        $table .= "<tr>
                    <td>{$row['ac_no']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['bal']}</td>
                  </tr>";
    }

    $table .= "</table>";

} else {
    $table = "❌ No Accounts Found";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Account Details</title>

<style>
body{
    margin:0;
    font-family:Segoe UI;
    background:linear-gradient(135deg,#1f4037,#99f2c8);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.box{
    background:white;
    padding:40px;
    width:650px;
    border-radius:15px;
    box-shadow:0 15px 40px rgba(0,0,0,0.4);
    text-align:center;
}

h2{
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th, td{
    border:1px solid #ccc;
    padding:12px;
}

th{
    background:#1f4037;
    color:white;
}

tr:nth-child(even){
    background:#f2f2f2;
}

a{
    display:block;
    margin-top:20px;
    text-decoration:none;
    font-weight:bold;
    color:#1f4037;
}
</style>

</head>
<body>

<div class="box">

<h2>All Account Details</h2>

<?php echo $table; ?>

<a href="bank.html">⬅ Back to Home</a>

</div>

</body>
</html>