<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PHP Output 1</title>

<style>

body{
    font-family: Arial;
    background:#f4f6f9;
}

.container{
    width:500px;
    margin:auto;
}

fieldset{
    margin-top:20px;
    padding:20px;
    border-radius:10px;
    border:1px solid #ccc;
    background:white;
}

legend{
    font-weight:bold;
}

table{
    width:100%;
}

td{
    padding:8px;
}

input, textarea, select{
    width:100%;
    padding:8px;
}

button, input[type=submit], input[type=reset]{
    width:auto;
    padding:8px 15px;
    border:none;
    background:#007BFF;
    color:white;
    cursor:pointer;
}

input[type=reset]{
    background:#dc3545;
}

</style>
</head>

<body>

<div class="container">

<h1>PHP Output No.1</h1>

<!-- GET FORM -->

<fieldset>
<legend>This form uses GET request</legend>

<form action="redirect.php" method="GET">

<table>

<tr>
<td>First Name</td>
<td><input type="text" name="fname" required></td>
</tr>

<tr>
<td>Middle Name</td>
<td><input type="text" name="mname" required></td>
</tr>

<tr>
<td>Last Name</td>
<td><input type="text" name="lname" required></td>
</tr>

<tr>
<td>Age</td>
<td><input type="number" name="age" min="1" max="120" required></td>
</tr>

<tr>
<td>Gender</td>
<td>
<select name="gender" required>
<option value="">Select Gender</option>
<option>Male</option>
<option>Female</option>
<option>Other</option>
</select>
</td>
</tr>

<tr>
<td>Email</td>
<td><input type="email" name="email" required></td>
</tr>

<tr>
<td>Address</td>
<td><textarea name="address" required></textarea></td>
</tr>

<tr>
<td>Contact Number</td>
<td>
<input type="tel" name="contact" pattern="[0-9]{11}" placeholder="09XXXXXXXXX" required>
</td>
</tr>

<tr>
<td></td>
<td>
<input type="submit" value="Submit Data">
<input type="reset" value="Cancel">
</td>
</tr>

</table>

</form>
</fieldset>


<!-- POST FORM -->

<fieldset>

<legend>This form uses POST request</legend>

<form action="redirect.php" method="POST">

<table>

<tr>
<td>First Name</td>
<td><input type="text" name="fname" required></td>
</tr>

<tr>
<td>Middle Name</td>
<td><input type="text" name="mname" required></td>
</tr>

<tr>
<td>Last Name</td>
<td><input type="text" name="lname" required></td>
</tr>

<tr>
<td>Age</td>
<td><input type="number" name="age" min="1" max="120" required></td>
</tr>

<tr>
<td>Gender</td>
<td>
<select name="gender" required>
<option value="">Select Gender</option>
<option>Male</option>
<option>Female</option>
<option>Other</option>
</select>
</td>
</tr>

<tr>
<td>Email</td>
<td><input type="email" name="email" required></td>
</tr>

<tr>
<td>Address</td>
<td><textarea name="address" required></textarea></td>
</tr>

<tr>
<td>Contact Number</td>
<td>
<input type="tel" name="contact" pattern="[0-9]{11}" placeholder="09XXXXXXXXX" required>
</td>
</tr>

<tr>
<td></td>
<td>
<input type="submit" value="Submit Data">
<input type="reset" value="Cancel">
</td>
</tr>

</table>

</form>

</fieldset>

</div>

</body>
</html>