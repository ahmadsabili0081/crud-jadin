import bodyParser from "body-parser";
import express from "express";
import cors from "cors";
import "./assosiaction/Associations.js";
import ProdukRoute from "./routes/ProdukRoute.js";
import SerialNumberRoute from "./routes/SerialNumberRoute.js";
import VendorRoute from "./routes/VendorRoute.js";
import JobOrderRoute from "./routes/JobOrderRoute.js";

const app = express();
const port = 4000;

app.use(cors());
app.use(bodyParser.json());

app.use(ProdukRoute);
app.use(SerialNumberRoute);
app.use(VendorRoute);
app.use(JobOrderRoute);

app.listen(port, () => {
  console.log(`Example app listening on port ${port}`);
});
