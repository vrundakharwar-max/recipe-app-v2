<?php

use Livewire\Volt\Component;
use App\Models\Recipe;
use App\Models\Category;

new class extends Component
{
    public $search = '';
    public $category = '';

    public function getRecipesProperty()
    {
        return Recipe::with(['category', 'user'])
            ->where('status', 'approved')
            ->when($this->search, function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%');
            })
            ->when($this->category, function ($q) {
                $q->whereHas('category', function ($cat) {
                    $cat->where('slug', $this->category);
                });
            })
            ->latest()
            ->get();
    }

    public function getCategoriesProperty()
    {
        return Category::all();
    }
};

?>

<div>

    <div class="row mb-4">

        <div class="col-md-8">
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                class="form-control"
                placeholder="Search recipes..."
            >
        </div>

        <div class="col-md-4">
            <select
                wire:model.live="category"
                class="form-select"
            >
                <option value="">All Categories</option>

                @foreach($this->categories as $cat)
                    <option value="{{ $cat->slug }}">
                        {{ $cat->name }}
                    </option>
                @endforeach

            </select>
        </div>

    </div>

    <div class="row g-4">

    @forelse($this->recipes as $recipe)

        <div class="col-sm-6 col-lg-4 col-xl-3"
             data-aos="fade-up"
             data-aos-delay="{{ ($loop->index % 4) * 80 }}">

            <div class="recipe-card">

                <div class="recipe-img-wrap">

                    <img src="{{ asset('recipes/'.$recipe->cover_image) }}"
                         alt="{{ $recipe->title }}"
                         loading="lazy">

                    <div class="recipe-badges">

                        @if($recipe->is_premium)
                            <span class="badge-premium">
                                ⭐ Premium
                            </span>
                        @endif

                        @if(isset($recipe->created_at) && $recipe->created_at->diffInDays() < 7)
                            <span class="badge-new">
                                New
                            </span>
                        @endif

                        @if($recipe->category)
                            <span class="badge-cat">
                                {{ $recipe->category->name }}
                            </span>
                        @endif

                    </div>

                </div>

                <div class="recipe-card-body">

                    @if($recipe->category)
                        <div class="recipe-cat-tag">
                            {{ $recipe->category->name }}
                        </div>
                    @endif

                    <h5 class="recipe-title">
                        {{ $recipe->title }}
                    </h5>

                    <div class="recipe-meta">

                        @if($recipe->cook_time)
                            <span class="recipe-meta-item">
                                <i class="bi bi-clock"></i>
                                {{ $recipe->cook_time }} min
                            </span>
                        @endif

                        @if($recipe->servings)
                            <span class="recipe-meta-item">
                                <i class="bi bi-people"></i>
                                {{ $recipe->servings }} srv
                            </span>
                        @endif

                        @if($recipe->difficulty)
                            <span class="diff-pill diff-{{ $recipe->difficulty }}">
                                {{ ucfirst($recipe->difficulty) }}
                            </span>
                        @endif

                    </div>

                    <div class="recipe-card-footer">

                        <div class="author-wrap">

                            <div class="author-avatar-initials">
                                {{ strtoupper(substr($recipe->user?->name ?? 'C',0,2)) }}
                            </div>

                            <span class="author-name">
                                {{ $recipe->user?->name ?? 'Chef' }}
                            </span>

                        </div>

                        <div class="rating">
                            <i class="bi bi-star-fill"></i>
                            {{ number_format($recipe->average_rating ?? 4.8,1) }}
                        </div>

                    </div>

                    <a href="{{ route('recipe.details', $recipe->slug) }}"
                       class="btn-view">
                        <i class="bi bi-arrow-right-circle"></i>
                        View Recipe
                    </a>

                </div>

            </div>

        </div>

    @empty

        <div class="col-12">

            <div class="alert alert-warning">

                No Recipes Found

            </div>

        </div>

    @endforelse

</div>

</div>