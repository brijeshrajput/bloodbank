@extends('layouts.app')

@section('content')

<h1>Blood Samples</h1>

@foreach($bloodSamples as $sample)
    <div>
        <h3>Blood Type: {{ $sample->blood_type }}</h3>
        <p>Quantity: {{ $sample->quantity }}</p>
        <p>Hospital: {{ $sample->hospital->user->name }}</p>
        @if($sample->hospital->image_path)
        <img src="{{ Storage::url($sample->hospital->image_path) }}" alt="{{ $sample->hospital->user->name }}">
        @endif
        @auth
            @if(Auth::user()->user_type == 'receiver' && Auth::user()->blood_group == $sample->blood_type)
                <form method="POST" action="{{ route('blood_sample.request', $sample->id) }}">
                    @csrf
                    <button type="submit">Request Sample</button>
                </form>
            @endif
        @endauth
    </div>
@endforeach
@endsection
