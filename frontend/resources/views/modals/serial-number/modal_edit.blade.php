<div class="modal fade" id="SerialNumberEdit" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="" id="submitSerialNumberEdit">
        <input type="hidden" class="idMesin" >
      <div class="modal-body">
            <div class="form-group">
                <label for="">Produk</label>
                <select name="id_produk" id="select-produk-edit" class="form-control">
                    <option value=""></option>
                </select>
            </div>

             <div class="form-group">
                <label for="">Nama Produk</label>
                <input type="text" class="form-control" id="produk" name="produk">

            </div>

            <div class="form-group">
                <label for="">Serial Number</label>
                <input type="text" class="form-control" id="serialNumber" name="serial_number">
            </div>

            <div class="form-group">
                <label for="">Status Mesin</label>
                <input type="text" class="form-control" id="statusMesin" name="status_mesin">
            </div>

             <div class="form-group">
                <label for="">Lokasi Mesin</label>
                <input type="text" class="form-control" id="lokasiMesin" name="lokasi_mesin">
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
