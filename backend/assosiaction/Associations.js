import Produk from "../models/ProdukModel.js";
import SerialNumber from "../models/SerialNumberModel.js";
import JobOrder from "../models/JobOrderModel.js";
import Vendor from "../models/VendorModel.js";

Produk.hasMany(SerialNumber, { foreignKey: "id_produk" });
SerialNumber.belongsTo(Produk, { foreignKey: "id_produk" });

JobOrder.belongsTo(Vendor, { foreignKey: "id_vendor" });
Vendor.hasMany(JobOrder, { foreignKey: "id_vendor" });

export default {
  Produk,
  SerialNumber,
  JobOrder,
  Vendor,
};
