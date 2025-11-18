import { Sequelize } from "sequelize";
import db from "../config/Databases.js";
const { DataTypes } = Sequelize;

const Vendor = db.define(
  "tb_vendor",
  {
    id_vendor: {
      type: DataTypes.INTEGER,
      primaryKey: true,
      autoIncrement: true,
    },
    nama_vendor: {
      type: DataTypes.STRING,
      allowNull: true,
    },
    status_vendor: {
      type: DataTypes.STRING,
      allowNull: true,
    },
  },
  {
    freezeTableName: true,
  }
);

export default Vendor;

(async () => {
  await db.sync();
})();
