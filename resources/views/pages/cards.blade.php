@extends('layouts.app')

@section('content')
<h2 class="mb-4">Our Cards</h2>

<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card shadow">
            <img src="https://via.placeholder.com/300x150" class="card-img-top" alt="Card 1">
            <div class="card-body">
                <h5 class="card-title">Card Title 1</h5>
                <p class="card-text">This is a description for Card 1.</p>
                <a href="#" class="btn btn-primary">Learn More</a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card shadow">
            <img src="https://via.placeholder.com/300x150" class="card-img-top" alt="Card 2">
            <div class="card-body">
                <h5 class="card-title">Card Title 2</h5>
                <p class="card-text">This is a description for Card 2.</p>
                <a href="#" class="btn btn-primary">Learn More</a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card shadow">
            <img src="https://via.placeholder.com/300x150" class="card-img-top" alt="Card 3">
            <div class="card-body">
                <h5 class="card-title">Card Title 3</h5>
                <p class="card-text">This is a description for Card 3.</p>
                <a href="#" class="btn btn-primary">Learn More</a>
            </div>
        </div>
    </div>
</div>
@endsection
