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
					<span class="login100-form-titlept">
						PT Padma Prima Indah Perkasa
					</span>
					<div class="d-block d-md-none text-center mb-3">
						<img src="{{ asset('import/assets/img/mds1nobg.png') }}" alt="IMG" class="img-fluid" style="max-width: 60%;">
					</div>
					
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
				
					<div class="wrap-input100 validate-input" data-validate="Password is required" style="position: relative;">
						<!-- Input Password -->
						<input class="input100" type="password" name="password" id="password" placeholder="Password">
						<span class="focus-input100"></span>
					
						<!-- Ikon Kunci di Kiri -->
						<span class="symbol-input100">
							<i class="fa fa-lock" aria-hidden="true"></i>
						</span>
					
						<!-- Tombol Mata di Kanan -->
						<span class="btn-show-pass" style="position: absolute; right: 20px; top: 50%; transform: translateY(-50%); cursor: pointer;">
							<i class="fa fa-eye" id="togglePassword"></i>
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
						<a class="txt2" href="{{ route('password.request') }}">
							Username / Password?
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
		<script src="import/assets/js/mainlogin.js"></script>
		<script>
			document.getElementById('togglePassword').addEventListener('click', function (e) {
				// Toggle jenis input dari password ke text dan sebaliknya
				const passwordInput = document.getElementById('password');
				const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
				passwordInput.setAttribute('type', type);
		
				// Toggle icon mata
				this.classList.toggle('fa-eye');
				this.classList.toggle('fa-eye-slash');
			});
		</script>

</body>
</html>