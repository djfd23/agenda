<!DOCTYPE html>
<html lang="es">
	<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
		<title>Agenda</title>

		<!-- Bootstrap -->
		<link href="<?php echo base_url();?>media/bootstrap/css/bootstrap.min.css" rel="stylesheet" media="screen">
		<link href="<?php echo base_url();?>media/bootstrap/css/bootstrap-theme.min.css" rel="stylesheet" media="screen">

		<script src="<?php echo base_url();?>media/jquery-1.9.0.min.js"></script>
		
		<script src="<?php echo base_url();?>media/libs/bootstrap/js/bootstrap.min.js"></script>
	</head>
	
	<body>
		<div class="row">
			<div class="col-md-8 col-md-offset-2">
			<form role="form">
				<div class="form-group">
					<label for="exampleInputEmail1">Email address</label>
					<input type="email" class="form-control" id="exampleInputEmail1" placeholder="Enter email">
				</div>
				<div class="form-group">
					<label for="exampleInputPassword1">Password</label>
					<input type="password" class="form-control" id="exampleInputPassword1" placeholder="Password">
				</div>
				<div class="form-group">
					<label for="exampleInputFile">File input</label>
					<input type="file" id="exampleInputFile">
					<p class="help-block">Example block-level help text here.</p>
				</div>
				<div class="checkbox">
					<label>
						<input type="checkbox"> Check me out
					</label>
				</div>
				<button type="submit" class="btn btn-default">Submit</button>
			</form>
			</div>
		</div>	
	</body>
</html>