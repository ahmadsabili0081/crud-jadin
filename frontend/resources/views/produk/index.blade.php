@extends('Templates.Template')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <button class="btn btn-primary btn-sm btn-add"><i class="fas fa-plus"></i> Tambah Produk</button>
            </div>
            <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="produkTable" style="width: 100%;">
                <thead>
                    <tr>
                    <th class="text-center" style="width: 15px;">
                        No
                    </th>
                    <th>Nama Produk</th>
                    <th>Stok</th>
                    <th style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
                </table>
            </div>
            </div>
        </div>
    </div>
</div>

@include('modals.produk-modal.modal')
@include('modals.produk-modal.modal_edit')

@section('stylesheet')
<style>
    .modal-backdrop{
        display: none;
    }
</style>
@endsection

@section('script')
<script>
$(document).ready(function(e) {
    const BASE_API = "http://localhost:4000/produk";

    $('#produkTable').DataTable({
       processing : true,
       ajax : {
         url : BASE_API,
         dataSrc : function(response){
            return response.data;
         }
       },
       columns : [
        {
            data : null,
            sortable : false,
            render : function(data, row, index, meta){
                return meta.row + meta.settings._iDisplayStart + 1;
            }
        },
        {data : "nama_produk"},
        {data : "stok"},
        {
            data : null,
            sortable : false,
            render : function(data, row){
                return `<button class="btn btn-warning btn-sm btn-edit" data-idProduk="${data.id_produk}"><i class="fas fa-pencil-alt"></i></button>
                        <button class="btn btn-danger btn-sm btn-hapus" data-idProduk="${data.id_produk}"><i class="fas fa-trash-alt"></i></button>
                `
            }
        }
       ]

    });

    $('.btn-add').on('click', function(e) {
        e.preventDefault();

        let modal = $('#produkModal');
        modal.modal('show');
        modal.find('#exampleModalLabel').text('Produk');
        modal.find('.btn-cancel').text('Batal');
        modal.find('.btn-save').text('Simpan');

        $('#submitProduk').on('submit', function(e) {
            e.preventDefault();
            let form = this;
            let data = {
                nama_produk : $('#produk').val(),
                stok : $('#stok').val(),
            }
            $.ajax({
                url : BASE_API,
                method : "POST",
                contentType : "application/json",
                data : JSON.stringify(data),
                success : function(response){
                    console.log(response)
                    $(form)[0].reset();
                    if(response.responseCode == 200){
                        $('#produkTable').DataTable().ajax.reload();
                        modal.modal('hide');
                        alert(`${response.responseMessage}`);
                    }else{
                        $('#produkTable').DataTable.ajax.reload();
                        modal.modal('hide');
                        alert(`${response.responseMessage}`);
                    }
                },
                error : function(err){
                    console.log(err);
                }
            })
        })
    })

    $(document).on('click', '.btn-edit', function(e){
        e.preventDefault();
         let idProduk = $(this).data('idproduk');

        $.ajax({
            url : `${BASE_API}/${idProduk}`,
            method : "GET",
            data : JSON.stringify({idProduk}),
            contentType : 'application/json',
            success : function(response){
                if(response.responseCode == 200){
                    let modal = $('#produkModalEdit');
                    modal.modal('show');
                    modal.find('#exampleModalLabel').text(' Edit Produk');
                    modal.find('.btn-cancel').text('Batal');
                    modal.find('.btn-save').text('Simpan');

                    modal.find('#produk').val(response.data.nama_produk);
                    modal.find('#idProduk').val(response.data.id_produk);
                    modal.find('#stok').val(response.data.stok);
                }
            }
        })
    })

    $('#editSubmitProduk').on('submit', function(e) {
        e.preventDefault();

         let form = this;
         let modal = $('#produkModalEdit');
         let idProduk = $(form).find('#idProduk').val();
         let data = {
            nama_produk : $(form).find('#produk').val(),
            stok : $(form).find('#stok').val(),
         }
        $.ajax({
            url : `${BASE_API}/${idProduk}`,
            method : "PUT",
            contentType : "application/json",
            data : JSON.stringify(data),
            success : function(response){
                $(form)[0].reset();
                if(response.responseCode == 200){
                    $('#produkTable').DataTable().ajax.reload();
                    modal.modal('hide');
                    alert(`${response.responseMessage}`);
                }else{
                    $('#produkTable').DataTable.ajax.reload();
                    modal.modal('hide');
                    alert(`${response.responseMessage}`);
                }
            },
            error : function(err){
                console.log(err);
            }
        });
    });

    $(document).on('click', '.btn-hapus', function(e) {
        e.preventDefault();
        let idProduk = $(this).data('idproduk');

        if(!confirm("Apakah anda yakin ingin menghapus data?")) return;

        $.ajax({
            url : `${BASE_API}/${idProduk}`,
            method : "DELETE",
            data : JSON.stringify({idProduk}),
            contentType : 'application/json',
            success : function(response){
                if(response.responseCode == 200){
                    $('#produkTable').DataTable().ajax.reload();
                    alert(`${response.responseMessage}`);
                }else{
                    $('#produkTable').DataTable().ajax.reload();
                    alert(`${response.responseMessage}`);
                }
            },
            error : function(err){
                $('#produkTable').DataTable().ajax.reload();
                alert(`${err.responseText}`)
            }
        })
    })
});
</script>
@endsection
@endsection
