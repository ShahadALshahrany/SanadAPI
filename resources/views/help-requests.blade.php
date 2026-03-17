@extends('layout')

@section('content')
<div class="card">
    <h2>Help Requests</h2>

    @if($requests->count() > 0)
        <ul>
            @foreach($requests as $request)
                <li style="margin-bottom: 15px;">
                    <strong>Title:</strong> {{ $request->title }} <br>
                    <strong>Description:</strong> {{ $request->description }} <br>
                    <strong>Status:</strong> {{ $request->status }} <br>
                    <strong>Location:</strong> {{ $request->location }} <br>
                    <strong>Needed At:</strong> {{ $request->needed_at }}
                </li>
            @endforeach
        </ul>
    @else
        <p>No help requests found.</p>
    @endif
</div>
@endsection