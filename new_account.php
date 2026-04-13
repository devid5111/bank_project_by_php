<?php
$conn = mysqli_connect("localhost","root","","php");

if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

$message = "";

if(isset($_POST['submit'])){

    $ac_no = rand(1001,10000);
    $name = $_POST['name'];
    $bal  = $_POST['bal'];

    $sql = "INSERT INTO bank (ac_no,name,bal) VALUES ('$ac_no','$name','$bal')";

    if(mysqli_query($conn,$sql)){
        $message = "✅ Account Created Successfully <br> Your Account Number is: <b>$ac_no</b>";
    }
    else{
        $message = "❌ Error: ".mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Create Account</title>

<style>
    body{
        margin:0;
        font-family:Segoe UI;
        background:linear-gradient(135deg,#141e30,#243b55);
        display:flex;
        justify-content:center;
        align-items:center;
        height:100vh;
    }

    .box{
        background:white;
        padding:40px;
        width:400px;
        border-radius:15px;
        box-shadow:0 15px 40px rgba(0,0,0,0.4);
        text-align:center;
    }

    h2{
        margin-bottom:20px;
        color:#243b55;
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
        background:#243b55;
        color:white;
        border:none;
        border-radius:8px;
        cursor:pointer;
        font-weight:bold;
    }

    button:hover{
        background:#141e30;
    }

    .msg{
        margin-top:15px;
        color:green;
    }

    a{
        display:block;
        margin-top:20px;
        text-decoration:none;
        color:#243b55;
        font-weight:bold;
    }
</style>

</head>
<body>

<div class="box">

<h2>Create New Account</h2>

<form method="post">
    <input type="text" name="name" placeholder="Enter Full Name" required>
    <input type="number" name="bal" placeholder="Minimum Deposit (5000)" required>
    <button type="submit" name="submit">Create Account</button>
</form>

<div class="msg">
    <?php echo $message; ?>
</div>

<a href="bank.html">⬅ Back to Home</a>

</div>

</body>
</html>