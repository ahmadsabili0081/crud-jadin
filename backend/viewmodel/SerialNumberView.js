import Produk from "../models/ProdukModel.js";
import SerialNumber from "../models/SerialNumberModel.js";

export default {
  getAllSerialNumber: async () =>
    await SerialNumber.findAll({
      include: [{ model: Produk }],
    }),

  getSerialNumberById: async (id) => {
    return await SerialNumber.findOne({
      where: { id_mesin: id },
      include: [
        {
          model: Produk,
          attributes: ["nama_produk", "stok"],
        },
      ],
    });
  },

  createSerialNumber: async (data) => {
    return await SerialNumber.create(data);
  },

  updateSerialNumberById: async (data, id) => {
    return await SerialNumber.update(data, {
      where: {
        id_mesin: id,
      },
    });
  },

  deleteSerialNumberById: async (id) => {
    return await SerialNumber.destroy({
      where: {
        id_mesin: id,
      },
    });
  },

  cekDeleteSerialNumberProduk: async (id) => {
    return await SerialNumber.findOne({
      where: {
        id_produk: id,
      },
    });
  },
};
