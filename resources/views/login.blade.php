<!DOCTYPE html>
<html lang="en">
<head>
	<title>Color Guidance</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!--===============================================================================================-->	
		<link rel="icon" type="image/png" href="{{ asset('import/assets/img/mdsnobg.png') }}"/>
	<!--===============================================================================================-->
		<link rel="stylesheet" type="text/css" href="{{ asset('import/assets/vendor/bootstrap/css/bootstrap.min.css') }}">
	<!--===============================================================================================-->
		<link rel="stylesheet" type="text/css" href="{{ asset('import/assets/fonts/font-awesome-4.7.0/css/font-awesome.min.css') }}">
	<!--===============================================================================================-->
		<link rel="stylesheet" type="text/css" href="{{ asset('import/assets/vendor/animate/animate.css') }}">
	<!--===============================================================================================-->	
		<link rel="stylesheet" type="text/css" href="{{ asset('import/assets/vendor/css-hamburgers/hamburgers.min.css') }}">
	<!--===============================================================================================-->
		<link rel="stylesheet" type="text/css" href="{{ asset('import/assets/vendor/select2/select2.min.css') }}">
	<!--===============================================================================================-->
		<link rel="stylesheet" type="text/css" href="{{ asset('import/assets/css/util.css') }}">
		<link rel="stylesheet" type="text/css" href="{{ asset('import/assets/css/mainlogin.css') }}">
	<!--===============================================================================================-->
</head>
<body>
	
	<div class="limiter">
		<div class="container-login100">
			<div class="wrap-login100">
				<div class="login100-pic js-tilt mt-3" data-tilt>
					<img src="{{ asset('import/assets/img/mds1nobg.png') }}" alt="IMG">
				</div>

				<form class="login100-form validate-form" action="/" method="POST">
					@csrf
					<span class="login100-form-title">
						Login
					</span>

					@if ($errors->any())
					<div class="alert alert-danger">
						<ul>
							@foreach ($errors->all() as $error)
								<li>{{ $error }}</li>
							@endforeach
						</ul>
					</div>
					@endif
				

					
					<div class="wrap-input100 validate-input" data-validate="please">
						<input class="input100" type="text" name="username" placeholder="Username" autocomplete="off">
						{{--@error('username')
							<div style="color: red;">{{ $message }}</div>
						@enderror--}}
						<span class="focus-input100"></span>
						<span class="symbol-input100">
							<i class="fa fa-envelope" aria-hidden="true"></i>
						</span>
					</div>
				
					<div class="wrap-input100 validate-input" data-validate="Password is required">
						<input class="input100" type="password" name="password" placeholder="Password">
						{{--@error('password')
							<div style="color: red;">{{ $message }}</div>
						@enderror--}}
						<span class="focus-input100"></span>
						<span class="symbol-input100">
							<i class="fa fa-lock" aria-hidden="true"></i>
						</span>
					</div>
					
					<div class="container-login100-form-btn">
						<button class="login100-form-btn">
							Login
						</button>
					</div>
				
					<div class="text-center p-t-12">
						<span class="txt1">
							Forgot
						</span>
						<a class="txt2" href="#">
							Username / Password?
						</a>
					</div>
				
					<div class="text-center p-t-136">
						<a class="txt2" href="#">
							Create your Account
							<i class="fa fa-long-arrow-right m-l-5" aria-hidden="true"></i>
						</a>
					</div>
				</form>
			</div>
		</div>
	</div>
	
	

	
<!--===============================================================================================-->	
	<script src="{{ asset('import/assets/vendor/login/jquery/jquery-3.2.1.min.js') }}"></script>
<!--===============================================================================================-->
	<script src="{{ asset('import/assets/vendor/login/bootstrap/js/popper.js') }}"></script>
	<script src="{{ asset('import/assets/vendor/login/bootstrap/js/bootstrap.min.js') }}"></script>
<!--===============================================================================================-->
	<script src="{{ asset('import/assets/vendor/login/select2/select2.min.js') }}"></script>
<!--===============================================================================================-->
	<script src="{{ asset('import/assets/vendor/login/tilt/tilt.jquery.min.js') }}"></script>
	<script >
		$('.js-tilt').tilt({
			scale: 1.1
		})
	</script>
<!--===============================================================================================-->
	<script src="js/mainlogin.js"></script>

</body>
</html>