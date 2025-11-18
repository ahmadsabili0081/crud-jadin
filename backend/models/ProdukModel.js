import { Sequelize } from "sequelize";
import db from "../config/Databases.js";
const { DataTypes } = Sequelize;

const Produk = db.define(
  "tb_produk",
  {
    id_produk: {
      type: DataTypes.INTEGER,
      primaryKey: true,
      autoIncrement: true,
    },
    nama_produk: {
      type: DataTypes.STRING,
      allowNull: true,
    },
    stok: {
      type: DataTypes.INTEGER,
      allowNull: true,
    },
  },
  {
    freezeTableName: true,
  }
);

export default Produk;

(async () => {
  await db.sync();
})();
