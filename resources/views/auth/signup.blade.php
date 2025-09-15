<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable" data-theme="default" data-theme-colors="default">

<head>
    <meta charset="utf-8" />
    <title>Sign Up | Velzon - Admin & Dashboard Template</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">

    <!-- Bootstrap Css -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
    <link href="{{ asset('assets/css/custom.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />

</head>

<body>

    <div class="auth-page-wrapper pt-5">
        <!-- Background -->
        <div class="auth-one-bg-position auth-one-bg" id="auth-particles">
            <div class="bg-overlay"></div>
            <div class="shape">
                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 1440 120">
                    <path d="M 0,36 C 144,53.6 432,123.2 720,124 C 1008,124.8 1296,56.8 1440,40L1440 140L0 140z"></path>
                </svg>
            </div>
        </div>

        <!-- Content -->
        <div class="auth-page-content">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6 col-xl-5">
                        <div class="card mt-4 card-bg-fill">
                            <div class="card-body p-4">
                                <div class="text-center mt-2">
                                    <h5 class="text-primary">Create Account</h5>
                                    <p class="text-muted">Sign up to continue to Velzon.</p>
                                </div>
                                <div class="p-2 mt-4">
                                    <form action="{{ route('signup.action') }}" method="POST" id="register_form">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Name</label>
                                            <input type="text" class="form-control" name="name" placeholder="Enter User Name" required>
                                            <span class="text-danger error-text name_error"></span>
                                        </div>
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="email" class="form-control" name="email" placeholder="Enter User Email" required>
                                            <span class="text-danger error-text email_error"></span>
                                        </div>
                                        <div class="mb-3">
                                            <label for="number" class="form-label">Number</label>
                                            <input type="number" class="form-control" name="number" placeholder="Enter User Number" required>
                                            <span class="text-danger error-text number_error"></span>
                                        </div>
                                        <div class="mb-3">
                                            <label for="dob" class="form-label">Date of Birth</label>
                                            <input type="date" class="form-control" name="dob" required>
                                            <span class="text-danger error-text dob_error"></span>
                                        </div>
                                        <div class="mb-3">
                                            <label for="password" class="form-label">Password</label>
                                            <input type="password" class="form-control" name="password" id="password" placeholder="Enter Password" required>
                                            <span class="text-danger error-text password_error"></span>
                                        </div>
                                        <div class="mb-3">
                                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                                            <input type="password" class="form-control" name="password_confirmation" placeholder="Re-enter Password" required>
                                        </div>

                                        <div class="mt-4">
                                            <button class="btn btn-success w-100" type="submit" id="submit_btn">Sign Up</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 text-center">
                            <p class="mb-0">Already have an account? <a href="{{ route('login') }}" class="fw-semibold text-primary text-decoration-underline">Sign In</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="footer">
            <div class="container text-center">
                <p class="mb-0 text-muted">&copy; <script>document.write(new Date().getFullYear())</script> Velzon. Crafted with ❤️ by Themesbrand</p>
            </div>
        </footer>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- jQuery Validation -->
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <!-- Bootstrap & plugins -->
    <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ asset('assets/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins.js') }}"></script>

    <!-- Toastr config -->
    <script>
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "5000"
        };
    </script>

    <!-- Laravel session messages -->
    @if(session('success'))
        <script>toastr.success("{{ session('success') }}");</script>
    @endif

    @if(session('error'))
        <script>toastr.error("{{ session('error') }}");</script>
    @endif

    <!-- jQuery Validation and AJAX Submission -->
    <script>
        $(document).ready(function () {
            // Initialize jQuery Validation
            $("#register_form").validate({
                rules: {
                    name: {
                        required: true,
                        maxlength: 191
                    },
                    email: {
                        required: true,
                        email: true
                    },
                    number: {
                        required: true,
                        digits: true,
                        minlength: 10,
                        maxlength: 15
                    },
                    dob: {
                        required: true,
                        date: true
                    },
                    password: {
                        required: true,
                        minlength: 6
                    },
                    password_confirmation: {
                        required: true,
                        equalTo: "#password"
                    }
                },
                messages: {
                    name: {
                        required: "Please enter your full name."
                    },
                    email: {
                        required: "We need your email address.",
                        email: "Please enter a valid email."
                    },
                    number: {
                        required: "Phone number is required.",
                        digits: "Only digits allowed.",
                        minlength: "At least 10 digits.",
                        maxlength: "Max 15 digits."
                    },
                    dob: {
                        required: "Please select your date of birth."
                    },
                    password: {
                        required: "Password is required.",
                        minlength: "Password must be at least 6 characters."
                    },
                    password_confirmation: {
                        required: "Please confirm your password.",
                        equalTo: "Passwords do not match."
                    }
                },
                errorPlacement: function (error, element) {
                    // Place error message in the corresponding span
                    error.appendTo($("." + element.attr("name") + "_error"));
                },
                highlight: function(element) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element) {
                    $(element).removeClass('is-invalid');
                },
                submitHandler: function(form) {
                    // Disable submit button to prevent multiple clicks
                    $("#submit_btn").prop('disabled', true).html('Processing...');

                    // Clear previous error messages
                    $(".error-text").text("");

                    // Submit form via AJAX
                    $.ajax({
                        url: $(form).attr("action"),
                        method: $(form).attr("method"),
                        data: $(form).serialize(),
                        dataType: "json",
                        success: function (response) {
                            if (response.status === 'success') {
                                toastr.success(response.message);
                                setTimeout( function (){
                                    window.location.href= "/login";
                                }, 1500);
                                $("#register_form")[0].reset(); // Reset form
                            } else {
                                toastr.error(response.message);
                            }
                            $("#submit_btn").prop('disabled', false).html('Sign Up');
                        },
                        error: function (xhr) {
                            if (xhr.status === 422) {
                                // Validation failed - display errors
                                var errors = xhr.responseJSON.errors;
                                $.each(errors, function (key, value) {
                                    $("." + key + "_error").text(value[0]);
                                });
                            } else {
                                toastr.error("Something went wrong, please try again.");
                            }
                            $("#submit_btn").prop('disabled', false).html('Sign Up');
                        }
                    });
                    return false; // Prevent default form submission
                }
            });
        });
    </script>
</body>
</html>
