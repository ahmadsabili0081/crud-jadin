import { Sequelize } from "sequelize";
import db from "../config/Databases.js";

const { DataTypes } = Sequelize;

const SerialNumber = db.define(
  "tb_serial_number",
  {
    id_mesin: {
      type: DataTypes.INTEGER,
      autoIncrement: true,
      primaryKey: true,
    },
    id_produk: {
      type: DataTypes.INTEGER,
      allowNull: true,
    },
    produk: {
      type: DataTypes.STRING,
      allowNull: true,
    },
    serial_number: {
      type: DataTypes.STRING,
      allowNull: true,
    },
    status_mesin: {
      type: DataTypes.STRING,
      allowNull: true,
    },
    lokasi_mesin: {
      type: DataTypes.STRING,
      allowNull: true,
    },
  },
  {
    freezeTableName: true,
  }
);

export default SerialNumber;

(async () => {
  await db.sync();
})();
