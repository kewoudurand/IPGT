<!DOCTYPE html>
<html lang="en">


<!-- auth-register.html  21 Nov 2019 04:05:01 GMT -->
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Register</title>
  <!-- General CSS Files -->
  <link rel="stylesheet" href="{{asset('assets/css/app.min.css')}}">
  <link rel="stylesheet" href="{{asset('assets/bundles/bootstrap-social/bootstrap-social.css')}}">
  <!-- Template CSS -->
  <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
  <link rel="stylesheet" href="{{asset('assets/css/components.css')}}">
  <!-- Custom style CSS -->
  <link rel="stylesheet" href="{{asset('assets/css/custom.css')}}">
  <link rel='shortcut icon' type='image/x-icon' href='assets/img/favicon.ico' />
</head>

<body>
  <div class="loader"></div>
  <div id="app">
    <section class="section">
      <div class="container mt-5">
        <div class="row">
          <div class="col-12 col-sm-10 offset-sm-1 col-md-8 offset-md-2 col-lg-8 offset-lg-2 col-xl-8 offset-xl-2">
            <div class="card card-primary">
              <div class="card-header">
                <h4>Register</h4>
              </div>
              <div class="card-body">
                  @if (session('error'))
                      <div class="alert alert-danger">
                          {{ session('error') }}
                      </div>
                  @endif

                  <form method="POST" action="{{ route('register.post') }}">
                      @csrf

                      <div class="row">
                          <div class="form-group col-6">
                              <label for="frist_name">First Name</label>
                              <input id="frist_name" type="text" 
                                    class="form-control @error('frist_name') is-invalid @enderror" 
                                    name="frist_name" 
                                    value="{{ old('frist_name') }}" autofocus>
                              
                              @error('frist_name')
                                  <div class="invalid-feedback">
                                      {{ $message }}
                                  </div>
                              @enderror
                          </div>

                          <div class="form-group col-6">
                              <label for="last_name">Last Name</label>
                              <input id="last_name" type="text" 
                                    class="form-control @error('last_name') is-invalid @enderror" 
                                    name="last_name" 
                                    value="{{ old('last_name') }}">
                              @error('last_name')
                                  <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                          </div>
                      </div>

                      <div class="form-group">
                          <label for="email">Email</label>
                          <input id="email" type="email" 
                                class="form-control @error('email') is-invalid @enderror" 
                                name="email" 
                                value="{{ old('email') }}">
                          @error('email')
                              <div class="invalid-feedback">{{ $message }}</div>
                          @enderror
                      </div>

                      <div class="row">
                          <div class="form-group col-6">
                              <label for="password" class="d-block">Password</label>
                              <input id="password" type="password" 
                                    class="form-control pwstrength @error('password') is-invalid @enderror" 
                                    data-indicator="pwindicator" name="password">
                              <div id="pwindicator" class="pwindicator">
                                  <div class="bar"></div>
                                  <div class="label"></div>
                              </div>
                              @error('password')
                                  <div class="invalid-feedback">{{ $message }}</div>
                              @enderror
                          </div>
                          <div class="form-group col-6">
                              <label for="password2" class="d-block">Password Confirmation</label>
                              <input id="password2" type="password" class="form-control" name="password_confirmation">
                          </div>
                      </div>

                      <div class="form-group">
                          <label for="role">Role</label>
                          <select id="role" name="role" class="form-control @error('role') is-invalid @enderror" required>
                              <option value="">-- Sélectionner un rôle --</option>
                              <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                              <option value="secretaire" {{ old('role') == 'secretaire' ? 'selected' : '' }}>Secrétaire</option>
                              <option value="prof" {{ old('role') == 'prof' ? 'selected' : '' }}>Professeur</option>
                          </select>
                          @error('role')
                              <div class="invalid-feedback">{{ $message }}</div>
                          @enderror
                      </div>

                      <div class="form-group">
                          <button type="submit" class="btn btn-primary btn-lg btn-block">
                              Register
                          </button>
                      </div>
                  </form>
              </div>
              <div class="mb-4 text-muted text-center">
                Already Registered? <a href="{{ route('login') }}">Login</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
  <!-- General JS Scripts -->
  <script src="{{asset('assets/js/app.min.js')}}"></script>
  <!-- JS Libraies -->
  <script src="{{asset('assets/bundles/jquery-pwstrength/jquery.pwstrength.min.js')}}"></script>
  <script src="{{asset('assets/bundles/jquery-selectric/jquery.selectric.min.js')}}"></script>
  <!-- Page Specific JS File -->
  <script src="{{asset('assets/js/page/auth-register.js')}}"></script>
  <!-- Template JS File -->
  <script src="{{asset('assets/js/scripts.js')}}"></script>
  <!-- Custom JS File -->
  <script src="{{asset('assets/js/custom.js')}}"></script>
</body>


<!-- auth-register.html  21 Nov 2019 04:05:02 GMT -->
</html>