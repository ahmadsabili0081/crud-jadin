import { Sequelize } from "sequelize";

const db = new Sequelize("db_crud_jadin", "root", "", {
  host: "localhost",
  dialect: "mysql",
});

export default db;
