@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-4 col-md-5 col-sm-6 col-xs-7 mb-5">

            <div class="card rounded">
                <ul class="nav nav-tabs justify-content-center bg-light" style="padding: 20px;">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#hospitals">Login</a>
                    </li>
                </ul>

                <div class="tab-content">
                    <div class="tab-pane container active" id="hospitals">
                        <form action="{{ route('login') }}" method="POST">
                            @csrf
                            <label class="text-muted font-weight-bold" class="text-muted font-weight-bold">Email</label>
                            <input type="email" name="email" placeholder="Enter Email" class="form-control mb-4">
                            <label class="text-muted font-weight-bold" class="text-muted font-weight-bold">Password</label>
                            <input type="password" name="password" placeholder="Enter Password"
                                class="form-control mb-4">
                            <input type="submit" name="login" value="Login" class="btn btn-primary btn-block mb-4">
                        </form>
                    </div>

                </div>
                <a href="{{ route('register') }}" class="text-center mb-4" title="Click here">Don't have account?</a>
            </div>
        </div>
    </div>
@endsection
