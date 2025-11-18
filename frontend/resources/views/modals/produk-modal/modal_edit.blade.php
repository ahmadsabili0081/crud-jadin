<div class="modal fade" id="produkModalEdit" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="" id="editSubmitProduk">
      <input type="hidden" name="id_produk" id="idProduk">
      <div class="modal-body">
            <div class="form-group">
                <label for="">Produk</label>
                <input type="text" class="form-control" id="produk" name="nama_produk">
            </div>

            <div class="form-group">
                <label for="">Stok</label>
                <input type="text" class="form-control" id="stok" name="stok">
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
