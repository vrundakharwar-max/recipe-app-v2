@extends('layouts.chef')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2 class="fw-bold">
        Recipe Management
    </h2>

    <a href="/chef/recipes/create"
   class="btn btn-primary">

        <i class="fa fa-plus"></i>
        Add Recipe

    </a>

</div>

<div class="card shadow border-0">

    <div class="card-body">

        <table class="table table-bordered table-hover align-middle">

            <thead class="table-dark">

                <tr>

                    <th width="100">Image</th>
                    <th>Title</th>
                    <th>Cook Time</th>
                    <th>Servings</th>
                    <th>Premium</th>
                    <th>Status</th>
                    <th width="250">Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($recipes as $recipe)

                <tr>

                    <td>

                        <img src="/recipes/{{ $recipe->cover_image }}"
                             width="80"
                             height="80"
                             style="object-fit:cover;border-radius:8px;">

                    </td>

                    <td>

                        <strong>{{ $recipe->title }}</strong>

                    </td>

                    <td>

                        {{ $recipe->cook_time }} Min

                    </td>

                    <td>

                        {{ $recipe->servings }}

                    </td>

                    <td>

                        @if($recipe->is_premium)

                            <span class="badge bg-warning">
                                Premium
                            </span>

                        @else

                            <span class="badge bg-success">
                                Free
                            </span>

                        @endif

                    </td>

                    <td>

@if($recipe->status == 'approved')

    <span class="badge bg-success">
        Approved
    </span>

@elseif($recipe->status == 'rejected')

    <span class="badge bg-danger">
        Rejected
    </span>

@else

    <span class="badge bg-warning text-dark">
        Pending Approval
    </span>

@endif

</td>

                    <td>

                        <button
                            class="btn btn-info btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#imageModal{{ $recipe->id }}">

                            <i class="fa fa-eye"></i>

                        </button>

                        <button
                            class="btn btn-warning btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#editModal{{ $recipe->id }}">

                            <i class="fa fa-edit"></i>

                        </button>

                       

                        <a href="/chef/recipes/delete/{{ $recipe->id }}"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Delete Recipe?')">

                            <i class="fa fa-trash"></i>

                        </a>

                    </td>

                </tr>

            

                @empty

                <tr>

                    <td colspan="7" class="text-center">

                        No Recipes Found

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

        <div class="mt-3">

            {{ $recipes->links() }}

        </div>

    </div>

</div>


@foreach($recipes as $recipe)
                <!-- View Modal -->

<div class="modal fade"
     id="imageModal{{ $recipe->id }}"
     tabindex="-1">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header bg-dark text-white">

                <h5 class="modal-title">

                    {{ $recipe->title }}

                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                </button>

            </div>

        
<div class="modal-body">

    <div class="row">

        <div class="col-md-5">

            <img src="/recipes/{{ $recipe->cover_image }}"
                 class="img-fluid rounded shadow">

        </div>

        <div class="col-md-7">

            <div class="mb-3">

                <strong>Recipe :</strong>

                {{ $recipe->title }}

            </div>

            <div class="mb-3">

                <strong>Cook Time :</strong>

                {{ $recipe->cook_time }} Min

            </div>

            <div class="mb-3">

                <strong>Servings :</strong>

                {{ $recipe->servings }}

            </div>

            <div class="mb-3">

                <strong>Recipe Type :</strong>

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

            <div class="mb-3">

                <strong>Status :</strong>

                @if($recipe->status == 'approved')

                    <span class="badge bg-success">
                        Approved
                    </span>

                @elseif($recipe->status == 'rejected')

                    <span class="badge bg-danger">
                        Rejected
                    </span>

                @else

                    <span class="badge bg-warning text-dark">
                        Pending Approval
                    </span>

                @endif

            </div>

            <div class="mb-3">

                <strong>Created :</strong>

                {{ $recipe->created_at->format('d M Y') }}

            </div>

        </div>

    </div>

    <hr>

    <h5>Description</h5>

    <div class="border rounded p-3 mb-3"
         style="max-height:120px;overflow:auto;">

        {{ $recipe->description }}

    </div>

    <h5>Ingredients</h5>

    <div class="border rounded p-3 mb-3"
         style="max-height:150px;overflow:auto;">

        {!! nl2br(e($recipe->ingredients)) !!}

    </div>

    <h5>Instructions</h5>

    <div class="border rounded p-3"
         style="max-height:180px;overflow:auto;">

        {!! nl2br(e($recipe->instructions)) !!}

    </div>

</div>
        </div>
    </div>
</div>

                <!-- Edit Modal -->

                <div class="modal fade"
                     id="editModal{{ $recipe->id }}"
                     tabindex="-1">

                    <div class="modal-dialog modal-lg">

                        <div class="modal-content">

                            <div class="modal-header">

                                <h5 class="modal-title">

                                    Edit Recipe

                                </h5>

                                <button type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal"></button>

                            </div>

                            <form method="POST"
                                  action="/chef/recipes/update/{{ $recipe->id }}" enctype="multipart/form-data">

                                @csrf

                                <div class="modal-body">

                                    <div class="mb-3">

                                        <label>Title</label>

                                        <input type="text"
                                               name="title"
                                               class="form-control"
                                               value="{{ $recipe->title }}">

                                    </div>

                                    <div class="mb-3">

                                        <label>Category</label>

                                        <select name="category_id" class="form-control">
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ $recipe->category_id == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>

                                    </div>

                                    <div class="mb-3">

                                        <label>Description</label>

                                        <textarea name="description"
                                                  class="form-control"
                                                  rows="3">{{ $recipe->description }}</textarea>

                                    </div>

                                    <div class="mb-3">

                                        <label>Ingredients</label>

                                        <textarea name="ingredients"
                                                  class="form-control"
                                                  rows="4">{{ $recipe->ingredients }}</textarea>

                                    </div>

                                    <div class="mb-3">

                                        <label>Instructions</label>

                                        <textarea name="instructions"
                                                  class="form-control"
                                                  rows="4">{{ $recipe->instructions }}</textarea>

                                    </div>

                                    <div class="row">

                                        <div class="col-md-6">

                                            <label>Cook Time</label>

                                            <input type="number"
                                                   name="cook_time"
                                                   class="form-control"
                                                   value="{{ $recipe->cook_time }}">

                                        </div>

                                        <div class="col-md-6">

                                            <label>Servings</label>

                                            <input type="number"
                                                   name="servings"
                                                   class="form-control"
                                                   value="{{ $recipe->servings }}">

                                        </div>

                                    </div>
                                    <div class="mt-4">

    <label class="fw-bold mb-2">
        Current Recipe Image
    </label>

    <div>

        <img src="/recipes/{{ $recipe->cover_image }}"
             width="180"
             height="140"
             class="img-thumbnail"
             style="object-fit:cover;">

    </div>

</div>

<div class="mt-3">

    <label class="fw-bold mb-2">
        Change Recipe Image
    </label>

    <input type="file"
           name="image"
           class="form-control">

</div>

<div class="mt-3">

    <input type="checkbox"
           name="is_premium"
           value="1"
           {{ $recipe->is_premium ? 'checked' : '' }}>

    Premium Recipe

</div>
                                  
                                </div>

                                <div class="modal-footer">

                                    <button type="button"
                                            class="btn btn-secondary"
                                            data-bs-dismiss="modal">

                                        Close

                                    </button>

                                    <button class="btn btn-primary">

                                        Update Recipe

                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>

@endforeach

@endsection