@extends('layouts.chef')
@section('content')

<div class="row justify-content-center">

    <div class="col-md-8">

        <div class="card shadow border-0">

            <div class="card-body">

                <h2 class="mb-4">

                    Add Recipe

                </h2>

          <form method="POST"
      action="/chef/recipes/store"
      enctype="multipart/form-data">

                    @csrf

                    <div class="mb-3">

                        <label>Title</label>

                        <input type="text"
                               name="title"
                               class="form-control">

                    </div>
                    <div class="mb-3">
    <label>Category</label>

    <select name="category_id" class="form-control">
        <option value="">Select Category</option>

        @foreach($categories as $category)
            <option value="{{ $category->id }}">
                {{ $category->name }}
            </option>
        @endforeach

    </select>
</div>
                    <div class="mb-3">

                        <label>Description</label>

                        <textarea name="description"
                                  class="form-control"></textarea>

                    </div>

                    <div class="mb-3">

                        <label>Ingredients</label>

                        <textarea name="ingredients"
                                  class="form-control"></textarea>

                    </div>

                    <div class="mb-3">

                        <label>Instructions</label>

                        <textarea name="instructions"
                                  class="form-control"></textarea>

                    </div>

                    <div class="row">

                        <div class="col-md-6">

                            <div class="mb-3">

                                <label>Cook Time</label>

                                <input type="number"
                                       name="cook_time"
                                       class="form-control">

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="mb-3">

                                <label>Servings</label>

                                <input type="number"
                                       name="servings"
                                       class="form-control">

                            </div>

                        </div>

                    </div>

                    <div class="mb-3">

                        <label>Recipe Image</label>

                        <input type="file"
                               name="image"
                               class="form-control">

                    </div>

                    <div class="mb-3 form-check">

                        <input type="checkbox"
                               name="is_premium"
                               value="1"
                               class="form-check-input">

                        <label class="form-check-label">

                            Premium Recipe

                        </label>

                    </div>

                    <button class="btn btn-primary">

                        Add Recipe

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection