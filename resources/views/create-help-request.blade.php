@extends('layout')

@section('content')
<div class="card">
    <h2>Create Help Request</h2>

    <form method="POST" action="/help-requests/store">
        @csrf

        <label>Category</label>
        <select name="category_id">
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>

        <label>Title</label>
        <input type="text" name="title" placeholder="Enter request title">

        <label>Description</label>
        <textarea name="description" rows="5" placeholder="Describe the needed help"></textarea>

        <label>Status</label>
        <select name="status">
            <option value="pending">pending</option>
            <option value="in_progress">in_progress</option>
            <option value="completed">completed</option>
        </select>

        <label>Location</label>
        <input type="text" name="location" placeholder="Enter location">

        <label>Needed At</label>
        <input type="datetime-local" name="needed_at">

        <button type="submit">Submit Request</button>
    </form>
</div>
@endsection