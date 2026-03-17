@extends('layout')

@section('content')
<div class="card">
    <h2>Register</h2>
    <form>
        <label>Name</label>
        <input type="text" placeholder="Enter your name">

        <label>Email</label>
        <input type="email" placeholder="Enter your email">

        <label>Password</label>
        <input type="password" placeholder="Enter your password">

        <label>Confirm Password</label>
        <input type="password" placeholder="Confirm your password">

        <button type="submit">Register</button>
    </form>
</div>
@endsection