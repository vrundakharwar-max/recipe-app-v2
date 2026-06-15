@extends('layouts.app')

@section('content')

<div class="container py-5">


<div class="row align-items-center mb-4">

    <div class="col-md-8">

        <input type="text"
               id="recipeSearch"
               class="form-control form-control-lg"
               placeholder="🔍 Search Recipes...">

    </div>

    <div class="col-md-4">

        <select id="premiumFilter"
                class="form-select form-select-lg">

            <option value="">
                All Recipes
            </option>

            <option value="free">
                Free Recipes
            </option>

            <option value="premium">
                Premium Recipes
            </option>

        </select>

    </div>

</div>

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h1 class="fw-bold">
            {{ $category->name }} Recipes
        </h1>

        <p class="text-muted">
            Discover recipes shared by talented chefs
        </p>

    </div>

    <span class="badge bg-dark fs-6">
        {{ $recipes->count() }} Recipes
    </span>

</div>

<div class="row">

    @forelse($recipes as $recipe)

    <div class="col-lg-4 col-md-6 mb-4 recipe-item"
         data-premium="{{ $recipe->is_premium ? 'premium' : 'free' }}">

        <div class="card recipe-card border-0 shadow-sm h-100">

            <img src="{{ asset('recipes/' . $recipe->cover_image) }}"
     alt="{{ $recipe->title }}"
                 class="card-img-top"
                 height="250"
                 style="object-fit:cover;">

            <div class="card-body">

                <div class="d-flex justify-content-between mb-2">

                    <span class="badge bg-primary">
                        {{ $recipe->category->name ?? 'Category' }}
                    </span>

                    @if($recipe->is_premium)

                        <span class="badge bg-warning text-dark">
                            Premium
                        </span>

                    @else

                        <span class="badge bg-success">
                            Free
                        </span>

                    @endif

                </div>

                <h4 class="fw-bold">
                    {{ $recipe->title }}
                </h4>

                <p class="text-muted mb-2">
                    👨‍🍳 {{ $recipe->user->name ?? 'Chef' }}
                </p>

                <div class="small text-muted mb-3">

                    ⏱ {{ $recipe->cook_time ?? 0 }} mins

                    &nbsp;&nbsp;

                    🍽 {{ $recipe->servings ?? 0 }} servings

                </div>

                <a href="{{ route('recipe.details',$recipe->slug) }}"
                   class="btn btn-dark w-100">

                    View Recipe →

                </a>

            </div>

        </div>

    </div>

    @empty

    <div class="col-12">

        <div class="alert alert-warning text-center">

            No Recipes Found

        </div>

    </div>

    @endforelse

</div>


</div>

<style>

.recipe-card{
    border-radius:20px;
    overflow:hidden;
    transition:.3s;
}

.recipe-card:hover{
    transform:translateY(-10px);
}

.card-img-top{
    border-bottom:1px solid #eee;
}

</style>

<script>

const searchInput =
document.getElementById('recipeSearch');

const premiumFilter =
document.getElementById('premiumFilter');

function filterRecipes()
{
    let search =
        searchInput.value.toLowerCase();

    let premium =
        premiumFilter.value;

    document
    .querySelectorAll('.recipe-item')
    .forEach(card => {

        let text =
            card.innerText.toLowerCase();

        let type =
            card.dataset.premium;

        let matchesSearch =
            text.includes(search);

        let matchesPremium =
            premium === ''
            || type === premium;

        card.style.display =
            matchesSearch && matchesPremium
            ? 'block'
            : 'none';
    });
}

searchInput.addEventListener(
    'keyup',
    filterRecipes
);

premiumFilter.addEventListener(
    'change',
    filterRecipes
);

</script>

@endsection
