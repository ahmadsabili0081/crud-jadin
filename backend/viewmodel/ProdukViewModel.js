import Produk from "../models/ProdukModel.js";

export default {
  getAllProduk: async () => {
    return await Produk.findAll();
  },

  getProdukById: async (id) => {
    return await Produk.findOne({
      where: { id_produk: id },
    });
  },

  createProduk: async (data) => {
    return await Produk.create(data);
  },

  deleteProdukById: async (id) => {
    return await Produk.destroy({
      where: { id_produk: id },
    });
  },

  updateProduk: async (data, id) => {
    return await Produk.update(data, {
      where: {
        id_produk: id,
      },
    });
  },
};
