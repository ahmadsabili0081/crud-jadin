@extends('templates.Template')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <button class="btn btn-primary btn-sm btn-add"><i class="fas fa-plus"></i> Tambah Vendor</button>
            </div>
            <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="vendorTable" style="width: 100%;">
                <thead>
                    <tr>
                    <th class="text-center" style="width: 15px;">
                        No
                    </th>
                    <th>Nama Vendor</th>
                    <th>Status Vendor</th>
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

@include('modals.vendor-modal.modal')
@include('modals.vendor-modal.modal_edit')

@section('stylesheet')
<style>
    .modal-backdrop{
        display: none;
    }
</style>
@endsection

@section('script')
<script>
$(document).ready(function() {
    let BASE_API_VENDOR = "http://localhost:4000/vendor";

    $('#vendorTable').DataTable({
        processing : true,
        ajax : {
            url : BASE_API_VENDOR,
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
                },
            },
            { data : "nama_vendor"},
            { data : "status_vendor"},
            {
                data : null,
                sortable : false,
                render : function(data, row){
                    return `<button class="btn btn-warning btn-sm btn-edit" data-idvendor="${data.id_vendor}"><i class="fas fa-pencil-alt"></i></button>
                            <button class="btn btn-danger btn-sm btn-hapus" data-idvendor="${data.id_vendor}"><i class="fas fa-trash-alt"></i></button>
                    `
                }
            }
        ]
    });

    $('.btn-add').on('click', function(e) {
        e.preventDefault();

        let modal = $('#vendorModal');
        modal.modal('show');
        modal.find('#exampleModalLabel').text('Tambah Vendor');
        modal.find('.btn-cancel').text('Batal');
        modal.find('.btn-save').text('Simpan');
    });

    $('#submitVendor').on('submit', function(e) {
        e.preventDefault();
        let modal = $('#vendorModal');
        let form = this;
        let data = {
            nama_vendor : $('#namaVendor').val(),
            status_vendor : $('#statusVendor').val(),
        }
        $.ajax({
            url : BASE_API_VENDOR,
            method : "POST",
            contentType : "application/json",
            data : JSON.stringify(data),
            success : function(response){
                console.log(response)
                $(form)[0].reset();
                if(response.responseCode == 200){
                    $('#vendorTable').DataTable().ajax.reload();
                    modal.modal('hide');
                    alert(`${response.responseMessage}`);
                }else{
                    $('#vendorTable').DataTable.ajax.reload();
                    modal.modal('hide');
                    alert(`${response.responseMessage}`);
                }
            },
            error : function(err){
                alert(`${err.responseText}`)
            }
        });
    });

    $(document).on('click', '.btn-edit', function(e){
        e.preventDefault();
         let idMesin = $(this).data('idvendor');

        $.ajax({
            url : `${BASE_API_VENDOR}/${idMesin}`,
            method : "GET",
            data : JSON.stringify({idMesin}),
            contentType : 'application/json',
            success : function(response){
                if(response.responseCode == 200){
                    let modal = $('#vendorModalEdit');
                    modal.modal('show');
                    modal.find('#exampleModalLabel').text(' Edit Vendor');
                    modal.find('.btn-cancel').text('Batal');
                    modal.find('.btn-save').text('Simpan');

                    modal.find('.idVendor').val(response.data.id_vendor);
                    modal.find('#namaVendor').val(response.data.nama_vendor);
                    modal.find('#statusVendor').val(response.data.status_vendor);
                }
            }
        })
    });

    $('#submitVendorEdit').on('submit', function(e) {
        e.preventDefault();

         let form = this;
         let modal = $('#vendorModalEdit');
         let idvendor = $(form).find('.idVendor').val();
         let data = {
            nama_vendor : $(form).find('#namaVendor').val(),
            status_vendor : $(form).find('#statusVendor').val(),
         }
        $.ajax({
            url : `${BASE_API_VENDOR}/${idvendor}`,
            method : "PUT",
            contentType : "application/json",
            data : JSON.stringify(data),
            success : function(response){
                $(form)[0].reset();
                if(response.responseCode == 200){
                    $('#vendorTable').DataTable().ajax.reload();
                    modal.modal('hide');
                    alert(`${response.responseMessage}`);
                }else{
                    $('#vendorTable').DataTable.ajax.reload();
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
        let idVendor = $(this).data('idvendor');

        if(!confirm("Apakah anda yakin ingin menghapus data?")) return;

        $.ajax({
            url : `${BASE_API_VENDOR}/${idVendor}`,
            method : "DELETE",
            data : JSON.stringify({idVendor}),
            contentType : 'application/json',
            success : function(response){
                if(response.responseCode == 200){
                    $('#vendorTable').DataTable().ajax.reload();
                    alert(`${response.responseMessage}`);
                }else{
                    $('#vendorTable').DataTable().ajax.reload();
                    alert(`${response.responseMessage}`);
                }
            },
            error : function(err){
                $('#vendorTable').DataTable().ajax.reload();
                alert(`${err.responseText}`)
            }
        })
    })
});
</script>
@endsection
@endsection
