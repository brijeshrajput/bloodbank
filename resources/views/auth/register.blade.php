@extends('layouts.app')

@section('content')

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-4 col-md-5 col-sm-6 col-xs-7 mb-5">
            <div class="card rounded">
                <ul class="nav nav-tabs justify-content-center bg-light" style="padding: 20px">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#hospitals">Hospitals</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#receivers">Receivers</a>
                    </li>
                </ul>

                <div class="tab-content">

                    <div class="tab-pane container active" id="hospitals">

                        <form action="{{ route('register') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="user_type" value="hospital">
                            <input type="text" name="name" placeholder="Hospital Name" class="form-control mb-3"
                                required>
                            <input type="email" name="email" placeholder="Hospital Email" class="form-control mb-3"
                                required>
                            <input type="text" name="address" placeholder="Hospital Address" class="form-control mb-3"
                                required>
                            <input type="text" name="state" placeholder="Hospital State" class="form-control mb-3"
                                required>
                            <input type="password" name="password" placeholder="Enter Password"
                                class="form-control mb-3" required minlength="6">
                            <input type="password" name="password_confirmation" placeholder="Confirm Password"
                                class="form-control mb-3" required minlength="6">
                            <input type="file" name="image" class="form-control mb-3">
                            <input type="submit" name="register" value="Register" class="btn btn-primary btn-block mb-4">
                        </form>

                    </div>


                    <div class="tab-pane container fade" id="receivers">

                        <form action="{{ route('register') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="user_type" value="receiver">
                            <input type="text" name="name" placeholder="Receiver Name" class="form-control mb-3"
                                required>
                            <input type="email" name="email" placeholder="Receiver Email" class="form-control mb-3"
                                required>
                            <input type="password" name="password" placeholder="Enter Password"
                                class="form-control mb-3" required minlength="6">
                            <input type="password" name="password_confirmation" placeholder="Confirm Password"
                                class="form-control mb-3" required minlength="6">
                            <select name="rbg" class="form-control mb-3" required>
                                <option disabled="" selected="">Blood Group</option>
                                <option value="A+">A+</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B-">B-</option>
                                <option value="AB+">AB+</option>
                                <option value="AB-">AB-</option>
                                <option value="O+">O+</option>
                                <option value="O-">O-</option>
                            </select>
                            
                            <input type="submit" name="register" value="Register" class="btn btn-primary btn-block mb-4">

                        </form>

                    </div>
                </div>
                <a href="{{ route('login') }}" class="text-center mb-4" title="Click here">Already have account?</a>
            </div>
        </div>
    </div>
    
@endsection
