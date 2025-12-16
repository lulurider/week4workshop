<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>User Registration</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
	<h2>Registration Form</h2>

	<?php 
		if (isset($_GET['success'])) {
			echo "<div class='success'>Registration Successful!</div>";
		}
		if (isset($_GET['error'])) {
			echo "<div class='error'>" . htmlspecialchars($_GET['error']) . "</div>";
		}
	?>

	<form action="process.php" method="POST">
		
		<label>Name</label>
		<input type="text" name="name">

		<label>Email Address</label>
		<input type="text" name="email">

		<label>Password</label>
		<input type="password" name="password">

		<label>Confirm Password</label>
		<input type="password" name="confirmpassword">

		<button type="submit">Submit</button>

	</form>
</div>
</body>
</html>
