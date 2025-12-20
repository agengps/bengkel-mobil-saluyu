@extends('layouts.customer')

@section('title', 'Testimoni')

@section('content')
<h3>Testimoni Pelanggan</h3>
<div class="row mt-3">
    @foreach($testimonials as $testimonial)
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-body">
                <p class="card-text">"{{ $testimonial->content }}"</p>
                <h6 class="card-subtitle text-muted">- {{ $testimonial->customer_name }}</h6>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
