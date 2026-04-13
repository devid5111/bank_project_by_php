<?php
$conn = mysqli_connect("localhost","root","","php");

if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

$result_message = "";

if(isset($_POST['check'])){

    $ac_no = $_POST['ac_no'];

    $query = "SELECT * FROM bank WHERE ac_no='$ac_no'";
    $res = mysqli_query($conn,$query);

    if(mysqli_num_rows($res) > 0){
        $row = mysqli_fetch_assoc($res);

        $result_message = "
        <table>
            <tr>
                <th>Account No</th>
                <th>Name</th>
                <th>Balance</th>
            </tr>
            <tr>
                <td>{$row['ac_no']}</td>
                <td>{$row['name']}</td>
                <td>{$row['bal']}</td>
            </tr>
        </table>
        ";
    } else {
        $result_message = "❌ Account Not Found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Check Balance</title>

<style>
body{
    margin:0;
    font-family:Segoe UI;
    background:linear-gradient(135deg,#2c3e50,#4ca1af);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.box{
    background:white;
    padding:40px;
    width:500px;
    border-radius:15px;
    box-shadow:0 15px 40px rgba(0,0,0,0.4);
    text-align:center;
}

h2{
    margin-bottom:20px;
}

input{
    width:90%;
    padding:10px;
    margin:10px 0;
    border-radius:8px;
    border:1px solid #ccc;
}

button{
    width:95%;
    padding:10px;
    background:#2c3e50;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
}

button:hover{
    background:#1a252f;
}

table{
    width:100%;
    margin-top:20px;
    border-collapse:collapse;
}

th, td{
    border:1px solid #ccc;
    padding:10px;
}

th{
    background:#2c3e50;
    color:white;
}

a{
    display:block;
    margin-top:20px;
    text-decoration:none;
    font-weight:bold;
    color:#2c3e50;
}
</style>

</head>
<body>

<div class="box">

<h2>Check Account Balance</h2>

<form method="post">
    <input type="number" name="ac_no" placeholder="Enter Account Number" required>
    <button type="submit" name="check">Check Balance</button>
</form>

<?php echo $result_message; ?>

<a href="bank.html">⬅ Back to Home</a>

</div>

</body>
</html>