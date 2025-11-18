import ProdukVm from "../viewmodel/ProdukViewModel.js";
import SerialNumberView from "../viewmodel/SerialNumberView.js";
import {
  render,
  renderDetail,
  renderDeleteResponse,
} from "../views/ViewsResponse.js";

export const getProduk = async (req, res) => {
  try {
    const response = await ProdukVm.getAllProduk();
    res.status(200).json(render(response, "Berhasil Mengambil Produk", 200));
  } catch (error) {
    res.status(500).json(render([], "Gagal mengambil produk", 500));
  }
};

export const getProdukById = async (req, res) => {
  try {
    const response = await ProdukVm.getProdukById(req.params.id);

    if (response === undefined || response === null) {
      return res
        .status(404)
        .json(renderDetail(response, "Produk tidak ditemukan", 404));
    }

    return res
      .status(200)
      .json(renderDetail(response, "Produk Berhasil Ditemukan", 200));
  } catch (error) {
    return res
      .status(500)
      .json(renderDetail([], "Gagal mengambil produk", 500));
  }
};

export const createUser = async (req, res) => {
  try {
    const { nama_produk, stok } = req.body;

    if (!nama_produk || !stok) {
      return res.status(400).send("Field yang kosong harus diisi");
    }

    const response = await ProdukVm.createProduk(req.body);

    return res
      .status(200)
      .json(render(response, "Berhasil Menambahkan Produk"), 200);
  } catch (error) {
    return res.status(500).send("Gagal");
  }
};

export const updateProduk = async (req, res) => {
  try {
    const { nama_produk, stok } = req.body;

    if (!nama_produk || !stok) {
      return res.status(400).send("Field yang kosong harus diisi");
    }

    const response = await ProdukVm.updateProduk(req.body, req.params.id);

    return res
      .status(200)
      .json(render(response, "Berhasil Merubah Produk!"), 200);
  } catch (error) {
    return res.status(500).send("Gagal");
  }
};

export const deleteProdukById = async (req, res) => {
  try {
    const response = await SerialNumberView.cekDeleteSerialNumberProduk(
      req.params.id
    );

    if (response) {
      return res
        .status(200)
        .send(
          render(
            response,
            "Produk Tidak dapat dihapus karena sudah terpakai!",
            200
          )
        );
    }
    return res.status(200).json(render(response));
  } catch (error) {
    return res.status(500).send(error.toString());
  }
};
