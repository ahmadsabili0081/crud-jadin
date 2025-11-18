import express from "express";
import {
  CreateVendor,
  DeleteVendor,
  getAllVendor,
  getVendorById,
  UpdateVendor,
} from "../controllers/VendorController.js";
const routes = express.Router();

routes.get("/vendor", getAllVendor);
routes.get("/vendor/:id", getVendorById);
routes.post("/vendor", CreateVendor);
routes.put("/vendor/:id", UpdateVendor);
routes.delete("/vendor/:id", DeleteVendor);

export default routes;
