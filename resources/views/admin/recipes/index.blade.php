
@extends('layouts.admin')

@section('content')

<div class="card shadow-sm">

    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Recipe Management</h4>
    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Recipe</th>
                    <th>Category</th>
                    <th>Chef</th>
                    <th>Premium</th>
                    <th>Status</th>
                    <th width="220">Action</th>
                </tr>
            </thead>

            <tbody>

            @forelse($recipes as $recipe)

                <tr>

                    <td>{{ $recipe->id }}</td>

                    <td>
                        @if($recipe->cover_image)
                            <img src="{{ asset('recipes/'.$recipe->cover_image) }}"
                                 width="70"
                                 height="70"
                                 style="border-radius:8px;object-fit:cover;">
                        @else
                            <img src="{{ asset('images/no-image.png') }}"
                                 width="70">
                        @endif
                    </td>

                    <td>
                        <strong>{{ $recipe->title }}</strong>
                    </td>

                    <td>
                        {{ $recipe->category->name ?? '-' }}
                    </td>

                    <td>
                        {{ $recipe->user->name ?? '-' }}
                    </td>

                    <td>

                        @if($recipe->is_premium)

                            <span class="badge bg-warning text-dark">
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
                                Pending
                            </span>

                        @endif

                    </td>

                    <td>

                        <button class="btn btn-info btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#viewModal{{ $recipe->id }}">
                            <i class="fa fa-eye"></i>
                        </button>

                        @if($recipe->status != 'approved')
                            <a href="{{ route('admin.recipes.approve',$recipe->id) }}"
                               class="btn btn-success btn-sm">
                                <i class="fa fa-check"></i>
                            </a>
                        @endif

                        @if($recipe->status != 'rejected')
                            <a href="{{ route('admin.recipes.reject',$recipe->id) }}"
                               class="btn btn-warning btn-sm">
                                <i class="fa fa-ban"></i>
                            </a>
                        @endif

                        <a href="{{ route('admin.recipes.delete',$recipe->id) }}"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Delete Recipe?')">
                            <i class="fa fa-trash"></i>
                        </a>

                    </td>

                </tr>

                <!-- View Modal -->
                <div class="modal fade" id="viewModal{{ $recipe->id }}" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">{{ $recipe->title }}</h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>
            </div>

            <div class="modal-body">

                <div class="row">

                    <div class="col-md-5">

                        <img src="{{ asset('recipes/'.$recipe->cover_image) }}"
                             class="img-fluid rounded shadow">

                    </div>

                    <div class="col-md-7">

                        <div class="mb-3">
                            <strong>Chef :</strong>
                            {{ $recipe->user->name ?? '-' }}
                        </div>

                        <div class="mb-3">
                            <strong>Category :</strong>
                            {{ $recipe->category->name ?? '-' }}
                        </div>

                        <div class="mb-3">
                            <strong>Status :</strong>

                            <span class="badge bg-success">
                                {{ ucfirst($recipe->status) }}
                            </span>
                        </div>

                        <div class="mb-3">
                            <strong>Description</strong>

                            <div class="border rounded p-2 mt-2"
                                 style="max-height:120px;overflow:auto;">
                                {{ $recipe->description }}
                            </div>
                        </div>

                        <div class="mb-3">
                            <strong>Ingredients</strong>

                            <div class="border rounded p-2 mt-2"
                                 style="max-height:150px;overflow:auto;">
                                {!! nl2br(e($recipe->ingredients)) !!}
                            </div>
                        </div>

                        <div>
                            <strong>Instructions</strong>

                            <div class="border rounded p-2 mt-2"
                                 style="max-height:180px;overflow:auto;">
                                {!! nl2br(e($recipe->instructions)) !!}
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>
</div>

            @empty

                <tr>
                    <td colspan="8" class="text-center">
                        No Recipes Found
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
