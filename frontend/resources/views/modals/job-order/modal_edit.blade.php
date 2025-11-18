<div class="modal fade" id="jobOrderModalEdit" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="" id="submitJobOrderEdit">
        <input type="hidden" class="idJob">
      <div class="modal-body">
            <div class="form-group">
                <label for="">Jenis Job</label>
                <input type="text" class="form-control" id="jenisJob" name="jenis_job">
            </div>

            <div class="form-group">
                <label for="">Kode Job</label>
                <input type="text" class="form-control" id="kodeJob" name="kode_job">
            </div>

            <div class="form-group">
                <label for="">Vendor</label>
                <select name="vendor" id="select-vendor-edit" class="form-control">
                </select>
            </div>

            <div class="form-group">
                <label for="">Tanggal Terima Job</label>
                <input type="date" class="form-control" id="tglTerimaJob" name="tgl_terima_job">
            </div>

             <div class="form-group">
                <label for="">Priority</label>
                <input type="text" class="form-control" id="priority" name="priority">
            </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-cancel" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary btn-save">Save changes</button>
      </div>
      </form>
    </div>
  </div>
</div>
