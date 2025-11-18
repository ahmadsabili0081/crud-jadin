import { Sequelize } from "sequelize";
import db from "../config/Databases.js";

const { DataTypes } = Sequelize;

const JobOrder = db.define(
  "tb_job_order",
  {
    id_job: {
      type: DataTypes.INTEGER,
      autoIncrement: true,
      primaryKey: true,
    },
    jenis_job: {
      type: DataTypes.STRING,
      allowNull: true,
    },
    kode_job: {
      type: DataTypes.STRING,
      allowNull: true,
    },

    id_vendor: {
      type: DataTypes.INTEGER,
      allowNull: true,
    },
    tgl_terima_job: {
      type: DataTypes.DATE,
      allowNull: true,
    },
    priority: {
      type: DataTypes.STRING,
      allowNull: true,
    },
  },
  {
    freezeTableName: true,
  }
);

export default JobOrder;

(async () => {
  await db.sync();
})();
