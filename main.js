import "./style.css";
import { Feature, Map, View } from "ol";
import TileLayer from "ol/layer/Tile";
import OSM from "ol/source/OSM";
import XYZ from "ol/source/XYZ";
import { Cluster, Vector as VectorSource } from "ol/source.js";
import VectorLayer from "ol/layer/Vector";
import HeatmapLayer from "ol/layer/Heatmap";
import GeoJSON from "ol/format/GeoJSON.js";
import Polygon from "ol/geom/Polygon.js";
import Point from "ol/geom/Point.js";
import LineString from "ol/geom/LineString.js";
import { fromLonLat, toLonLat } from "ol/proj.js";
import { getDistance } from "ol/sphere.js";
import { Circle as CircleStyle, Fill, Stroke, Style, Text } from "ol/style.js";
import Overlay from "ol/Overlay";

const mapElement = document.getElementById("map");
if (mapElement) {
  const PEKANBARU_CENTER = fromLonLat([101.4454, 0.5094]);
  const DEFAULT_ZOOM = 13;

  // Basemap layers
  const osmLayer = new TileLayer({ source: new OSM(), visible: true });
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

  const basemapLayers = { osm: osmLayer, satellite: satelliteLayer, dark: darkLayer };

  // Pekanbaru boundary + spotlight mask
  const riauPolygonStyle = new Style({
    fill: new Fill({ color: "rgba(248, 34, 73, 0.04)" }),
    stroke: new Stroke({ color: "#f82249", width: 2.5 }),
  });

  const maskSource = new VectorSource();
  const pekanbaruMaskLayer = new VectorLayer({
    source: maskSource,
    style: new Style({
      fill: new Fill({ color: "rgba(0, 8, 32, 0.74)" }),
    }),
  });

  const riauSource = new VectorSource({
    format: new GeoJSON(),
    url: "data/kab_riau.json",
  });

  riauSource.on("featuresloadend", () => {
    const all = riauSource.getFeatures();
    const pekanbaruFeatures = [];

    all.forEach((feat) => {
      const kab = String(feat.get("Kabupaten") || "").toLowerCase().replace(/\s+/g, "");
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
          geom.getCoordinates().forEach((poly) => holes.push([...poly[0]].reverse()));
        }
      });

      if (holes.length > 0) {
        maskSource.clear();
        maskSource.addFeature(new Feature(new Polygon([worldRing, ...holes])));
      }
    }
  });

  const riau = new VectorLayer({ source: riauSource, style: riauPolygonStyle });

  // Severity colors
  const severityColors = {
    Tinggi: "#f82249",
    Sedang: "#f59e0b",
    Rendah: "#10b981",
  };

  function getPointStyle(level) {
    const color = severityColors[level] || "#f59e0b";
    return new Style({
      image: new CircleStyle({
        radius: 8,
        fill: new Fill({ color }),
        stroke: new Stroke({ color: "#ffffff", width: 2.5 }),
      }),
    });
  }

  // Filtered source for active markers & heatmap
  const filteredSource = new VectorSource();

  const clusterSource = new Cluster({
    distance: 42,
    minDistance: 20,
    source: filteredSource,
  });

  const clusterStyleCache = {};
  const clusterLayer = new VectorLayer({
    source: clusterSource,
    visible: true,
    style: (feature) => {
      const features = feature.get("features");
      const size = features.length;
      if (size === 1) {
        return getPointStyle(features[0].get("tingkat_rawan"));
      }
      if (!clusterStyleCache[size]) {
        clusterStyleCache[size] = new Style({
          image: new CircleStyle({
            radius: size > 15 ? 18 : size > 5 ? 15 : 13,
            fill: new Fill({ color: "rgba(14, 27, 77, 0.9)" }),
            stroke: new Stroke({ color: "#f82249", width: 2.5 }),
          }),
          text: new Text({
            text: String(size),
            fill: new Fill({ color: "#ffffff" }),
            font: "bold 12px Roboto, sans-serif",
          }),
        });
      }
      return clusterStyleCache[size];
    },
  });

  const singleMarkerLayer = new VectorLayer({
    source: filteredSource,
    visible: false,
    style: (feature) => getPointStyle(feature.get("tingkat_rawan")),
  });

  const heatmapLayer = new HeatmapLayer({
    source: filteredSource,
    blur: 22,
    radius: 14,
    visible: false,
    weight: (feature) => {
      const lvl = feature.get("tingkat_rawan");
      return lvl === "Tinggi" ? 1 : lvl === "Sedang" ? 0.65 : 0.35;
    },
  });

  // User geolocation layer
  const userLocSource = new VectorSource();
  const userLocLayer = new VectorLayer({
    source: userLocSource,
    style: new Style({
      image: new CircleStyle({
        radius: 9,
        fill: new Fill({ color: "#2563eb" }),
        stroke: new Stroke({ color: "#ffffff", width: 3 }),
      }),
    }),
  });

  // Route hazard check layer
  const routeCheckSource = new VectorSource();
  const routeCheckLayer = new VectorLayer({
    source: routeCheckSource,
    style: (feature) => {
      const kind = feature.get("kind");
      if (kind === "line") {
        const isActive = feature.get("active");
        const isSafe = feature.get("safe");
        return new Style({
          zIndex: isActive ? 10 : 5,
          stroke: new Stroke({
            color: isActive ? (isSafe ? "#10b981" : "#f82249") : "rgba(100, 116, 139, 0.55)",
            width: isActive ? 4.5 : 3,
            lineDash: isActive ? undefined : [6, 6],
          }),
        });
      }
      const label = kind === "start" ? "A" : "B";
      const bg = kind === "start" ? "#10b981" : "#0e1b4d";
      return new Style({
        zIndex: 20,
        image: new CircleStyle({
          radius: 12,
          fill: new Fill({ color: bg }),
          stroke: new Stroke({ color: "#ffffff", width: 2.5 }),
        }),
        text: new Text({
          text: label,
          fill: new Fill({ color: "#ffffff" }),
          font: "bold 12px Roboto, sans-serif",
        }),
      });
    },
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
  const myLocationBtn = document.getElementById("btn-my-location");
  const proposeBtn = document.getElementById("btn-propose");
  const nearestBanner = document.getElementById("nearest-banner");
  const nearestTitle = document.getElementById("nearest-title");
  const nearestDistance = document.getElementById("nearest-distance");
  const focusNearestBtn = document.getElementById("btn-focus-nearest");
  const closeNearestBtn = document.getElementById("btn-close-nearest");

  const overlay = new Overlay({
    element: container,
    autoPan: { animation: { duration: 250 } },
  });

  const view = new View({
    center: PEKANBARU_CENTER,
    zoom: DEFAULT_ZOOM,
  });

  const map = new Map({
    target: "map",
    layers: [
      osmLayer,
      satelliteLayer,
      darkLayer,
      pekanbaruMaskLayer,
      riau,
      heatmapLayer,
      clusterLayer,
      singleMarkerLayer,
      userLocLayer,
      routeCheckLayer,
    ],
    overlays: [overlay],
    view,
  });

  let allFeatures = [];
  let activeSeverity = "all";
  let activeCardEl = null;
  let nearestFeature = null;

  function showMapToast(msg, type = "success") {
    const el = document.getElementById("mapToast");
    const body = document.getElementById("mapToastMsg");
    if (!el || !body || !window.bootstrap) return;
    el.className = `toast align-items-center text-white border-0 bg-${type === "error" ? "danger" : "success"}`;
    body.textContent = msg;
    window.bootstrap.Toast.getOrCreateInstance(el, { delay: 3200 }).show();
  }

  function escapeHtml(text) {
    const div = document.createElement("div");
    div.textContent = text ?? "";
    return div.innerHTML;
  }

  function getSeverityClass(level) {
    if (level === "Tinggi") return "sev-tinggi";
    if (level === "Rendah") return "sev-rendah";
    return "sev-sedang";
  }

  function showPopupForFeature(feature, coordinate) {
    const props = feature.getProperties();
    const nama = escapeHtml(props.Nama_Tempa || "Lokasi Rawan");
    const alamat = escapeHtml(props.Alamat || "Alamat tidak tersedia");
    const tingkat = escapeHtml(props.tingkat_rawan || "Sedang");
    const kecamatan = props.kecamatan && props.kecamatan !== "-" ? ` (${escapeHtml(props.kecamatan)})` : "";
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
        <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
          <span class="popup-tag mb-0"><i class="bi bi-exclamation-triangle-fill"></i> Titik Rawan</span>
          <span class="sev-badge ${getSeverityClass(props.tingkat_rawan)}">${tingkat}</span>
        </div>
        <h3 class="popup-title">${nama}</h3>
        <p class="popup-address">
          <i class="bi bi-geo-alt-fill text-danger mt-1"></i>
          <span>${alamat}${kecamatan}</span>
        </p>
        <div class="popup-actions">
          <a href="${gmapsUrl}" target="_blank" rel="noopener noreferrer" class="popup-btn">
            <i class="bi bi-map-fill"></i> Google Maps
          </a>
          <button type="button" class="popup-btn popup-btn-outline btn-copy-loc-link">
            <i class="bi bi-link-45deg"></i> Salin Link
          </button>
        </div>
      </div>
    `;

    contentElement.querySelector(".btn-copy-loc-link")?.addEventListener("click", () => {
      const shareUrl = `${window.location.origin}${window.location.pathname}?id=${encodeURIComponent(props.id ?? "")}`;
      if (navigator.clipboard?.writeText) {
        navigator.clipboard.writeText(shareUrl).then(() => showMapToast("Link lokasi berhasil disalin!"));
      } else {
        showMapToast(shareUrl);
      }
    });

    overlay.setPosition(coordinate);
  }

  function applyFiltersAndRender() {
    const normalized = (searchInput ? searchInput.value : "").trim().toLowerCase();
    const filtered = allFeatures.filter((feature) => {
      const props = feature.getProperties();
      const nama = (props.Nama_Tempa || "").toLowerCase();
      const alamat = (props.Alamat || "").toLowerCase();
      const kec = (props.kecamatan || "").toLowerCase();
      const tingkat = props.tingkat_rawan || "Sedang";

      const matchQuery = !normalized || nama.includes(normalized) || alamat.includes(normalized) || kec.includes(normalized);
      const matchSev = activeSeverity === "all" || tingkat === activeSeverity;
      return matchQuery && matchSev;
    });

    filteredSource.clear();
    filteredSource.addFeatures(filtered);

    if (statCountEl) statCountEl.textContent = String(filtered.length);
    if (!locationListEl) return;

    if (filtered.length === 0) {
      locationListEl.innerHTML = `
        <div class="empty-state">
          <i class="bi bi-search fs-4"></i>
          <span>Tidak ada lokasi yang cocok.</span>
        </div>
      `;
      return;
    }

    locationListEl.innerHTML = "";
    filtered.forEach((feature) => {
      const props = feature.getProperties();
      const tingkat = props.tingkat_rawan || "Sedang";
      const btn = document.createElement("button");
      btn.type = "button";
      btn.className = "location-card";
      btn.innerHTML = `
        <div class="location-card-icon">
          <i class="bi bi-exclamation-triangle-fill"></i>
        </div>
        <div class="location-card-body">
          <div class="d-flex align-items-center justify-content-between gap-1 mb-1">
            <h4 class="location-card-title mb-0">${escapeHtml(props.Nama_Tempa || "Tanpa Nama")}</h4>
            <span class="sev-badge ${getSeverityClass(tingkat)}">${escapeHtml(tingkat)}</span>
          </div>
          <p class="location-card-address">${escapeHtml(props.Alamat || "-")}</p>
        </div>
      `;

      btn.addEventListener("click", () => {
        if (activeCardEl) activeCardEl.classList.remove("active");
        btn.classList.add("active");
        activeCardEl = btn;

        const coord = feature.getGeometry().getCoordinates();
        const cb2 = document.getElementById("checkbox2");
        if (cb2 && !cb2.checked) {
          cb2.checked = true;
          syncMarkerLayersVisibility();
        }

        view.animate({ center: coord, zoom: 16, duration: 600 }, () => {
          showPopupForFeature(feature, coord);
        });

        if (window.innerWidth < 768 && sidebarEl) {
          sidebarEl.classList.add("is-collapsed");
        }
      });

      locationListEl.appendChild(btn);
    });
  }

  // Load GeoJSON features explicitly via fetch so loading never depends on layer visibility
  fetch("/get_data.php")
    .then((res) => {
      if (!res.ok) throw new Error("HTTP " + res.status);
      return res.json();
    })
    .then((geojson) => {
      const format = new GeoJSON();
      allFeatures = format.readFeatures(geojson, {
        dataProjection: "EPSG:4326",
        featureProjection: "EPSG:3857",
      });
      applyFiltersAndRender();

      // Deep link support (?id=...)
      const targetId = new URLSearchParams(window.location.search).get("id");
      if (targetId !== null && targetId !== "") {
        const match = allFeatures.find((f) => String(f.get("id")) === String(targetId));
        if (match) {
          const coord = match.getGeometry().getCoordinates();
          view.animate({ center: coord, zoom: 16, duration: 600 }, () => {
            showPopupForFeature(match, coord);
          });
        }
      }
    })
    .catch(() => {
      if (locationListEl) {
        locationListEl.innerHTML = `
          <div class="empty-state text-danger">
            <i class="bi bi-wifi-off fs-4"></i>
            <span>Gagal memuat data dari server.</span>
          </div>
        `;
      }
    });

  function syncMarkerLayersVisibility() {
    const showMarkers = document.getElementById("checkbox2")?.checked ?? true;
    const useCluster = document.getElementById("checkboxCluster")?.checked ?? true;
    clusterLayer.setVisible(showMarkers && useCluster);
    singleMarkerLayer.setVisible(showMarkers && !useCluster);
    if (!showMarkers) overlay.setPosition(undefined);
  }

  // Click on marker or cluster (or smart route check with alternatives)
  let routeCheckMode = false;
  let routePointA = null;
  let routePointB = null;
  let rawCandidateRoutes = []; // [{ coords, distance, duration, fallback }]
  let evaluatedRoutes = [];
  let selectedRouteIdx = 0;

  function distancePointToSegmentMeters(ptCoord, aCoord, bCoord) {
    const dx = bCoord[0] - aCoord[0];
    const dy = bCoord[1] - aCoord[1];
    const lenSq = dx * dx + dy * dy;
    let t = 0;
    if (lenSq > 0) {
      t = ((ptCoord[0] - aCoord[0]) * dx + (ptCoord[1] - aCoord[1]) * dy) / lenSq;
      t = Math.max(0, Math.min(1, t));
    }
    const closest = [aCoord[0] + t * dx, aCoord[1] + t * dy];
    return getDistance(toLonLat(ptCoord), toLonLat(closest));
  }

  function distancePointToPolylineMeters(ptCoord, pathCoords) {
    let minDist = Infinity;
    for (let i = 0; i < pathCoords.length - 1; i++) {
      const d = distancePointToSegmentMeters(ptCoord, pathCoords[i], pathCoords[i + 1]);
      if (d < minDist) minDist = d;
    }
    return minDist;
  }

  function renderSelectedRouteDetails() {
    const statusEl = document.getElementById("route-status");
    const resultsEl = document.getElementById("route-results");
    const radius = Number(document.getElementById("route-radius")?.value || 500);
    if (!evaluatedRoutes.length || !statusEl || !resultsEl) return;

    // Redraw route lines cleanly (preserving A and B markers)
    routeCheckSource.getFeatures()
      .filter((f) => f.get("kind") === "line")
      .forEach((f) => routeCheckSource.removeFeature(f));

    evaluatedRoutes.forEach((r, idx) => {
      const lineFeat = new Feature(new LineString(r.coords));
      lineFeat.set("kind", "line");
      lineFeat.set("active", idx === selectedRouteIdx);
      lineFeat.set("safe", r.hits.length === 0);
      routeCheckSource.addFeature(lineFeat);
    });

    const active = evaluatedRoutes[selectedRouteIdx];
    const km = active.distance ? (active.distance / 1000).toFixed(2) : "-";
    const mins = active.duration ? Math.max(1, Math.round(active.duration / 60)) : "-";
    const metaSuffix = active.fallback
      ? `<div class="mt-1 opacity-75">Mode garis lurus (offline)</div>`
      : `<div class="mt-1 opacity-75">Jarak: ${km} km (~${mins} mnt)</div>`;

    if (active.hits.length === 0) {
      statusEl.className = "alert alert-success py-2 px-2 mb-2 small";
      statusEl.innerHTML = `<i class="bi bi-shield-check me-1"></i> Aman! Tidak ada titik rawan dalam radius <strong>${radius} m</strong>.${metaSuffix}`;
    } else {
      const highCount = active.hits.filter((h) => h.feat.get("tingkat_rawan") === "Tinggi").length;
      statusEl.className = "alert alert-danger py-2 px-2 mb-2 small";
      statusEl.innerHTML = `<i class="bi bi-exclamation-triangle-fill me-1"></i> Waspada! <strong>${active.hits.length} titik rawan</strong> (${highCount} Tinggi) dalam radius <strong>${radius} m</strong>.${metaSuffix}`;
    }

    resultsEl.innerHTML = "";

    // Alternative route selector pills if > 1 route
    if (evaluatedRoutes.length > 1) {
      const altWrap = document.createElement("div");
      altWrap.className = "route-alt-pills";
      evaluatedRoutes.forEach((r, idx) => {
        const pill = document.createElement("button");
        pill.type = "button";
        pill.className = `route-alt-btn${idx === selectedRouteIdx ? " active" : ""}`;
        const rKm = (r.distance / 1000).toFixed(1);
        const tag = r.isSafest ? '<span class="badge bg-success ms-1">Teraman</span>' : "";
        pill.innerHTML = `<span>Rute ${idx + 1}${tag}</span><span>${r.hits.length} rawan • ${rKm} km</span>`;
        pill.addEventListener("click", () => {
          selectedRouteIdx = idx;
          renderSelectedRouteDetails();
        });
        altWrap.appendChild(pill);
      });
      resultsEl.appendChild(altWrap);
    }

    active.hits.forEach(({ feat, dist }) => {
      const btn = document.createElement("button");
      btn.type = "button";
      btn.className = "route-hit-item";
      const nama = feat.get("Nama_Tempa") || "Titik Rawan";
      const lvl = feat.get("tingkat_rawan") || "Sedang";
      btn.innerHTML = `
        <span class="text-truncate fw-semibold text-dark">${escapeHtml(nama)}</span>
        <span class="sev-badge ${getSeverityClass(lvl)} flex-shrink-0">${Math.round(dist)} m</span>
      `;
      btn.addEventListener("click", () => {
        const c = feat.getGeometry().getCoordinates();
        view.animate({ center: c, zoom: 16, duration: 500 }, () => showPopupForFeature(feat, c));
      });
      resultsEl.appendChild(btn);
    });
  }

  function evaluateRouteHazards() {
    const radius = Number(document.getElementById("route-radius")?.value || 500);
    if (!rawCandidateRoutes.length) return;

    evaluatedRoutes = rawCandidateRoutes.map((cand) => {
      const hits = [];
      allFeatures.forEach((feat) => {
        const coord = feat.getGeometry().getCoordinates();
        const dist = distancePointToPolylineMeters(coord, cand.coords);
        if (dist <= radius) hits.push({ feat, dist });
      });
      hits.sort((a, b) => a.dist - b.dist);
      const riskScore = hits.reduce((sum, h) => {
        const lvl = h.feat.get("tingkat_rawan");
        return sum + (lvl === "Tinggi" ? 3 : lvl === "Sedang" ? 2 : 1);
      }, 0);
      return { ...cand, hits, riskScore, isSafest: false };
    });

    // Pick safest route (lowest riskScore, then fewer hits, then shorter distance)
    let safestIdx = 0;
    evaluatedRoutes.forEach((r, i) => {
      const best = evaluatedRoutes[safestIdx];
      if (
        r.riskScore < best.riskScore ||
        (r.riskScore === best.riskScore && r.hits.length < best.hits.length) ||
        (r.riskScore === best.riskScore && r.hits.length === best.hits.length && r.distance < best.distance)
      ) {
        safestIdx = i;
      }
    });
    evaluatedRoutes[safestIdx].isSafest = true;
    selectedRouteIdx = safestIdx;
    renderSelectedRouteDetails();
  }

  function resetRouteCheck() {
    routePointA = null;
    routePointB = null;
    rawCandidateRoutes = [];
    evaluatedRoutes = [];
    selectedRouteIdx = 0;
    routeCheckSource.clear();
    const statusEl = document.getElementById("route-status");
    const resultsEl = document.getElementById("route-results");
    if (statusEl) {
      statusEl.className = "alert alert-primary py-2 px-2 mb-2 small";
      statusEl.innerHTML = "Klik <strong>Titik Asal (A)</strong> pada peta.";
    }
    if (resultsEl) resultsEl.innerHTML = "";
  }

  document.getElementById("btn-check-route")?.addEventListener("click", () => {
    routeCheckMode = !routeCheckMode;
    document.getElementById("btn-check-route")?.classList.toggle("active", routeCheckMode);
    document.getElementById("route-check-card")?.classList.toggle("d-none", !routeCheckMode);
    if (routeCheckMode) {
      nearestBanner?.classList.add("d-none");
      resetRouteCheck();
    } else {
      resetRouteCheck();
    }
  });

  document.getElementById("btn-close-route")?.addEventListener("click", () => {
    routeCheckMode = false;
    document.getElementById("btn-check-route")?.classList.remove("active");
    document.getElementById("route-check-card")?.classList.add("d-none");
    resetRouteCheck();
  });

  document.getElementById("btn-reset-route")?.addEventListener("click", resetRouteCheck);
  document.getElementById("route-radius")?.addEventListener("change", evaluateRouteHazards);

  map.on("singleclick", (evt) => {
    if (routeCheckMode) {
      if (!routePointA) {
        routePointA = evt.coordinate;
        const fA = new Feature(new Point(routePointA));
        fA.set("kind", "start");
        routeCheckSource.addFeature(fA);
        const statusEl = document.getElementById("route-status");
        if (statusEl) {
          statusEl.className = "alert alert-info py-2 px-2 mb-2 small";
          statusEl.innerHTML = "Sekarang klik <strong>Titik Tujuan (B)</strong> pada peta.";
        }
      } else if (!routePointB) {
        routePointB = evt.coordinate;
        const fB = new Feature(new Point(routePointB));
        fB.set("kind", "end");
        routeCheckSource.addFeature(fB);

        const statusEl = document.getElementById("route-status");
        if (statusEl) {
          statusEl.className = "alert alert-secondary py-2 px-2 mb-2 small";
          statusEl.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mencari rute alternatif teraman...';
        }

        const [lonA, latA] = toLonLat(routePointA);
        const [lonB, latB] = toLonLat(routePointB);
        const osrmUrl = `https://router.project-osrm.org/route/v1/driving/${lonA},${latA};${lonB},${latB}?overview=full&geometries=geojson&alternatives=true`;

        fetch(osrmUrl)
          .then((r) => (r.ok ? r.json() : null))
          .then((data) => {
            if (data && data.routes && data.routes.length > 0) {
              rawCandidateRoutes = data.routes.slice(0, 3).map((route) => ({
                coords: route.geometry.coordinates.map((c) => fromLonLat(c)),
                distance: route.distance,
                duration: route.duration,
                fallback: false,
              }));
            } else {
              rawCandidateRoutes = [{ coords: [routePointA, routePointB], distance: 0, duration: 0, fallback: true }];
            }
          })
          .catch(() => {
            rawCandidateRoutes = [{ coords: [routePointA, routePointB], distance: 0, duration: 0, fallback: true }];
          })
          .finally(() => {
            evaluateRouteHazards();
          });
      }
      return;
    }

    const clicked = map.forEachFeatureAtPixel(
      evt.pixel,
      (feat) => feat,
      { layerFilter: (layer) => layer === clusterLayer || layer === singleMarkerLayer }
    );

    if (!clicked) {
      overlay.setPosition(undefined);
      return;
    }

    const clusterMembers = clicked.get("features");
    if (clusterMembers) {
      if (clusterMembers.length === 1) {
        const single = clusterMembers[0];
        showPopupForFeature(single, single.getGeometry().getCoordinates());
      } else {
        // Zoom into cluster
        const coords = clicked.getGeometry().getCoordinates();
        view.animate({ center: coords, zoom: (view.getZoom() || 13) + 2, duration: 400 });
      }
      return;
    }

    showPopupForFeature(clicked, clicked.getGeometry().getCoordinates());
  });

  // Hover tooltip
  map.on("pointermove", (evt) => {
    if (evt.dragging) {
      tooltipEl.classList.remove("visible");
      return;
    }

    const clicked = map.forEachFeatureAtPixel(
      evt.pixel,
      (feat) => feat,
      { layerFilter: (layer) => layer === clusterLayer || layer === singleMarkerLayer }
    );

    if (clicked) {
      map.getTargetElement().style.cursor = "pointer";
      const clusterMembers = clicked.get("features");
      let label = "";
      if (clusterMembers) {
        label = clusterMembers.length === 1
          ? clusterMembers[0].get("Nama_Tempa") || "Titik Rawan"
          : `${clusterMembers.length} Titik Rawan (Klik untuk zoom)`;
      } else {
        label = clicked.get("Nama_Tempa") || "Titik Rawan";
      }
      tooltipEl.textContent = label;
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

  // Search
  if (searchInput) {
    searchInput.addEventListener("input", () => {
      if (clearSearchBtn) clearSearchBtn.classList.toggle("d-none", searchInput.value.length === 0);
      applyFiltersAndRender();
    });
  }

  if (clearSearchBtn && searchInput) {
    clearSearchBtn.addEventListener("click", () => {
      searchInput.value = "";
      clearSearchBtn.classList.add("d-none");
      applyFiltersAndRender();
      searchInput.focus();
    });
  }

  // Severity pills
  document.querySelectorAll(".sev-pill").forEach((pill) => {
    pill.addEventListener("click", () => {
      activeSeverity = pill.dataset.severity;
      document.querySelectorAll(".sev-pill").forEach((p) => p.classList.remove("active"));
      pill.classList.add("active");
      applyFiltersAndRender();
    });
  });

  // Layer checkboxes
  document.getElementById("checkbox1")?.addEventListener("change", (event) => {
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

  document.getElementById("checkbox2")?.addEventListener("change", syncMarkerLayersVisibility);
  document.getElementById("checkboxCluster")?.addEventListener("change", syncMarkerLayersVisibility);
  document.getElementById("checkboxHeatmap")?.addEventListener("change", (e) => {
    heatmapLayer.setVisible(e.target.checked);
  });

  // Basemap switcher
  document.querySelectorAll(".basemap-btn").forEach((btn) => {
    btn.addEventListener("click", () => {
      const selected = btn.dataset.basemap;
      Object.entries(basemapLayers).forEach(([key, layer]) => layer.setVisible(key === selected));
      document.querySelectorAll(".basemap-btn").forEach((b) => b.classList.remove("active"));
      btn.classList.add("active");
    });
  });

  // Sidebar toggle & Reset view
  togglePanelBtn?.addEventListener("click", () => {
    sidebarEl?.classList.toggle("is-collapsed");
    togglePanelBtn.classList.toggle("active", !sidebarEl?.classList.contains("is-collapsed"));
  });

  resetViewBtn?.addEventListener("click", () => {
    overlay.setPosition(undefined);
    view.animate({ center: PEKANBARU_CENTER, zoom: DEFAULT_ZOOM, duration: 600 });
  });

  // Geolocation & Nearest Hazard
  myLocationBtn?.addEventListener("click", () => {
    if (!navigator.geolocation) {
      showMapToast("Browser Anda tidak mendukung geolokasi.", "error");
      return;
    }

    myLocationBtn.disabled = true;
    navigator.geolocation.getCurrentPosition(
      (pos) => {
        myLocationBtn.disabled = false;
        const userLonLat = [pos.coords.longitude, pos.coords.latitude];
        const userCoord = fromLonLat(userLonLat);

        userLocSource.clear();
        userLocSource.addFeature(new Feature(new Point(userCoord)));
        view.animate({ center: userCoord, zoom: 14, duration: 600 });

        if (allFeatures.length > 0) {
          let minDist = Infinity;
          nearestFeature = null;
          allFeatures.forEach((feat) => {
            const featLonLat = toLonLat(feat.getGeometry().getCoordinates());
            const dist = getDistance(userLonLat, featLonLat);
            if (dist < minDist) {
              minDist = dist;
              nearestFeature = feat;
            }
          });

          if (nearestFeature && nearestBanner) {
            const kmText = minDist >= 1000 ? `${(minDist / 1000).toFixed(2)} km` : `${Math.round(minDist)} m`;
            nearestTitle.textContent = nearestFeature.get("Nama_Tempa") || "Titik Rawan";
            nearestDistance.textContent = `Jarak dari Anda: ${kmText} (${nearestFeature.get("tingkat_rawan") || "Sedang"})`;
            nearestBanner.classList.remove("d-none");
          }
        }
      },
      () => {
        myLocationBtn.disabled = false;
        showMapToast("Gagal mengakses lokasi Anda. Pastikan izin lokasi aktif.", "error");
      }
    );
  });

  focusNearestBtn?.addEventListener("click", () => {
    if (!nearestFeature) return;
    const coord = nearestFeature.getGeometry().getCoordinates();
    view.animate({ center: coord, zoom: 16, duration: 600 }, () => {
      showPopupForFeature(nearestFeature, coord);
    });
  });

  closeNearestBtn?.addEventListener("click", () => {
    nearestBanner?.classList.add("d-none");
  });

  // Proposal Modal & Mini Picker Map
  let pickerMap = null;
  const pickerSource = new VectorSource();

  function initPickerMap() {
    if (pickerMap) {
      setTimeout(() => pickerMap.updateSize(), 150);
      return;
    }
    const pickerLayer = new VectorLayer({
      source: pickerSource,
      style: new Style({
        image: new CircleStyle({
          radius: 9,
          fill: new Fill({ color: "#f82249" }),
          stroke: new Stroke({ color: "#ffffff", width: 2.5 }),
        }),
      }),
    });

    pickerMap = new Map({
      target: "picker-map",
      layers: [new TileLayer({ source: new OSM() }), pickerLayer],
      view: new View({ center: PEKANBARU_CENTER, zoom: 13 }),
    });

    pickerMap.on("singleclick", (evt) => {
      pickerSource.clear();
      pickerSource.addFeature(new Feature(new Point(evt.coordinate)));
      const [lon, lat] = toLonLat(evt.coordinate);
      document.getElementById("usulanX").value = lon.toFixed(6);
      document.getElementById("usulanY").value = lat.toFixed(6);

      const alamatEl = document.getElementById("usulanAlamat");
      const kecEl = document.getElementById("usulanKecamatan");
      if (alamatEl) {
        const prevPh = alamatEl.placeholder;
        alamatEl.placeholder = "Mengambil alamat otomatis...";
        fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lon}&accept-language=id`)
          .then((r) => (r.ok ? r.json() : null))
          .then((data) => {
            if (!data) return;
            if (data.display_name) alamatEl.value = data.display_name;
            const addr = data.address || {};
            const kec = addr.city_district || addr.suburb || addr.municipality || addr.town || "";
            if (kec && kecEl) {
              kecEl.value = kec.replace(/^(Kecamatan|Kec\.?)\s+/i, "").trim();
            }
          })
          .catch(() => {})
          .finally(() => {
            alamatEl.placeholder = prevPh;
          });
      }
    });
  }

  proposeBtn?.addEventListener("click", () => {
    const modalEl = document.getElementById("modalUsulan");
    if (!modalEl || !window.bootstrap) return;
    window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
    setTimeout(initPickerMap, 250);
  });

  document.getElementById("formUsulan")?.addEventListener("submit", (e) => {
    e.preventDefault();
    const xVal = document.getElementById("usulanX").value;
    const yVal = document.getElementById("usulanY").value;
    if (!xVal || !yVal) {
      showMapToast("Silakan klik pada peta untuk memilih titik koordinat!", "error");
      return;
    }

    const btn = document.getElementById("btnSubmitUsulan");
    btn.disabled = true;

    const fd = new FormData();
    fd.append("Nama_Tempa", document.getElementById("usulanNama").value);
    fd.append("nama_pengusul", document.getElementById("usulanPengusul").value || "Masyarakat");
    fd.append("tingkat_rawan", document.getElementById("usulanTingkat").value);
    fd.append("kecamatan", document.getElementById("usulanKecamatan").value || "-");
    fd.append("Alamat", document.getElementById("usulanAlamat").value);
    fd.append("keterangan", document.getElementById("usulanKeterangan").value);
    fd.append("X", xVal);
    fd.append("Y", yVal);
    const fotoFile = document.getElementById("usulanFoto").files[0];
    if (fotoFile) fd.append("foto", fotoFile);

    fetch("/usulan.php", { method: "POST", body: fd })
      .then((res) => res.json())
      .then((data) => {
        if (data.success) {
          window.bootstrap.Modal.getOrCreateInstance(document.getElementById("modalUsulan")).hide();
          e.target.reset();
          pickerSource.clear();
          showMapToast(data.message || "Usulan berhasil dikirim!");
        } else {
          showMapToast(data.error || "Gagal mengirim usulan.", "error");
        }
      })
      .catch(() => showMapToast("Terjadi kesalahan saat mengirim usulan.", "error"))
      .finally(() => {
        btn.disabled = false;
      });
  });
}
