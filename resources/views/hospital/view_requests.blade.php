@extends('layouts.app')

@section('content')
    <table class="table table-responsive table-striped rounded mb-5">
        <tr>
            <th colspan="9" class="title">Blood requests</th>
        </tr>
        <tr>
            <th>#</th>
            <th>Blood Group</th>
            <th>Receiver</th>
            <th colspan="2">Action</th>
        </tr>

        @if ($requests == null)
            <div>
                <b style="color:white;background-color:red;padding:7px;border-radius: 15px 50px;">No one has requested
                    yet.</b>
            </div>
        @else
            @foreach ($requests as $sample)
                @foreach ($sample->requests as $request)
                    <tr>
                        <td>{{ $request->id }}</td>
                        <td>{{ $sample->blood_type }}</td>
                        <td>{{ $request->receiver->name }}</td>
                        <td>
                            <form method="POST" action="{{ route('hospital.handle_request', $request->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-success" name="action" value="confirm">Confirm</button>
                                <button type="submit" class="btn btn-info" name="action" value="delete">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            @endforeach
        @endif

    </table>
@endsection
