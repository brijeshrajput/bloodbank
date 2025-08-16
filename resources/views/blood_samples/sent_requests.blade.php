@extends('layouts.app')

@section('content')

<table class="table table-responsive table-striped rounded mb-5">
    <tr>
        <th colspan="8" class="title">Sent requests</th>
    </tr>
    <tr>
        <th>#</th>
        <th>Name</th>
        <th>Email</th>
        <th>Address</th>
        <th>Blood Group</th>
        <th>Action</th>
    </tr>

    @if ($requests == null)
          <div>
              <b style="color:white;background-color:red;padding:7px;border-radius: 15px 50px;">You have not requested yet.</b>
            </div>
        @else
        @foreach ($requests as $request)
        <tr>
            <td>{{ $request->id }}</td>
            <td>{{ $request->bloodSample->hospital->user->name }}</td>
            <td>{{ $request->bloodSample->hospital->user->email }}</td>
            <td>{{ $request->bloodSample->hospital->address }}</td>
            <td>{{ $request->bloodSample->blood_type }}</td>
            <td>
                <form action="{{ route('blood_sample.cancel_request', $request->id) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to cancel this request?')">Delete</button>
                </form>
                
            </td>
        </tr>
        @endforeach
        
        @endif

    
</table>

@endsection