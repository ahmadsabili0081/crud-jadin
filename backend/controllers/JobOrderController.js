import { render, renderDetail } from "../views/ViewsResponse.js";
import JobOrderVm from "../viewmodel/JobOrderViewModel.js";

export const getAllJobOrder = async (req, res) => {
  try {
    const response = await JobOrderVm.getAllVendor();
    res.status(200).json(render(response, "Berhasil Mendapatkan Data!"), 200);
  } catch (e) {
    res.status(500).send(e.toString());
  }
};

export const GetJobOrderById = async (req, res) => {
  try {
    const response = await JobOrderVm.getJobOrderById(req.params.id);
    if (response === undefined || response === null) {
      return res
        .status(404)
        .json(renderDetail(response, "Job tidak ditemukan", 404));
    }
    res.status(200).json(render(response));
  } catch (e) {
    res.status(500).send(e.toString());
  }
};

export const CreateJobOrder = async (req, res) => {
  try {
    const { jenis_job, kode_job, id_vendor, tgl_terima_job, priority } =
      req.body;
    if (!jenis_job || !kode_job || !id_vendor || !tgl_terima_job || !priority) {
      return res.status(400).send("Field harus terisi semua!");
    }
    const response = await JobOrderVm.createJobOrder(req.body);
    res.status(200).json(render(response, "Berhasil Membuat Job"));
  } catch (e) {
    res.status(500).send(e.toString());
  }
};

export const updateJobOrder = async (req, res) => {
  try {
    const getJobOrder = await JobOrderVm.getJobOrderById(req.params.id);
    if (!getJobOrder) {
      return res
        .status(404)
        .json(render(getJobOrder, "Data Tidak Ditemukan!"), 404);
    }
    const { jenis_job, kode_job, id_vendor, tgl_terima_job, priority } =
      req.body;
    if (!jenis_job || !kode_job || !id_vendor || !tgl_terima_job || !priority) {
      return res.status(400).send("Field harus terisi semua!");
    }
    const response = await JobOrderVm.updateJobOrder(req.body, req.params.id);
    res
      .status(200)
      .json(render(response, "Update Job Order Berhasil dilakukan!"), 200);
  } catch (e) {
    res.status(500).send(e.toString());
  }
};

export const DeleteJobOrder = async (req, res) => {
  try {
    const getDataJobOrder = await JobOrderVm.getJobOrderById(req.params.id);

    if (!getDataJobOrder) {
      return res
        .status(404)
        .json(render(getDataJobOrder, "Data Tidak Ditemukan!"), 404);
    }
    const response = await JobOrderVm.deleteJobOrder(req.params.id);
    res
      .status(200)
      .json(render(response, "Berhasil Menghapus Job Order!"), 200);
  } catch (error) {}
};
