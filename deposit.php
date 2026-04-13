<?php
$conn = mysqli_connect("localhost","root","","php");

if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

$message = "";

if(isset($_POST['deposit'])){

    $ac_no = $_POST['ac_no'];
    $amount = $_POST['amount'];

    if($amount <= 0){
        $message = "❌ Invalid Deposit Amount";
    }
    else{

        $query = "SELECT * FROM bank WHERE ac_no='$ac_no'";
        $res = mysqli_query($conn,$query);

        if(mysqli_num_rows($res) > 0){

            $row = mysqli_fetch_assoc($res);
            $current_balance = $row['bal'];

            $new_balance = $current_balance + $amount;

            mysqli_query($conn,"UPDATE bank SET bal='$new_balance' WHERE ac_no='$ac_no'");

            $message = "
            <table>
                <tr>
                    <th>Account No</th>
                    <th>Name</th>
                    <th>Deposited</th>
                    <th>Updated Balance</th>
                </tr>
                <tr>
                    <td>{$row['ac_no']}</td>
                    <td>{$row['name']}</td>
                    <td>$amount</td>
                    <td>$new_balance</td>
                </tr>
            </table>
            ";

        } else {
            $message = "❌ Account Not Found";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Deposit Money</title>

<style>
body{
    margin:0;
    font-family:Segoe UI;
    background:linear-gradient(135deg,#11998e,#38ef7d);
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
    background:#11998e;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
}

button:hover{
    background:#0e8077;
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
    background:#11998e;
    color:white;
}

a{
    display:block;
    margin-top:20px;
    text-decoration:none;
    font-weight:bold;
    color:#11998e;
}
</style>

</head>
<body>

<div class="box">

<h2>Deposit Money</h2>

<form method="post">
    <input type="number" name="ac_no" placeholder="Enter Account Number" required>
    <input type="number" name="amount" placeholder="Enter Deposit Amount" required>
    <button type="submit" name="deposit">Deposit</button>
</form>

<?php echo $message; ?>

<a href="bank.html">⬅ Back to Home</a>

</div>

</body>
</html>