<!-- Edit Medicine Category Modal -->
<div class="modal fade" id="editMedicineCategoryModal" tabindex="-1" aria-labelledby="editMedicineCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editMedicineCategoryModalLabel">Edit Medicine Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editMedicineCategoryForm" method="POST" novalidate>
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Category Name</label>
                        <input type="text" name="name" id="edit_category_name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" id="edit_category_description" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" id="edit_category_status" class="form-select" required>
                            <option value="">-- Select Status --</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                        <div class="invalid-feedback" id="statusError" style="display:none;">
                            Please select a valid status.
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-warning">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- AJAX + Validation Script -->
<script>
    $(document).ready(function () {
        // Button click to fetch medicine category data and open modal
        $('.editMedicineCategoryBtn').on('click', function () {
            let id = $(this).data('id');

            $.ajax({
                url: '/admin/medicine-categories/' + id,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#edit_category_name').val(data.name);
                    $('#edit_category_description').val(data.description);
                    let status = data.status.toLowerCase(); // convert to lowercase
                    $('#edit_category_status').val(status);
                    console.log(data.status);
                    $('#statusError').hide();
                    $('#editMedicineCategoryForm').attr('action', '/admin/medicine-categories/update/' + id);
                    $('#editMedicineCategoryModal').modal('show');
                },
                error: function() {
                    alert('Failed to fetch medicine category details.');
                }
            });
        });

        // Client-side validation for status before submit
        $('#editMedicineCategoryForm').on('submit', function(e) {
            const status = $('#edit_category_status').val();

            if (status !== 'active' && status !== 'inactive') {
                e.preventDefault();
                $('#statusError').show();
                $('#edit_category_status').addClass('is-invalid');
            } else {
                $('#statusError').hide();
                $('#edit_category_status').removeClass('is-invalid');
            }
        });
    });
</script>
