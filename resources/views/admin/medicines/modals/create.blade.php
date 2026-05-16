<!-- Add Medicine Modal -->
<div class="modal fade" id="addMedicineModal" tabindex="-1" aria-labelledby="addMedicineModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addMedicineModalLabel">Add Medicine</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ url('admin/medicines/store') }}" method="POST">
                @csrf
                <div class="modal-body">

                    <!-- Row: Category + Medicine Name -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Category</label>
                            <select name="category_id" class="form-control">
                                <option value="" disabled selected>Select Category</option>
                                @foreach($medicineCategories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label>Medicine Name</label>
                            <input type="text" name="name" class="form-control">
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>

                    <!-- Row: Type + Price -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Type</label>
                            <select name="type" class="form-control">
                                <option value="" disabled selected>Select Type</option>
                                <option value="tablet">Tablet</option>
                                <option value="capsule">Capsule</option>
                                <option value="syrup">Syrup</option>
                                <option value="injection">Injection</option>
                                <option value="ointment">Ointment</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label>Price</label>
                            <input type="number" name="price" class="form-control" step="0.01">
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Medicine</button>
                </div>
            </form>
        </div>
    </div>
</div>
