<?php

if($_SERVER['REQUEST_METHOD'] === 'GET'){
    $req = $_GET;
    $req_type = '$_GET';
}
else{
    $req = $_POST;
    $req_type = '$_POST';
}

function clean($data){
    return htmlspecialchars($data);
}

?>

<!DOCTYPE html>
<html>
<head>

<title>PHP Output</title>

<style>

body{
    font-family:Arial;
    background:#f4f6f9;
}

.container{
    width:500px;
    margin:auto;
    background:white;
    padding:20px;
    border-radius:10px;
}

table{
    width:100%;
    border-collapse:collapse;
}

td{
    padding:10px;
    border-bottom:1px solid #ccc;
}

.label{
    font-weight:bold;
    width:150px;
}

.value{
    text-decoration:underline;
}

a{
    display:inline-block;
    margin-top:20px;
    text-decoration:none;
    background:#007BFF;
    color:white;
    padding:10px;
    border-radius:5px;
}

</style>

</head>

<body>

<div class="container">

<h2>Data is stored using <?php echo $req_type; ?></h2>

<table>

<tr>
<td class="label">First Name</td>
<td class="value"><?php echo clean($req['fname']); ?></td>
</tr>

<tr>
<td class="label">Middle Name</td>
<td class="value"><?php echo clean($req['mname']); ?></td>
</tr>

<tr>
<td class="label">Last Name</td>
<td class="value"><?php echo clean($req['lname']); ?></td>
</tr>

<tr>
<td class="label">Age</td>
<td class="value"><?php echo clean($req['age']); ?></td>
</tr>

<tr>
<td class="label">Gender</td>
<td class="value"><?php echo clean($req['gender']); ?></td>
</tr>

<tr>
<td class="label">Email</td>
<td class="value"><?php echo clean($req['email']); ?></td>
</tr>

<tr>
<td class="label">Address</td>
<td class="value"><?php echo clean($req['address']); ?></td>
</tr>

<tr>
<td class="label">Contact Number</td>
<td class="value"><?php echo clean($req['contact']); ?></td>
</tr>

</table>

<a href="./">Return to Main Form</a>

</div>

</body>
</html>