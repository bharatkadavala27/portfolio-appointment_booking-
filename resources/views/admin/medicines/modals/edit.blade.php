<!-- Edit Medicine Modal -->
<div class="modal fade" id="editMedicineModal" tabindex="-1" aria-labelledby="editMedicineModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editMedicineModalLabel">Edit Medicine</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="editMedicineForm" method="POST" novalidate>
                @csrf
                @method('PUT')

                <div class="modal-body">
                    <!-- Row: Medicine Name + Category -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Medicine Name</label>
                            <input type="text" name="name" id="edit_medicine_name" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label>Category</label>
                            <select name="category_id" id="edit_medicine_category" class="form-control">
                                <option value="">Select Category</option>
                                @foreach($medicineCategories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Row: Type + Price -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Type</label>
                            <select name="type" id="edit_medicine_type" class="form-control">
                                <option value="">Select Type</option>
                                <option value="tablet">Tablet</option>
                                <option value="capsule">Capsule</option>
                                <option value="syrup">Syrup</option>
                                <option value="injection">Injection</option>
                                <option value="ointment">Ointment</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label>Price</label>
                            <input type="number" step="0.01" name="price" id="edit_medicine_price" class="form-control">
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" id="edit_medicine_description" class="form-control" rows="3"></textarea>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-warning">Update Medicine</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- AJAX + Validation Script -->
<script>
    $(document).ready(function () {
        $('.editMedicineBtn').on('click', function () {
            let id = $(this).data('id');

            $.ajax({
                url: '/admin/medicines/' + id,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#edit_medicine_name').val(data.name);
                    $('#edit_medicine_description').val(data.description);
                    $('#edit_medicine_price').val(data.price);

                    $('#edit_medicine_type').val(data.type.toLowerCase());
                    $('#edit_medicine_category').val(data.category_id);

                    $('#editMedicineForm').attr('action', '/admin/medicines/update/' + id);
                    $('#editMedicineModal').modal('show');
                },
                error: function() {
                    alert('Failed to fetch medicine details.');
                }
            });
        });

    });
</script>
