<?php include_once 'helpers/helper.php'; ?>
	<?php subview('header.php'); 
    require 'helpers/init_conn_db.php';                      
	?>
<!DOCTYPE html>
<html>
<head><title>offer</title> 	
<style>
	.center {
text-align: center;
}
.guest-container {
  max-width: 400px;
  margin: 30px auto;
  font-family: 'Segoe UI', sans-serif;
  padding: 20px;
  background: #f9f9f9;
  border-radius: 12px;
}

.guest-container h2 {
  text-align: center;
  margin-bottom: 20px;
}

.guest-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: #fff;
  padding: 12px 15px;
  border-radius: 8px;
  margin-bottom: 12px;
  box-shadow: 0 1px 4px rgba(0,0,0,0.08);
}

.guest-info {
  font-size: 15px;
}

.counter {
  display: flex;
  align-items: center;
}

.counter input {
  width: 36px;
  text-align: center;
  font-size: 16px;
  margin: 0 5px;
  border: 1px solid #ccc;
  border-radius: 5px;
  height: 32px;
  background: #fff;
}

.btn {
  background: #dbe6ee;
  border: none;
  font-size: 18px;
  padding: 6px 12px;
  border-radius: 6px;
  cursor: pointer;
}

h3 {
  margin-top: 25px;
  margin-bottom: 10px;
}

.cabin-options label {
  display: block;
  margin-bottom: 10px;
  font-size: 16px;
}

.promo-input {
  width: 100%;
  padding: 10px;
  margin-top: 15px;
  border-radius: 6px;
  border: 1px solid #ccc;
  font-size: 15px;
}
</style>
</head>
<body>
	<form action="#" method="post">
	<div class="container">
		<div class="guest">
			<h1 aling="center">Guest</h1>
		</div>
		<div class="guest-row">
			<div class="guest-info">
				<strong>Adult</strong>
				<small>Age 21+</small>
			</div>
			<div class="counter">
				<input type="number" vlaue= "1">
			</div>
		</div>
		<div class="guest-row">
			<div class="guest-info">
				<strong>Children</strong>
				<small>Age 2 – 11 years</small>
			</div>
			<div class="counter">
				<input type="number" vlaue= "1" >
			</div>
		</div>
		<h3>Cabin class</h3>
		<div>
			<lable><input type="radio" name="classs" checked>Economy</lable>
			<lable><input type="radio" name="classs">Business</lable>
		</div>
		<button name="btn">Continue</button>
	
	</div>
</form>
</body>
</html>
