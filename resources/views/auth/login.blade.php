<!doctype html>
<html lang="en">

@include('auth.loginLayout')

<body>
    <div class="container">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner">
                <!-- Register -->
                <div class="mb-4">
                    <div class="card ">
                        <div class="card-body">
                            <!-- Logo -->
                            <div class="app-brand justify-content-center">
                                <a href="" class="app-brand-link gap-2">

                                    <img src="{{ asset('assets/img/logo-top.png') }}" alt="" height="90">
                                    <span class="app-brand-text demo text-body fw-bold"></span>
                                </a>
                            </div>
                            <!-- /Logo -->
                            <h4 class="mb-2" id="greetings">! ðŸ‘‹</h4>
                            <p class="mb-4">Please sign-in to your account</p>

                            @if ($errors->any())
                                <div class="container">
                                    <div class="alert alert-danger" role="alert">
                                        {{ $errors->first() }}
                                    </div>
                                </div>
                            @endif

                            @if (session('error'))
                                <div class="alert alert-danger" role="alert">
                                    {{ session('error') }}
                                </div>
                            @endif


                            <form action="{{ url('/login') }}" method="post" enctype="multipart/form-data">
                                {{ csrf_field() }}
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        name="email-username" placeholder="Enter your email "
                                        value="{{ old('email') }}" autofocus>
                                </div>
                                @error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                                <div class="mb-3 form-password-toggle">
                                    <div class="d-flex justify-content-between">
                                        <label class="form-label" for="password">Password</label>

                                    </div>
                                    <div class="input-group input-group-merge">
                                        <input type="password" id="password" class="form-control" name="password"
                                            placeholder="*********" aria-describedby="password" />
                                        <span class="input-group-text cursor-pointer"><i class="bx bx-show"
                                                id="togglePassword"></i></span>

                                    </div>

                                </div>
                                <div class="mb-3">

                                </div>
                                <div class="mb-3">

                                    <button class="btn btn-primary d-grid w-100" type="submit">Sign in</button>
                                </div>
                            </form>



                            <div class="divider my-4">
                                <div class="divider-text">Design & Develop by </div>
                            </div>

                            <div class="d-flex justify-content-center text-center">
                                <p class="mb-0">
                                    <span id="year"></span> ©
                                    <a href="https://innovior.lk/" target="_blank" rel="noopener noreferrer">
                                        Innovior Software Solutions
                                    </a><br>
                                    +94 778 778 828
                                </p>
                            </div>

                            <script>
                                document.getElementById("year").textContent = new Date().getFullYear();
                            </script>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        var myDate = new Date();
        var hrs = myDate.getHours();

        var greet;

        if (hrs < 12)
            greet = 'Good Morning';
        else if (hrs >= 12 && hrs <= 17)
            greet = 'Good Afternoon';
        else if (hrs >= 17 && hrs <= 24)
            greet = 'Good Evening';

        document.getElementById('greetings').innerHTML = greet + ' !';
    </script>


    <script>
        document.getElementById('togglePassword').addEventListener('click', function() {
            var passwordInput = document.getElementById('password');
            var passwordIcon = document.getElementById('togglePassword');

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                passwordIcon.classList.remove('bx-hide');
                passwordIcon.classList.add('bx-show');
            } else {
                passwordInput.type = "password";
                passwordIcon.classList.remove('bx-show');
                passwordIcon.classList.add('bx-hide');
            }
        });
    </script>
</body>

</html>
