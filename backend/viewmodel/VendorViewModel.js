import Vendor from "../models/VendorModel.js";

export default {
  getAllVendor: async () => {
    return await Vendor.findAll();
  },

  getVendorById: async (id) => {
    return await Vendor.findOne({
      where: {
        id_vendor: id,
      },
    });
  },

  createVendor: async (data) => {
    return await Vendor.create(data);
  },

  updateVendor: async (data, id) => {
    return await Vendor.update(data, {
      where: {
        id_vendor: id,
      },
    });
  },

  deleteVendor: async (id) => {
    return await Vendor.destroy({
      where: {
        id_vendor: id,
      },
    });
  },
};
