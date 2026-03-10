<!DOCTYPE html>
<html>
<head>
<meta  http-equiv="refresh" content="60;url=checkin.php" charset="UTF-8">
<title>Teacher Check-in</title>

<style>

body{
font-family: Arial;
text-align:center;
margin-top:50px;
}

.qr{
margin:20px;
}

.token{
font-size:20px;
margin-top:20px;
color:gray;
}

</style>

<script>

// Update QR automaticaly by 10min.
setTimeout(
  function(){
    location.reload();
  }
  ,600000
);

</script>

</head>

<body>

<h1>Teacher Check-in</h1>

<p>Please scan this QR code</p>

<div class="qr">
  <?php echo '<img src="create_qr.php" />'; ?>
</div>

</body>
</html>