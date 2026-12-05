import "./style.css";
import { Feature, Map, View } from "ol";
import TileLayer from "ol/layer/Tile";
import OSM from "ol/source/OSM";
import XYZ from "ol/source/XYZ";
import { Vector as VectorSource } from "ol/source.js";
import VectorLayer from "ol/layer/Vector";
import GeoJSON from "ol/format/GeoJSON.js";
import Polygon from "ol/geom/Polygon.js";
import { fromLonLat, toLonLat } from "ol/proj.js";
import { Fill, Icon, Stroke, Style } from "ol/style.js";
import Overlay from "ol/Overlay";

const mapElement = document.getElementById("map");
if (mapElement) {
  const PEKANBARU_CENTER = fromLonLat([101.4454, 0.5094]);
  const DEFAULT_ZOOM = 13;

  // Basemap layers
  const osmLayer = new TileLayer({
    source: new OSM(),
    visible: true,
  });

  const satelliteLayer = new TileLayer({
    source: new XYZ({
      url: "https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}",
      attributions: "Tiles © Esri",
    }),
    visible: false,
  });

  const darkLayer = new TileLayer({
    className: "ol-layer-dark",
    source: new OSM(),
    visible: false,
  });

  const basemapLayers = {
    osm: osmLayer,
    satellite: satelliteLayer,
    dark: darkLayer,
  };

  const riauPolygonStyle = new Style({
    fill: new Fill({
      color: "rgba(248, 34, 73, 0.04)",
    }),
    stroke: new Stroke({
      color: "#f82249",
      width: 2.5,
    }),
  });

  const maskSource = new VectorSource();
  const pekanbaruMaskLayer = new VectorLayer({
    source: maskSource,
    style: new Style({
      fill: new Fill({
        color: "rgba(0, 8, 32, 0.74)",
      }),
    }),
  });

  const riauSource = new VectorSource({
    format: new GeoJSON(),
    url: "data/kab_riau.json",
  });

  // Keep only Kota Pekanbaru boundary and build inverse spotlight mask
  riauSource.on("featuresloadend", () => {
    const all = riauSource.getFeatures();
    const pekanbaruFeatures = [];

    all.forEach((feat) => {
      const kab = String(feat.get("Kabupaten") || "")
        .toLowerCase()
        .replace(/\s+/g, "");
      if (kab === "kotapekanbaru" || kab === "pekanbaru") {
        pekanbaruFeatures.push(feat);
      } else {
        riauSource.removeFeature(feat);
      }
    });

    if (pekanbaruFeatures.length > 0) {
      const worldExtent = 20037508.34;
      const worldRing = [
        [-worldExtent, -worldExtent],
        [worldExtent, -worldExtent],
        [worldExtent, worldExtent],
        [-worldExtent, worldExtent],
        [-worldExtent, -worldExtent],
      ];

      const holes = [];
      pekanbaruFeatures.forEach((feat) => {
        const geom = feat.getGeometry();
        if (!geom) return;
        if (geom.getType() === "Polygon") {
          holes.push([...geom.getCoordinates()[0]].reverse());
        } else if (geom.getType() === "MultiPolygon") {
          geom.getCoordinates().forEach((poly) => {
            holes.push([...poly[0]].reverse());
          });
        }
      });

      if (holes.length > 0) {
        maskSource.clear();
        maskSource.addFeature(new Feature(new Polygon([worldRing, ...holes])));
      }
    }
  });

  // Pekanbaru boundary polygon layer
  const riau = new VectorLayer({
    source: riauSource,
    style: riauPolygonStyle,
  });

  const markerStyle = new Style({
    image: new Icon({
      anchor: [0.5, 1],
      anchorXUnits: "fraction",
      anchorYUnits: "fraction",
      src: "icon/warning.png",
      scale: 0.055,
    }),
  });

  const hiddenStyle = new Style(null);

  const rawanSource = new VectorSource({
    format: new GeoJSON(),
    url: "/get_data.php",
  });

  const rawan = new VectorLayer({
    source: rawanSource,
    style: markerStyle,
  });

  // DOM elements
  const container = document.getElementById("popup");
  const contentElement = document.getElementById("popup-content");
  const closer = document.getElementById("popup-closer");
  const tooltipEl = document.getElementById("map-tooltip");
  const locationListEl = document.getElementById("location-list");
  const statCountEl = document.querySelector("#stat-count .stat-number");
  const searchInput = document.getElementById("search-location");
  const clearSearchBtn = document.getElementById("clear-search");
  const sidebarEl = document.getElementById("map-sidebar");
  const togglePanelBtn = document.getElementById("btn-toggle-panel");
  const resetViewBtn = document.getElementById("btn-reset-view");

  const overlay = new Overlay({
    element: container,
    autoPan: {
      animation: {
        duration: 250,
      },
    },
  });

  const view = new View({
    center: PEKANBARU_CENTER,
    zoom: DEFAULT_ZOOM,
  });

  const map = new Map({
    target: "map",
    layers: [osmLayer, satelliteLayer, darkLayer, pekanbaruMaskLayer, riau, rawan],
    overlays: [overlay],
    view,
  });

  let allFeatures = [];
  let activeCardEl = null;

  function escapeHtml(text) {
    const div = document.createElement("div");
    div.textContent = text ?? "";
    return div.innerHTML;
  }

  function showPopupForFeature(feature, coordinate) {
    const props = feature.getProperties();
    const nama = escapeHtml(props.Nama_Tempa || "Lokasi Rawan");
    const alamat = escapeHtml(props.Alamat || "Alamat tidak tersedia");
    const foto = escapeHtml(props.Foto || "");
    const [lon, lat] = toLonLat(coordinate);
    const gmapsUrl = `https://www.google.com/maps?q=${lat},${lon}`;

    contentElement.innerHTML = `
      ${
        foto
          ? `<div class="popup-image-wrap">
              <img src="${foto}" alt="${nama}" loading="lazy" onerror="this.parentElement.style.display='none'">
            </div>`
          : ""
      }
      <div class="popup-body">
        <span class="popup-tag"><i class="bi bi-exclamation-triangle-fill"></i> Titik Rawan Kecelakaan</span>
        <h3 class="popup-title">${nama}</h3>
        <p class="popup-address">
          <i class="bi bi-geo-alt-fill text-danger mt-1"></i>
          <span>${alamat}</span>
        </p>
        <div class="popup-actions">
          <a href="${gmapsUrl}" target="_blank" rel="noopener noreferrer" class="popup-btn">
            <i class="bi bi-map-fill"></i> Buka di Google Maps
          </a>
        </div>
      </div>
    `;
    overlay.setPosition(coordinate);
  }

  function renderLocationList(query = "") {
    const normalized = query.trim().toLowerCase();
    const filtered = allFeatures.filter((feature) => {
      const props = feature.getProperties();
      const nama = (props.Nama_Tempa || "").toLowerCase();
      const alamat = (props.Alamat || "").toLowerCase();
      const matches = !normalized || nama.includes(normalized) || alamat.includes(normalized);
      feature.setStyle(matches ? markerStyle : hiddenStyle);
      return matches;
    });

    if (statCountEl) {
      statCountEl.textContent = String(filtered.length);
    }

    if (!locationListEl) return;

    if (filtered.length === 0) {
      locationListEl.innerHTML = `
        <div class="empty-state">
          <i class="bi bi-search fs-4"></i>
          <span>Tidak ada lokasi yang cocok dengan "<strong>${escapeHtml(query)}</strong>".</span>
        </div>
      `;
      return;
    }

    locationListEl.innerHTML = "";
    filtered.forEach((feature) => {
      const props = feature.getProperties();
      const btn = document.createElement("button");
      btn.type = "button";
      btn.className = "location-card";
      btn.innerHTML = `
        <div class="location-card-icon">
          <i class="bi bi-exclamation-triangle-fill"></i>
        </div>
        <div class="location-card-body">
          <h4 class="location-card-title">${escapeHtml(props.Nama_Tempa || "Tanpa Nama")}</h4>
          <p class="location-card-address">${escapeHtml(props.Alamat || "-")}</p>
        </div>
      `;

      btn.addEventListener("click", () => {
        if (activeCardEl) activeCardEl.classList.remove("active");
        btn.classList.add("active");
        activeCardEl = btn;

        const coord = feature.getGeometry().getCoordinates();
        if (!rawan.getVisible()) {
          rawan.setVisible(true);
          const cb2 = document.getElementById("checkbox2");
          if (cb2) cb2.checked = true;
        }

        view.animate(
          {
            center: coord,
            zoom: 16,
            duration: 650,
          },
          () => {
            showPopupForFeature(feature, coord);
          }
        );

        // On mobile, collapse drawer after selecting so user sees the map
        if (window.innerWidth < 768 && sidebarEl) {
          sidebarEl.classList.add("is-collapsed");
        }
      });

      locationListEl.appendChild(btn);
    });
  }

  // Populate sidebar once GeoJSON features load
  rawanSource.on("featuresloadend", () => {
    allFeatures = rawanSource.getFeatures();
    renderLocationList(searchInput ? searchInput.value : "");
  });

  rawanSource.on("featuresloaderror", () => {
    if (locationListEl) {
      locationListEl.innerHTML = `
        <div class="empty-state text-danger">
          <i class="bi bi-wifi-off fs-4"></i>
          <span>Gagal memuat data dari server.</span>
        </div>
      `;
    }
  });

  // Click only on rawan markers (ignore polygon clicks)
  map.on("singleclick", (evt) => {
    const feature = map.forEachFeatureAtPixel(
      evt.pixel,
      (feat) => feat,
      { layerFilter: (layer) => layer === rawan }
    );

    if (!feature) {
      overlay.setPosition(undefined);
      return;
    }

    const coord = feature.getGeometry().getCoordinates();
    showPopupForFeature(feature, coord);
  });

  // Hover cursor & tooltip
  map.on("pointermove", (evt) => {
    if (evt.dragging) {
      tooltipEl.classList.remove("visible");
      return;
    }

    const feature = map.forEachFeatureAtPixel(
      evt.pixel,
      (feat) => feat,
      { layerFilter: (layer) => layer === rawan }
    );

    if (feature && feature.getStyle() !== hiddenStyle) {
      map.getTargetElement().style.cursor = "pointer";
      const nama = feature.getProperties().Nama_Tempa || "Titik Rawan";
      tooltipEl.textContent = nama;
      tooltipEl.style.left = `${evt.originalEvent.clientX}px`;
      tooltipEl.style.top = `${evt.originalEvent.clientY}px`;
      tooltipEl.classList.add("visible");
    } else {
      map.getTargetElement().style.cursor = "";
      tooltipEl.classList.remove("visible");
    }
  });

  if (closer) {
    closer.addEventListener("click", () => {
      overlay.setPosition(undefined);
      closer.blur();
    });
  }

  // Search filter
  if (searchInput) {
    searchInput.addEventListener("input", (e) => {
      const val = e.target.value;
      if (clearSearchBtn) {
        clearSearchBtn.classList.toggle("d-none", val.length === 0);
      }
      renderLocationList(val);
    });
  }

  if (clearSearchBtn && searchInput) {
    clearSearchBtn.addEventListener("click", () => {
      searchInput.value = "";
      clearSearchBtn.classList.add("d-none");
      renderLocationList("");
      searchInput.focus();
    });
  }

  // Layer visibility toggles
  const checkbox1 = document.getElementById("checkbox1");
  if (checkbox1) {
    checkbox1.addEventListener("change", (event) => {
      const visible = event.target.checked;
      riau.setVisible(visible);
      pekanbaruMaskLayer.setVisible(visible);
      if (visible && riauSource.getFeatures().length > 0) {
        view.fit(riauSource.getExtent(), {
          padding: [90, 60, 60, 380],
          duration: 600,
          maxZoom: 13,
        });
      }
    });
  }

  const checkbox2 = document.getElementById("checkbox2");
  if (checkbox2) {
    checkbox2.addEventListener("change", (event) => {
      rawan.setVisible(event.target.checked);
      if (!event.target.checked) {
        overlay.setPosition(undefined);
      }
    });
  }

  // Basemap switcher
  document.querySelectorAll(".basemap-btn").forEach((btn) => {
    btn.addEventListener("click", () => {
      const selected = btn.dataset.basemap;
      Object.entries(basemapLayers).forEach(([key, layer]) => {
        layer.setVisible(key === selected);
      });
      document.querySelectorAll(".basemap-btn").forEach((b) => b.classList.remove("active"));
      btn.classList.add("active");
    });
  });

  // Toggle sidebar panel
  if (togglePanelBtn && sidebarEl) {
    togglePanelBtn.addEventListener("click", () => {
      sidebarEl.classList.toggle("is-collapsed");
      togglePanelBtn.classList.toggle("active", !sidebarEl.classList.contains("is-collapsed"));
    });
  }

  // Reset view to Pekanbaru
  if (resetViewBtn) {
    resetViewBtn.addEventListener("click", () => {
      overlay.setPosition(undefined);
      view.animate({
        center: PEKANBARU_CENTER,
        zoom: DEFAULT_ZOOM,
        duration: 600,
      });
    });
  }
}
