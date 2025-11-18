@extends('templates.Template')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <button class="btn btn-primary btn-sm btn-add"><i class="fas fa-plus"></i> Tambah Serial Number</button>
            </div>
            <div class="card-body">
            <div class="table-responsive" style="width: 100%;">
                <table class="table table-striped" id="serialNumberTable">
                <thead>
                    <tr>
                    <th class="text-center" style="width: 15px;">
                        No
                    </th>
                    <th>Produk</th>
                    <th>Serial Number</th>
                    <th>Status Mesin</th>
                    <th>Lokasi Mesin</th>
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

@include('modals.serial-number.modal')
@include('modals.serial-number.modal_edit')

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
     const BASE_API = "http://localhost:4000/serialnumber";
     const BASE_API_PRODUK = "http://localhost:4000/produk";

    $('#serialNumberTable').DataTable({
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
        {data : "produk"},
        {data : "serial_number"},
        {data : "status_mesin"},
        {data : "lokasi_mesin"},
        {
            data : null,
            sortable : false,
            render : function(data, row){
                return `<button class="btn btn-warning btn-sm btn-edit" data-idmesin="${data.id_mesin}"><i class="fas fa-pencil-alt"></i></button>
                        <button class="btn btn-danger btn-sm btn-hapus" data-idmesin="${data.id_mesin}"><i class="fas fa-trash-alt"></i></button>
                `
            }
        }
       ]

    });

    let SelectBefor = ``;
    function loadSelect(){
        $.ajax({
        url: BASE_API_PRODUK,
        type: "GET",
        success: function (res) {
                let select = $("#select-produk");
                select.empty();
                select.append(`<option value="">-- Pilih Produk --</option>`);
                SelectBefor = res.data;
                res.data.forEach(p => {
                    select.append(`
                        <option value="${p.id_produk}">
                            ${p.nama_produk}
                        </option>
                    `);
                });
            }
        });
    }
    loadSelect()

    $('.btn-add').on('click', function(e) {
        e.preventDefault();

        let modal = $('#serialNumber');
        modal.modal('show');
        modal.find('#exampleModalLabel').text('Tambah Serial Number');
        modal.find('.btn-cancel').text('Batal');
        modal.find('.btn-save').text('Simpan');
    });


    $('#submitSerialNumber').on('submit', function(e) {
        e.preventDefault();
        let form = this;
        let modal = $('#serialNumber');

        let data = {
            id_produk : $(form).find('#select-produk').val(),
            produk : $(form).find('#produk').val(),
            serial_number : $(form).find('#serialNumber').val(),
            status_mesin : $(form).find('#statusMesin').val(),
            lokasi_mesin : $(form).find('#lokasiMesin').val(),
        }
        $.ajax({
            url : BASE_API,
            method : "POST",
            contentType : "application/json",
            data : JSON.stringify(data),
            beforeSend : function(response){
                $(form).find('select, button, input').prop('disabled', true);
            },
            success : function(response){
                $(form)[0].reset();
                if(response.responseCode == 200){
                    $(form).find('select, button, input').prop('disabled', false);
                    $('#serialNumberTable').DataTable().ajax.reload();
                    modal.modal('hide');
                    alert(`${response.responseMessage}`);
                }else{
                    $(form).find('select, button, input').prop('disabled', false);
                    $('#serialNumberTable').DataTable.ajax.reload();
                    modal.modal('hide');
                    alert(`${response.responseMessage}`);
                }
            },
            error : function(err){
                $(form).find('select, button, input').prop('disabled', false);
                console.log(err);
            }
        })
    })

    $(document).on('click', '.btn-edit', function(e){
        e.preventDefault();
         let idMesin = $(this).data('idmesin');

        $.ajax({
            url : `${BASE_API}/${idMesin}`,
            method : "GET",
            data : JSON.stringify({idMesin}),
            contentType : 'application/json',
            beforeSend : function(res){
                let select = $("#select-produk-edit");
                select.empty();
                select.append(`<option value="">-- Pilih Produk --</option>`);
                SelectBefor.forEach(p => {
                    select.append(`
                        <option value="${p.id_produk}">
                            ${p.nama_produk}
                        </option>
                    `);
                });
            },
            success : function(response){
                if(response.responseCode == 200){
                    let modal = $('#SerialNumberEdit');
                    modal.modal('show');
                    modal.find('#exampleModalLabel').text(' Edit Produk');
                    modal.find('.btn-cancel').text('Batal');
                    modal.find('.btn-save').text('Simpan');

                    modal.find('.idMesin').val(response.data.id_mesin);
                    modal.find('#select-produk-edit').val(response.data.id_produk).trigger('change');
                    modal.find('#produk').val(response.data.produk);
                    modal.find('#serialNumber').val(response.data.serial_number);
                    modal.find('#statusMesin').val(response.data.status_mesin);
                    modal.find('#lokasiMesin').val(response.data.lokasi_mesin);
                }
            }
        })
    })

     $('#submitSerialNumberEdit').on('submit', function(e) {
        e.preventDefault();

         let form = this;
         let modal = $('#SerialNumberEdit');
         let idMesin = $(form).find('.idMesin').val();
         let data = {
            id_produk : $(form).find('#select-produk-edit').val(),
            produk : $(form).find('#produk').val(),
            serial_number : $(form).find('#serialNumber').val(),
            status_mesin : $(form).find('#statusMesin').val(),
            lokasi_mesin : $(form).find('#lokasiMesin').val(),
        }
        $.ajax({
            url : `${BASE_API}/${idMesin}`,
            method : "PUT",
            contentType : "application/json",
            data : JSON.stringify(data),
            success : function(response){
                $(form)[0].reset();
                if(response.responseCode == 200){
                    $('#serialNumberTable').DataTable().ajax.reload();
                    modal.modal('hide');
                    alert(`${response.responseMessage}`);
                }else{
                    $('#serialNumberTable').DataTable.ajax.reload();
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
        let idMesin = $(this).data('idmesin');
        if(!confirm("Apakah anda yakin ingin menghapus data?")) return;

        $.ajax({
            url : `${BASE_API}/${idMesin}`,
            method : "DELETE",
            data : JSON.stringify({idMesin}),
            contentType : 'application/json',
            success : function(response){
                if(response.responseCode == 200){
                    $('#serialNumberTable').DataTable().ajax.reload();
                    alert(`${response.responseMessage}`);
                }else{
                    $('#serialNumberTable').DataTable().ajax.reload();
                    alert(`${response.responseMessage}`);
                }
            },
            error : function(err){
                $('#serialNumberTable').DataTable().ajax.reload();
               console.log(err)
            }
        })
    })
});
</script>
@endsection
@endsection
