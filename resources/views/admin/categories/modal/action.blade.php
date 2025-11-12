{{-- edit modal --}}
<div class="modal fade" id="edit-category-{{ $category->id }}">
    <div class="modal-dialog">
        <form action="{{ route('admin.categories.update', $category->id) }}" method="post">
            @csrf
            @method('PATCH')

            <div class="modal-content border-warning">
                <div class="modal-header border-warning">
                    <h3 class="h5 modal-title">
                        <i class="far fa-pen-to-square"></i> Edit Categoty
                    </h3>
                </div>
                <div class="modal-body">
                    <input type="text" name="new_name" id="new_name" class="form-control" placeholder="Category Name" value="{{ $category->name }}">
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-warning btn-sm" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-warning btn-sm">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- delete modal --}}
<div class="modal fade" id="delete-category-{{ $category->id }}">
    <div class="modal-dialog">
        <form action="{{ route('admin.categories.delete', $category->id) }}" method="post">
            @csrf
            @method('DELETE')

            <div class="modal-content border-danger">
                <div class="modal-header border-danger text-danger">
                    <h3 class="h5 modal-title">
                        <i class="fa-solid fa-trash-can"></i> Delete Categoty
                    </h3>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete <strong>{{ $category->name }}</strong> category?</p>
                    <div class="mt-3">This action will affect all the posts under this category. Post without a category will fall under uncategorized.</div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-danger btn-sm" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </div>
            </div>
        </form>
    </div>
</div>