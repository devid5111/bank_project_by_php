<?php
$conn = mysqli_connect("localhost","root","","php");

if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

$message = "";

if(isset($_POST['delete'])){

    $ac_no = $_POST['ac_no'];

    $query = "SELECT * FROM bank WHERE ac_no='$ac_no'";
    $res = mysqli_query($conn,$query);

    if(mysqli_num_rows($res) > 0){

        $row = mysqli_fetch_assoc($res);

        mysqli_query($conn,"DELETE FROM bank WHERE ac_no='$ac_no'");

        $message = "
        <table>
            <tr>
                <th>Deleted Account No</th>
                <th>Name</th>
                <th>Final Balance</th>
            </tr>
            <tr>
                <td>{$row['ac_no']}</td>
                <td>{$row['name']}</td>
                <td>{$row['bal']}</td>
            </tr>
        </table>
        <br>✅ Account Deleted Successfully
        ";

    } else {
        $message = "❌ Account Not Found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Delete Account</title>

<style>
body{
    margin:0;
    font-family:Segoe UI;
    background:linear-gradient(135deg,#cb2d3e,#ef473a);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.box{
    background:white;
    padding:40px;
    width:550px;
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
    background:#cb2d3e;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
}

button:hover{
    background:#a71d2a;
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
    background:#cb2d3e;
    color:white;
}

a{
    display:block;
    margin-top:20px;
    text-decoration:none;
    font-weight:bold;
    color:#cb2d3e;
}
</style>

</head>
<body>

<div class="box">

<h2>Delete Account</h2>

<form method="post">
    <input type="number" name="ac_no" placeholder="Enter Account Number" required>
    <button type="submit" name="delete">Delete Account</button>
</form>

<?php echo $message; ?>

<a href="bank.html">⬅ Back to Home</a>

</div>

</body>
</html>