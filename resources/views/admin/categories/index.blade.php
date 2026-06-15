@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">


<h2 class="fw-bold">

    Category Management

</h2>

<button class="btn btn-primary"
        data-bs-toggle="modal"
        data-bs-target="#addCategoryModal">

    <i class="fa fa-plus"></i>

    Add Category

</button>

</div>

<div class="card shadow border-0">


<div class="card-body">

    <table class="table table-bordered table-hover">

        <thead class="table-dark">

            <tr>

                <th>ID</th>
                <th>Name</th>
                <th>Type</th>
                <th>Parent</th>
                <th width="180">Action</th>

            </tr>

        </thead>

        <tbody>

            @forelse($categories as $category)

            <tr>

                <td>{{ $category->id }}</td>

                <td>{{ $category->name }}</td>

                <td>

                    <span class="badge bg-info">

                        {{ ucfirst($category->type) }}

                    </span>

                </td>

                <td>

                    {{ $category->parent->name ?? 'Main Category' }}

                </td>

                <td>

                    <button class="btn btn-warning btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#editModal{{ $category->id }}">

                        <i class="fa fa-edit"></i>

                    </button>

                    <a href="/admin/categories/delete/{{ $category->id }}"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Delete Category?')">

                        <i class="fa fa-trash"></i>

                    </a>

                </td>

            </tr>

            <!-- Edit Modal -->

            <div class="modal fade"
                 id="editModal{{ $category->id }}">

                <div class="modal-dialog">

                    <div class="modal-content">

                        <form method="POST"
                              action="/admin/categories/update/{{ $category->id }}">

                            @csrf

                            <div class="modal-header">

                                <h5>Edit Category</h5>

                                <button type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal"></button>

                            </div>

                            <div class="modal-body">

                                <input type="text"
                                       name="name"
                                       class="form-control mb-3"
                                       value="{{ $category->name }}">

                                <select name="type"
                                        class="form-control mb-3">

                                    <option value="cuisine">Cuisine</option>

                                    <option value="diet">Diet</option>

                                    <option value="difficulty">Difficulty</option>

                                </select>

                                <select name="parent_id"
                                        class="form-control">

                                    <option value="">

                                        Main Category

                                    </option>

                                    @foreach($parents as $parent)

                                    <option value="{{ $parent->id }}">

                                        {{ $parent->name }}

                                    </option>

                                    @endforeach

                                </select>

                            </div>

                            <div class="modal-footer">

                                <button class="btn btn-primary">

                                    Update

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

            @empty

            <tr>

                <td colspan="5"
                    class="text-center">

                    No Categories Found

                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

    {{ $categories->links() }}

</div>


</div>

<!-- Add Modal -->

<div class="modal fade"
     id="addCategoryModal">

```
<div class="modal-dialog">

    <div class="modal-content">

        <form method="POST"
              action="/admin/categories/store">

            @csrf

            <div class="modal-header">

                <h5>Add Category</h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"></button>

            </div>

            <div class="modal-body">

                <input type="text"
                       name="name"
                       class="form-control mb-3"
                       placeholder="Category Name">

                <select name="type"
                        class="form-control mb-3">

                    <option value="cuisine">

                        Cuisine

                    </option>

                    <option value="diet">

                        Diet

                    </option>

                    <option value="difficulty">

                        Difficulty

                    </option>

                </select>

                <select name="parent_id"
                        class="form-control">

                    <option value="">

                        Main Category

                    </option>

                    @foreach($parents as $parent)

                    <option value="{{ $parent->id }}">

                        {{ $parent->name }}

                    </option>

                    @endforeach

                </select>

            </div>

            <div class="modal-footer">

                <button class="btn btn-success">

                    Save Category

                </button>

            </div>

        </form>

    </div>

</div>

</div>

@endsection
