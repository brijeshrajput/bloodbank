@extends('layouts.app')

@section('content')
<div class="row justify-content-center">

    <div class="col-lg-4 col-md-5 col-sm-6 col-xs-7 mb-5">
      <div class="card">
        <div class="card-header title">Add blood group available in your hospital</div>
        <div class="card-body">
          <form action="{{ route('hospital.store_blood_sample') }}" method="POST">
            @csrf
            <select class="form-control" name="blood_type" required>
              <option disabled selected>Blood Group</option>
              <option>A-</option>
              <option>A+</option>
              <option>B-</option>
              <option>B+</option>
              <option>AB-</option>
              <option>AB+</option>
              <option>O-</option>
              <option>O+</option>
            </select><br>
            <input type="number" name="quantity" placeholder="Quantity" class="form-control" required><br>
            <input type="submit" name="add" value="Add" class="btn btn-primary btn-block"><br>
            <a href="{{ route('home') }}" class="float-right" title="click here">Cancel</a>
          </form>
        </div>
      </div>
    </div>

    
    <div class="col-lg-4 col-md-5 col-sm-6 col-xs-7 mb-5">
      <table class="table table-striped table-responsive">
        <th colspan="4" class="title">Blood Bank</th>
        <tr>
          <th>#</th>
          <th>Blood Samples</th>
          <th>Units</th>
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
            <td>{{ $bloodSample->blood_type }}</td>
            <td>{{ $bloodSample->quantity }}</td>
            <td>
                <form action="{{ route('hospital.delete_blood_sample', $bloodSample->id) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to cancel this bloodSample?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
        
        @endif
      </table>
    </div>

</div>
@endsection
