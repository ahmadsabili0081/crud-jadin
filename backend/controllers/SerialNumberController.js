import Produk from "../models/ProdukModel.js";
import SerialNumberView from "../viewmodel/SerialNumberView.js";
import { render, renderDetail } from "../views/ViewsResponse.js";

export const getAllSerialNumber = async (req, res) => {
  try {
    const response = await SerialNumberView.getAllSerialNumber();
    res.status(200).json(render(response));
  } catch (e) {
    res.status(500).send(e.toString());
  }
};

export const getSerialNumberById = async (req, res) => {
  try {
    const response = await SerialNumberView.getSerialNumberById(req.params.id);
    if (!response) {
      return res
        .status(404)
        .json(renderDetail(response, "Serial Number Tidak ditemukan"), 404);
    }
    res.status(200).json(renderDetail(response));
  } catch (e) {
    res.status(500).send(e.toString());
  }
};

export const createSerialNumber = async (req, res) => {
  try {
    const { id_produk, produk, serial_number, status_mesin, lokasi_mesin } =
      req.body;

    const getDataProduk = await Produk.findOne({
      where: { id_produk },
    });

    if (!getDataProduk) {
      return res
        .status(404)
        .json(renderDetail(getDataProduk, "Id Produk  Tidak ditemukan"), 404);
    }

    if (
      !id_produk ||
      !produk ||
      !serial_number ||
      !lokasi_mesin ||
      !status_mesin
    ) {
      return res.status(505).send("Field harus terisi Semua!");
    }
    const response = await SerialNumberView.createSerialNumber(req.body);
    res.status(200).json(render(response));
  } catch (e) {
    res.status(500).send(e.toString());
  }
};

export const updateSerialNumberById = async (req, res) => {
  try {
    const { id_produk, produk, serial_number, status_mesin, lokasi_mesin } =
      req.body;

    const getDataProduk = await SerialNumberView.getSerialNumberById(
      req.params.id
    );

    if (!getDataProduk) {
      return res
        .status(404)
        .json(
          renderDetail(getDataProduk, "Serial Number Tidak ditemukan"),
          404
        );
    }

    if (
      !id_produk ||
      !produk ||
      !serial_number ||
      !lokasi_mesin ||
      !status_mesin
    ) {
      return res.status(505).send("Field harus terisi Semua!");
    }
    const response = await SerialNumberView.updateSerialNumberById(
      req.body,
      req.params.id
    );
    res.status(200).json(render(response));
  } catch (e) {
    res.status(500).send(e.toString());
  }
};

export const deleteSerialNumberById = async (req, res) => {
  try {
    const getSerialNumber = await SerialNumberView.getSerialNumberById(
      req.params.id
    );

    if (!getSerialNumber) {
      return res.status(400).send("Id Serial Number Tidak ditemukan!");
    }

    const response = await SerialNumberView.deleteSerialNumberById(
      req.params.id
    );

    res.status(200).json(render(response, "Serial Number Berhasil dihapus!"));
  } catch (error) {
    res.status(500).send(error.toString());
  }
};
