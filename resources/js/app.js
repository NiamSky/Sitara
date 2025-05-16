import './bootstrap';

import "jsvectormap/dist/jsvectormap.min.css";
import "flatpickr/dist/flatpickr.min.css";
import "dropzone/dist/dropzone.css";
import "../css/app.css"; // Pindahkan file style dari admin ke sini

import Alpine from "alpinejs";
import persist from "@alpinejs/persist";
import flatpickr from "flatpickr";
import Dropzone from "dropzone";

// Optional: bisa simpan ke global untuk debugging
window.flatpickr = flatpickr;
window.Dropzone = Dropzone;

Alpine.plugin(persist);
window.Alpine = Alpine;
Alpine.start();
