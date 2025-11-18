import Vendor from "../viewmodel/VendorViewModel.js";
import JobOrderVm from "../viewmodel/JobOrderViewModel.js";
import { render, renderDetail } from "../views/ViewsResponse.js";

export const getAllVendor = async (req, res) => {
  try {
    const response = await Vendor.getAllVendor();
    res
      .status(200)
      .json(render(response, "Berhasil Mendapakan Data Vendor"), 200);
  } catch (e) {
    res.status(500).send(e.toString());
  }
};

export const getVendorById = async (req, res) => {
  try {
    const response = await Vendor.getVendorById(req.params.id);

    if (!response) {
      return res
        .status(404)
        .json(renderDetail(response, "Vendor tidak ditemukan", 404));
    }

    res.status(200).json(renderDetail(response));
  } catch (e) {
    res.status(500).send(e.toString());
  }
};

export const CreateVendor = async (req, res) => {
  try {
    const { nama_vendor, status_vendor } = req.body;
    if (!nama_vendor || !status_vendor) {
      return res.status(400).send("Field harus terisi semua!");
    }

    const response = await Vendor.createVendor(req.body);
    res
      .status(200)
      .json(render(response, "Berhasil Menambah Data Vendor"), 200);
  } catch (e) {
    res.status(200).send(e.toString());
  }
};

export const UpdateVendor = async (req, res) => {
  try {
    const getDataVendor = await Vendor.getVendorById(req.params.id);

    if (!getDataVendor) {
      return res
        .status(404)
        .json(renderDetail(getDataVendor, "Vendor tidak ditemukan", 404));
    }

    const response = await Vendor.updateVendor(req.body, req.params.id);
    res
      .status(200)
      .json(render(response, "Berhasil Merubah Data Vendor!"), 200);
  } catch (e) {
    res.status(200).send(e.toString());
  }
};

export const DeleteVendor = async (req, res) => {
  try {
    const getDataVendor = await JobOrderVm.getDeleteJobOrder(req.params.id);

    if (getDataVendor) {
      return res
        .status(200)
        .json(
          renderDetail(
            getDataVendor,
            "Tidak dapat Menghapus Vendor karna Sudah Terpakai!",
            200
          )
        );
    }

    const response = await Vendor.deleteVendor(req.params.id);
    res
      .status(200)
      .json(render(response, "Berhasil Menghapus Data vendor!"), 200);
  } catch (e) {
    res.status(200).send(e.toString());
  }
};
