<?php

use Livewire\Volt\Component;
use App\Models\Recipe;
use App\Models\Category;

new class extends Component
{
    public string $search = '';
    public string $category = '';

    public function getRecipesProperty()
    {
        return Recipe::where('status', 'approved')

            ->when(
                $this->search,
                fn ($q) =>
                    $q->where(
                        'title',
                        'like',
                        '%' . $this->search . '%'
                    )
            )

            ->when(
                $this->category,
                fn ($q) =>
                    $q->whereHas(
                        'category',
                        fn ($cat) =>
                            $cat->where(
                                'slug',
                                $this->category
                            )
                    )
            )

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

        <div class="col-md-6">

            <input
                type="text"
                wire:model.live="search"
                class="form-control"
                placeholder="Search recipes..."
            >

        </div>

        <div class="col-md-4">

            <select
                wire:model.live="category"
                class="form-select"
            >

                <option value="">
                    All Categories
                </option>

                @foreach($this->categories as $cat)

                    <option value="{{ $cat->slug }}">
                        {{ $cat->name }}
                    </option>

                @endforeach

            </select>

        </div>

    </div>

    <div class="row">

        @forelse($this->recipes as $recipe)

            <div class="col-md-3 mb-3">

                <div class="card">

                    <img
                        src="{{ asset('recipes/'.$recipe->cover_image) }}"
                        class="card-img-top"
                    >

                    <div class="card-body">

                        <h6>
                            {{ $recipe->title }}
                        </h6>

                    </div>

                </div>

            </div>

        @empty

            <div class="alert alert-warning">

                No Recipes Found

            </div>

        @endforelse

    </div>

</div>