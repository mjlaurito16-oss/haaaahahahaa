<?= $this->extend('theme/template') ?>
<?= $this->section('content') ?>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6"><h1 class="m-0">Teacher Management</h1></div>
      </div>
    </div>
  </div>
  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">List of Teachers</h3>
          <button type="button" class="btn btn-primary float-right" data-toggle="modal" data-target="#AddTeacherModal">
            <i class="fa fa-plus-circle"></i> Add New Teacher
          </button>
        </div>
        <div class="card-body">
          <table id="teacherTable" class="table table-bordered table-striped table-sm">
            <thead>
              <tr>
                <th>No.</th>
                <th>Name</th>
                <th>Birthday</th>
                <th>Address</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Add Modal -->
    <div class="modal fade" id="AddTeacherModal" tabindex="-1" role="dialog">
      <div class="modal-dialog">
        <form id="addTeacherForm">
          <?= csrf_field() ?>
          <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Add Teacher</h5></div>
            <div class="modal-body">
              <div class="form-group"><label>Name</label><input type="text" name="name" class="form-control" required /></div>
              <div class="form-group"><label>Birthday</label><input type="date" name="bday" class="form-control" required /></div>
              <div class="form-group"><label>Address</label><input type="text" name="address" class="form-control" required /></div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary">Save</button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editTeacherModal" tabindex="-1" role="dialog">
      <div class="modal-dialog">
        <form id="editTeacherForm">
          <?= csrf_field() ?>
          <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Edit Teacher</h5></div>
            <div class="modal-body">
              <input type="hidden" id="teacherId" name="id">
              <div class="form-group"><label>Name</label><input type="text" name="name" id="edit_name" class="form-control" required /></div>
              <div class="form-group"><label>Birthday</label><input type="date" name="bday" id="edit_bday" class="form-control" required /></div>
              <div class="form-group"><label>Address</label><input type="text" name="address" id="edit_address" class="form-control" /></div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary">Update</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </section>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script> const baseUrl = "<?= base_url() ?>"; </script>
<script src="<?= base_url('js/teacher/teacher.js') ?>"></script>
<?= $this->endSection() ?>