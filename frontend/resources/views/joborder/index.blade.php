@extends('templates.Template')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <button class="btn btn-primary btn-sm btn-add"><i class="fas fa-plus"></i> Tambah Job Order</button>
            </div>
            <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="jobOrderTable" style="width: 100%;">
                <thead>
                    <tr>
                    <th class="text-center" style="width: 15px;">
                        No
                    </th>
                    <th>Jenis Job</th>
                    <th>Kode Job</th>
                    <th>Vendor</th>
                    <th>Tanggal Terima Job</th>
                    <th>Priority</th>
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

@include('modals.job-order.modal')
@include('modals.job-order.modal_edit')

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

    let BASE_API_JOB_ORDER = "http://localhost:4000/joborder";
    let BASE_API_JOB_VENDOR = "http://localhost:4000/vendor";

    $('#jobOrderTable').DataTable({
        processing : true,
        ajax : {
            url : BASE_API_JOB_ORDER,
            dataSrc : function(response){
                return response.data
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
            {data : "jenis_job"},
            {data : "kode_job"},
            {data : "tb_vendor.nama_vendor"},
            {data : "tgl_terima_job"},
            {data : "priority"},
            {
                data : null,
                sortable : false,
                render : function(data, row){
                    return `<button class="btn btn-warning btn-sm btn-edit" data-idjob="${data.id_job}"><i class="fas fa-pencil-alt"></i></button>
                            <button class="btn btn-danger btn-sm btn-hapus" data-idjob="${data.id_job}"><i class="fas fa-trash-alt"></i></button>
                    `
                }
            }
        ]
    });

    let SelectBefore = ``;
    function loadSelect(){
        $.ajax({
        url: BASE_API_JOB_VENDOR,
        type: "GET",
        success: function (res) {
                let select = $("#select-vendor");
                select.empty();
                select.append(`<option value="">-- Pilih Vendor --</option>`);
                SelectBefore = res.data;
                res.data.forEach(p => {
                    select.append(`
                        <option value="${p.id_vendor}">
                            ${p.nama_vendor}
                        </option>
                    `);
                });
            }
        });
    }
    loadSelect()

    $('.btn-add').on('click', function(e) {
        e.preventDefault();

        let modal = $('#jobOrderModal');
        modal.modal('show');
        modal.find('#exampleModalLabel').text('Tambah Job Order');
        modal.find('.btn-cancel').text('Batal');
        modal.find('.btn-save').text('Simpan');
    });

    $('#submitJobOrder').on('submit', function(e) {
        e.preventDefault();
        let modal = $('#jobOrderModal');
        let form = this;
        let data = {
            jenis_job : $('#jenisJob').val(),
            kode_job : $('#kodeJob').val(),
            id_vendor : $('#select-vendor').val(),
            tgl_terima_job : $('#tglTerimaJob').val(),
            priority : $('#priority').val(),
        }
        $.ajax({
            url : BASE_API_JOB_ORDER,
            method : "POST",
            contentType : "application/json",
            data : JSON.stringify(data),
            success : function(response){
                $(form)[0].reset();
                if(response.responseCode == 200){
                    $('#jobOrderTable').DataTable().ajax.reload();
                    modal.modal('hide');
                    alert(`${response.responseMessage}`);
                }else{
                    $('#jobOrderTable').DataTable.ajax.reload();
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
         let idjob = $(this).data('idjob');

        $.ajax({
            url : `${BASE_API_JOB_ORDER}/${idjob}`,
            method : "GET",
            data : JSON.stringify({idjob}),
            contentType : 'application/json',
            beforeSend : function(res){
                let select = $("#select-vendor-edit");
                select.empty();
                select.append(`<option value="">-- Pilih Vendor --</option>`);
                SelectBefore.forEach(p => {
                    select.append(`
                        <option value="${p.id_vendor}">
                            ${p.nama_vendor}
                        </option>
                    `);
                });
            },
            success : function(response){
                if(response.responseCode == 200){
                    let modal = $('#jobOrderModalEdit');
                    modal.modal('show');
                    modal.find('#exampleModalLabel').text(' Edit Job Order');
                    modal.find('.btn-cancel').text('Batal');
                    modal.find('.btn-save').text('Simpan');

                    modal.find('.idJob').val(response.data.id_job);
                    modal.find('#select-vendor-edit').val(response.data.id_vendor).trigger('change');
                    modal.find('#jenisJob').val(response.data.jenis_job);
                    modal.find('#kodeJob').val(response.data.kode_job);
                    let tgl = response.data.tgl_terima_job.split("T")[0];
                    modal.find('#tglTerimaJob').val(tgl);
                    modal.find('#priority').val(response.data.priority);
                }
            }
        });
    });

    $('#submitJobOrderEdit').on('submit', function(e) {
        e.preventDefault();

         let form = this;
         let modal = $('#jobOrderModalEdit');
         let idJob = $(form).find('.idJob').val();
         let data = {
            jenis_job : $(modal).find('#jenisJob').val(),
            kode_job : $(modal).find('#kodeJob').val(),
            id_vendor : $(modal).find('#select-vendor-edit').val(),
            tgl_terima_job : $(modal).find('#tglTerimaJob').val(),
            priority : $(modal).find('#priority').val(),
        }
        $.ajax({
            url : `${BASE_API_JOB_ORDER}/${idJob}`,
            method : "PUT",
            contentType : "application/json",
            data : JSON.stringify(data),
            success : function(response){
                $(form)[0].reset();
                if(response.responseCode == 200){
                    $('#jobOrderTable').DataTable().ajax.reload();
                    modal.modal('hide');
                    alert(`${response.responseMessage}`);
                }else{
                    $('#jobOrderTable').DataTable.ajax.reload();
                    modal.modal('hide');
                    alert(`${response.responseMessage}`);
                }
            },
            error : function(err){
                alert(`${err.responseText}`);

            }
        });
    });

    $(document).on('click', '.btn-hapus', function(e) {
        e.preventDefault();
        let idjob = $(this).data('idjob');
        if(!confirm("Apakah anda yakin ingin menghapus data?")) return;

        $.ajax({
            url : `${BASE_API_JOB_ORDER}/${idjob}`,
            method : "DELETE",
            data : JSON.stringify({idjob}),
            contentType : 'application/json',
            success : function(response){
                if(response.responseCode == 200){
                    $('#jobOrderTable').DataTable().ajax.reload();
                    alert(`${response.responseMessage}`);
                }else{
                    $('#jobOrderTable').DataTable().ajax.reload();
                    alert(`${response.responseMessage}`);
                }
            },
            error : function(err){
                $('#jobOrderTable').DataTable().ajax.reload();
                alert(`${err.responseText}`);

            }
        })
    })
});
</script>
@endsection
@endsection
