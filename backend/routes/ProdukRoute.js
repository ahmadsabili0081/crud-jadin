import express from "express";
import {
  getProduk,
  getProdukById,
  createUser,
  deleteProdukById,
  updateProduk,
} from "../controllers/produkController.js";
const router = express.Router();

router.get("/produk", getProduk);
router.get("/produk/:id", getProdukById);
router.post("/produk", createUser);
router.put("/produk/:id", updateProduk);
router.delete("/produk/:id", deleteProdukById);

export default router;
