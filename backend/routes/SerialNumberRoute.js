import express from "express";
import {
  createSerialNumber,
  deleteSerialNumberById,
  getAllSerialNumber,
  getSerialNumberById,
  updateSerialNumberById,
} from "../controllers/SerialNumberController.js";

const routes = express.Router();

routes.get("/serialnumber", getAllSerialNumber);
routes.get("/serialnumber/:id", getSerialNumberById);
routes.post("/serialnumber", createSerialNumber);
routes.put("/serialnumber/:id", updateSerialNumberById);
routes.delete("/serialnumber/:id", deleteSerialNumberById);

export default routes;
