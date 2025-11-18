import express from "express";
import {
  getAllJobOrder,
  GetJobOrderById,
  CreateJobOrder,
  updateJobOrder,
  DeleteJobOrder,
} from "../controllers/JobOrderController.js";

const routes = express.Router();

routes.get("/joborder", getAllJobOrder);
routes.get("/joborder/:id", GetJobOrderById);
routes.post("/joborder", CreateJobOrder);
routes.put("/joborder/:id", updateJobOrder);
routes.delete("/joborder/:id", DeleteJobOrder);

export default routes;
