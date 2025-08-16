@extends('layouts.app')

@section('content')

<div class="row col-lg-8 col-md-8 col-sm-12 mb-3">
    <form method="get" action="" style="margin-top:-20px; ">
        <label class="font-weight-bolder">Select Blood Group:</label>
        <select name="search" class="form-control">
            <option value="">All</option>
            <option value="A+">A+</option>
            <option value="A-">A-</option>
            <option value="B+">B+</option>
            <option value="B-">B-</option>
            <option value="AB+">AB+</option>
            <option value="AB-">AB-</option>
            <option value="O+">O+</option>
            <option value="O-">O-</option>
        </select><br>
        <a href="{{ route('hospital.blood_samples') }}" class="btn btn-info mr-4"> Reset</a>
        <input type="submit" name="submit" class="btn btn-info" value="search">
    </form>
</div>

<table class="table table-responsive table-striped rounded mb-5">
    <tr>
        <th colspan="7" class="title">Available Blood Samples</th>
    </tr>
    <tr>
        <th>#</th>
        <th>Profile</th>
        <th>Hospital Name</th>
        <th>Hospital Email</th>
        <th>Hospital Address</th>
        <th>State</th>
        <th>Blood Group</th>
        <th>Quantity</th>
        <th>Action</th>
    </tr>

    @if ($bloodSamples == null)
          <div>
              <b style="color:white;background-color:red;padding:7px;border-radius: 15px 50px;">Nothing to show.</b>
            </div>
        @else
        @foreach ($bloodSamples as $bloodSample)
        <tr>
            <td>{{ $bloodSample->id }}</td>
            <td>
                @php
                $image = $bloodSample->hospital->image_path;
                $img_path = $image ?? asset('image/hospital.png');
                if ($image != null){
                    $img_path = asset(str_replace('public', 'storage', $img_path));
                }
                @endphp
                <img src="{{ $img_path }}" width="30" height="30" class="rounded-circle">
            </td>
            <td>{{ $bloodSample->hospital->user->name }}</td>
            <td>{{ $bloodSample->hospital->user->email }}</td>
            <td>{{ $bloodSample->hospital->address }}</td>
            <td>{{ $bloodSample->hospital->state }}</td>
            <td>{{ $bloodSample->blood_type }}</td>
            <td>{{ $bloodSample->quantity }}</td>
            <td>
                @auth
                @if (Auth::user()->user_type == 'receiver')
                <form action="{{ route('blood_sample.request', $bloodSample->id) }}" method="post">
                    @csrf
                    <input type="hidden" name="hospital_id" value="{{ $bloodSample->hospital->id }}">
                    <input type="hidden" name="id" value="{{ $bloodSample->id }}">
                    <input type="hidden" name="receiver_id" value="{{ Auth::user()->id }}">
                    <input type="submit" name="Request Sample" value="Request" class="btn btn-info">
                </form>
                @else
                 <p class="text-danger">Only receiver can request</p>
                @endif
                @endauth
            </td>
        </tr>
        @endforeach
        
        @endif

</table>
@endsection
