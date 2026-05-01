@extends('contents.Design')

@section('title', 'Register')

@section('contents')
    <div class="d-flex justify-content-center align-items-center min-vh-100">
        <div class="container" style="max-width: 400px; background-color: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);">
            <h2 class="text-center">Register</h2>

            @if ($errors->any())
                <div class="alert alert-danger mt-3">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ url('/register') }}" class="mt-4">
                @csrf

                <div class="form-group mb-3">
                    <label for="name">Name</label>
                    <input type="text" class="form-control" id="name" name="name" required autofocus>
                </div>
                
                <div class="form-group mb-3">
                    <label for="email">Email address</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>

                <div class="form-group mb-3">
                    <label for="password">Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label for="password_confirmation">Confirm Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                    </div>
                    <a>Already have an account? <a href="{{ route('login') }}" role="button">Log In</a></a>
                </div>

                <button type="submit" class="btn btn-custom-login mb-3">Register</button>
                <a href="{{ url('/') }}" role="button" class="btn btn-custom-back mb-3">Back</a>
            </form>
        </div>
    </div>
@endsection
