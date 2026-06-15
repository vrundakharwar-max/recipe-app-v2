@extends('layouts.app')

@section('content')

<section class="container-fluid py-5">

    <div class="container">

        <a href="{{ url('/') }}"
           class="btn btn-outline-dark mb-4">
            ← Back
        </a>

        <div class="mb-5">

            <h1 class="display-3 fw-bold">
                {{ $category->name }} Cuisine
            </h1>

            <p class="text-muted fs-5">
                Discover delicious recipes from talented chefs.
            </p>

        </div>

        <div class="row g-4">

            @foreach($subcategories as $sub)

            <div class="col-lg-4 col-md-6">

                <div class="subcategory-card">

                    <img
                        src="https://images.unsplash.com/photo-1513104890138-7c749659a591?w=800"
                        class="subcategory-image">

                    <div class="subcategory-overlay">

                        <h3>
                            {{ $sub->name }}
                        </h3>

                        <p>
                            Explore recipes from multiple chefs
                        </p>

                        <a href="{{ route('category.recipes',$sub->id) }}"
                           class="btn btn-warning">

                            Explore →
                        </a>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</section>

<style>

.subcategory-card{
    position:relative;
    height:350px;
    overflow:hidden;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,.15);
}

.subcategory-image{
    width:100%;
    height:100%;
    object-fit:cover;
}

.subcategory-overlay{
    position:absolute;
    bottom:0;
    left:0;
    right:0;
    padding:25px;
    color:white;
    background:linear-gradient(
        transparent,
        rgba(0,0,0,.85)
    );
}

.subcategory-card:hover{
    transform:translateY(-8px);
    transition:.3s;
}

</style>

@endsection