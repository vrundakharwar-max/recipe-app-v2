@extends('layouts.app')

@section('content')

<section class="hero-section">

```
<img src="{{ asset('recipes/'.$recipe->cover_image) }}"
     class="hero-image">

<div class="hero-overlay">

    <div class="container hero-content">

        <span class="hero-category">
            {{ $recipe->category->name ?? 'Recipe' }}
        </span>

        <h1 class="hero-title">
            {{ $recipe->title }}
        </h1>

        <div class="hero-meta">

            <span>
                👨‍🍳 {{ $recipe->user->name }}
            </span>

            <span>
                ⏱ {{ $recipe->cook_time }} Min
            </span>

            <span>
                🍽 {{ $recipe->servings }}
            </span>

            <span>
                👁 {{ $recipe->views ?? 0 }}
            </span>

        </div>

        <div class="hero-buttons">

            <a href="#ingredients"
               class="btn btn-warning btn-lg">
                Start Cooking
            </a>

        </div>

    </div>

</div>
```

</section>

<section class="stats-section">

<div class="container">

<div class="row g-4">

<div class="col-md-3">

<div class="stat-card">

<h2>⏱</h2>

<h4>{{ $recipe->cook_time }}</h4>

<p>Minutes</p>

</div>

</div>

<div class="col-md-3">

<div class="stat-card">

<h2>🍽</h2>

<h4>{{ $recipe->servings }}</h4>

<p>Servings</p>

</div>

</div>

<div class="col-md-3">

<div class="stat-card">

<h2>👁</h2>

<h4>{{ $recipe->views ?? 0 }}</h4>

<p>Views</p>

</div>

</div>

<div class="col-md-3">

<div class="stat-card">

<h2>⭐</h2>

<h4>
{{ $recipe->is_premium ? 'Premium' : 'Free' }}
</h4>

<p>Access</p>

</div>

</div>

</div>

</div>

</section>

<section class="container py-5">

<div class="modern-card mb-4">

<h2>About This Recipe</h2>

<p>
{{ $recipe->description }}
</p>

</div>

<div class="row g-4">

<div class="col-lg-5">

<div class="modern-card"
     id="ingredients">

<h3>
🧂 Ingredients
</h3>

@foreach(explode("\n",$recipe->ingredients) as $item)

<div class="ingredient-item">

✅ {{ $item }}

</div>

@endforeach

</div>

</div>

<div class="col-lg-7">

<div class="modern-card">

<h3>
👨‍🍳 Instructions
</h3>

@foreach(explode("\n",$recipe->instructions) as $key => $step)

<div class="step-box">

<span class="step-number">

{{ $key + 1 }}

</span>

{{ $step }}

</div>

@endforeach

</div>

</div>

</div>

</section>

<section class="chef-section">

<div class="container">

<div class="chef-card">

<div class="chef-avatar">

👨‍🍳

</div>

<h2>

{{ $recipe->user->name }}

</h2>

<p>

Professional Recipe Creator

</p>

<div class="chef-count">

{{ $recipe->user->recipes->count() }}
Recipes Published

</div>

</div>

</div>

</section>

<section class="container py-5">

<h2 class="mb-4">

You May Also Like

</h2>

<div class="row">

@foreach($relatedRecipes as $item)

<div class="col-lg-4 mb-4">

<div class="related-card">

<img src="{{ asset('recipes/'.$item->cover_image) }}">

<div class="p-3">

<h5>

{{ $item->title }}

</h5>

<a href="{{ route('recipe.details',$item->slug) }}"
class="btn btn-dark">

View Recipe

</a>

</div>

</div>

</div>

@endforeach

</div>

</section>

<section class="cta-section">

<div class="container">

<h2>

Ready To Cook?

</h2>

<p>

Follow the steps and enjoy.

</p>

<a href="#ingredients"
class="btn btn-warning btn-lg">

Start Cooking

</a>

</div>

</section>

<style>

body{
background:#f8f6f2;
}

.hero-section{
height:100vh;
position:relative;
overflow:hidden;
}

.hero-image{
width:100%;
height:100%;
object-fit:cover;
}

.hero-overlay{
position:absolute;
inset:0;
background:linear-gradient(
to right,
rgba(0,0,0,.75),
rgba(0,0,0,.4)
);
}

.hero-content{
height:100%;
display:flex;
flex-direction:column;
justify-content:center;
color:white;
}

.hero-category{
background:#ffc107;
padding:10px 18px;
border-radius:50px;
width:max-content;
color:black;
font-weight:700;
}

.hero-title{
font-size:80px;
font-weight:900;
margin:20px 0;
}

.hero-meta{
display:flex;
gap:25px;
flex-wrap:wrap;
font-size:18px;
}

.hero-buttons{
margin-top:30px;
}

.stats-section{
margin-top:-70px;
position:relative;
z-index:5;
}

.stat-card{
background:white;
padding:35px;
border-radius:24px;
text-align:center;
box-shadow:0 15px 40px rgba(0,0,0,.08);
}

.modern-card{
background:white;
padding:35px;
border-radius:24px;
box-shadow:0 15px 40px rgba(0,0,0,.08);
}

.ingredient-item{
padding:14px 0;
border-bottom:1px solid #eee;
}

.step-box{
background:#f5f5f5;
padding:18px;
border-radius:15px;
margin-bottom:15px;
}

.step-number{
background:#ff6b35;
color:white;
padding:8px 14px;
border-radius:50%;
margin-right:10px;
}

.chef-section{
padding:100px 0;
background:#111;
color:white;
text-align:center;
}

.chef-avatar{
font-size:80px;
}

.chef-count{
margin-top:20px;
font-size:20px;
font-weight:700;
}

.related-card{
background:white;
border-radius:24px;
overflow:hidden;
box-shadow:0 15px 40px rgba(0,0,0,.08);
}

.related-card img{
width:100%;
height:250px;
object-fit:cover;
}

.cta-section{
padding:100px 0;
background:#111;
color:white;
text-align:center;
}

@media(max-width:768px){

.hero-title{
font-size:42px;
}

.hero-meta{
font-size:14px;
gap:10px;
}

}

</style>

@endsection
