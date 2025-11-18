import Vendor from "../models/VendorModel.js";
import JobOrder from "../models/JobOrderModel.js";

export default {
  getAllVendor: async () => {
    return await JobOrder.findAll({
      include: [{ model: Vendor }],
    });
  },

  getJobOrderById: async (id) => {
    return await JobOrder.findOne({
      where: { id_job: id },
      include: [
        {
          model: Vendor,
          attributes: ["nama_vendor", "status_vendor"],
        },
      ],
    });
  },

  createJobOrder: async (data) => {
    return await JobOrder.create(data);
  },

  updateJobOrder: async (data, id) => {
    return await JobOrder.update(data, {
      where: { id_job: id },
    });
  },

  deleteJobOrder: async (id) => {
    return await JobOrder.destroy({
      where: { id_job: id },
    });
  },

  getDeleteJobOrder: async (id) => {
    return await JobOrder.findOne({
      where: {
        id_vendor: id,
      },
    });
  },
};
