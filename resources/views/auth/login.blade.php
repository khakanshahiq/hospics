<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Other head content... -->
    <title>Login</title>
    <!-- Bootstrap CSS -->
    <link href="{{asset('backend/assets/css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{asset('backend/assets/css/app.css')}}" rel="stylesheet">
    <link href="{{asset('backend/assets/css/icons.css')}}" rel="stylesheet">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

</head>
<body class="bg-login">
    <div class="wrapper">
        <div class="section-authentication-signin d-flex align-items-center justify-content-center my-5 my-lg-0">
            <div class="container-fluid">
                <div class="row row-cols-1 row-cols-lg-2 row-cols-xl-3">
                    <div class="col mx-auto">
                        <div class="mb-4 text-center">
                            <img src="{{asset('backend/assets/images/logo-img.png')}}" width="180" alt="Logo" />
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <div class="border p-4 rounded">
                                    <div class="text-center">
                                        <h3 class="">Sign in</h3>
                                        <p>Don't have an account yet? <a href="authentication-signup.html">Sign up here</a></p>
                                    </div>
                                    <div class="form-body">
                                        <form id="login-form" class="row g-3">
                                            <div class="col-12">
                                                <label for="inputEmailAddress" class="form-label">Email Address</label>
                                                <input type="email" class="form-control" name="email" id="Email" placeholder="Email Address" required>
                                            </div>
                                            <div class="col-12">
                                                <label for="inputChoosePassword" class="form-label">Enter Password</label>
                                                <div class="input-group" id="show_hide_password">
                                                    <input type="password" name="password" class="form-control border-end-0" id="Password" placeholder="Enter Password" required>
                                                    <a href="javascript:;" class="input-group-text bg-transparent"><i class='bx bx-hide'></i></a>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="d-grid">
                                                    
													<input type="submit" class="btn btn-primary" value='login'>
												</div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end row-->
            </div>
        </div>
    </div>
    <!-- Bootstrap JS -->
    <script src="{{asset('backend/assets/js/bootstrap.bundle.min.js')}}"></script>
    <!-- jQuery -->
    <script src="{{asset('backend/assets/js/jquery.min.js')}}"></script>
    <!-- Custom JS -->
    <script>
		$(document).ready(function(){
			$('#login-form').submit(function(e){
				e.preventDefault();
	            var formData = $(this).serialize();
				$.ajax({
					url: 'http://127.0.0.1:8000/api/login',
					type: "POST",
					data: formData,
					success: function(data){
						if(data.success == true) {
							// console.log(data.message);
							localStorage.setItem('user_token', data.message.token_type + " " + data.message.access_token);
							localStorage.setItem('user_id',  data.message.user.id);
                            window.location.href = '/dashboard';
						} else {
							console.log(data.message);
						}
					},
					error: function(xhr, status, error) {
						console.error("Error:", error);
					}
				});
			});
		});
	</script>
	</body>
</html>
