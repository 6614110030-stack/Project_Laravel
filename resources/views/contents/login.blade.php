@extends('contents.Design')

@section('title', 'Login')

@section('contents')
    <div class="d-flex justify-content-center align-items-center min-vh-100">
        <div class="container" style="max-width: 400px; background-color: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);">
            <h2 class="text-center">Login</h2>

            @if ($errors->has('message'))
                <div class="modal fade" id="loginErrorModal" tabindex="-1" aria-labelledby="loginErrorModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="loginErrorModalLabel">
                                    <i class="fas fa-exclamation-circle text-danger me-2"></i> Error!
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                {{ $errors->first('message') }}
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-brown" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            
            @if (session('success'))
                <div class="modal fade" id="loginSuccessModal" tabindex="-1" aria-labelledby="loginSuccessModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="loginSuccessModalLabel">
                                    <i class="fas fa-check-circle text-success me-2"></i> Register Successful
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                {{ session('success') }}
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-brown" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <form method="POST" class="mt-4">
                @csrf
                <div class="form-group mb-3">
                    <label for="email">Email address</label>
                    <input type="email" class="form-control" id="email" name="email" required autofocus>
                </div>

                <div class="form-group mb-3">
                    <label for="password">Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password" name="password" required>
                        <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                            <i class="fa fa-eye" id="togglePasswordIcon"></i>
                        </button>
                    </div>
                    
                        <a>Don't have an account? <a href="{{ route('register') }}" role="button">Sign In</a></a>
                    
                </div>

                <button type="submit" class="btn btn-custom-login mb-3">Login</button>
                <a href="{{ url('/') }}" role="button" class="btn btn-custom-back mb-3">Back</a>
            </form>
        </div> 
    </div>  

    <script>
        // Show the appropriate modal on page load
        document.addEventListener('DOMContentLoaded', function () {
            @if ($errors->has('message'))
                var loginErrorModal = new bootstrap.Modal(document.getElementById('loginErrorModal'));
                loginErrorModal.show();
            @endif

            @if (session('success'))
                var loginSuccessModal = new bootstrap.Modal(document.getElementById('loginSuccessModal'));
                loginSuccessModal.show();
            @endif
        });
    </script>
@endsection
