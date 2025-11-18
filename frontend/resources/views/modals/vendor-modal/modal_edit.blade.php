<div class="modal fade" id="vendorModalEdit" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="" id="submitVendorEdit">
        <input type="hidden" class="idVendor">
      <div class="modal-body">
            <div class="form-group">
                <label for="">Nama Vendor</label>
                <input type="text" class="form-control" id="namaVendor" name="nama_vendor">
            </div>

            <div class="form-group">
                <label for="">Status Vendor</label>
                <input type="text" class="form-control" id="statusVendor" name="status_vendor">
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
