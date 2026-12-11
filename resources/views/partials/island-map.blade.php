{{--
  Peta lowongan 3D: pulau > provinsi > kota > pin lowongan.
  Dipakai lewat: @include('partials.island-map')
  Variabel dari JobController: $mapJobs, $mapVersion.
  Pustaka: MapLibre GL JS. Basemap: OpenFreeMap (OpenStreetMap).
  Batas provinsi: public/geo/indonesia-provinsi.json
--}}
<link rel="stylesheet" href="https://unpkg.com/maplibre-gl@4.7.1/dist/maplibre-gl.css">

<style>
  .m3d-section {
    margin-top: 56px;
    background: #ffffff;
    border: 1px solid #dfebf2;
    border-radius: 24px;
    padding: 28px;
    box-shadow: 0 10px 30px -10px rgba(25, 53, 70, 0.1);
  }

  .m3d-head {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 18px;
  }

  .m3d-head h3 {
    font-family: 'Lato', sans-serif;
    font-size: 24px;
    font-weight: 800;
    color: #065B98;
  }

  .m3d-head p {
    font-size: 13px;
    color: #546d7a;
    margin-top: 4px;
    max-width: 620px;
    line-height: 1.55;
  }

  .m3d-live {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    color: #546d7a;
    background: #F2F9FC;
    border: 1px solid #d6e4ec;
    border-radius: 999px;
    padding: 6px 14px;
  }

  .m3d-live i.dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #10a56b;
    box-shadow: 0 0 0 0 rgba(16, 165, 107, .5);
    animation: m3dPulse 2s infinite;
  }

  .m3d-live.is-off i.dot { background: #c9a227; animation: none; }

  @keyframes m3dPulse {
    0% { box-shadow: 0 0 0 0 rgba(16, 165, 107, .5); }
    70% { box-shadow: 0 0 0 8px rgba(16, 165, 107, 0); }
    100% { box-shadow: 0 0 0 0 rgba(16, 165, 107, 0); }
  }

  .m3d-stage {
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    border: 1px solid #d6e4ec;
    background: linear-gradient(180deg, #dff0f7 0%, #c9e4ef 100%);
  }

  #m3dMap {
    width: 100%;
    height: 640px;
  }

  .m3d-top {
    position: absolute;
    top: 14px;
    left: 14px;
    right: 14px;
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    align-items: center;
    pointer-events: none;
    z-index: 3;
  }

  .m3d-top > * { pointer-events: auto; }

  .m3d-crumbs {
    display: inline-flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 4px;
    background: rgba(255, 255, 255, .94);
    border: 1px solid #d6e4ec;
    border-radius: 999px;
    padding: 5px 8px;
    box-shadow: 0 6px 18px -8px rgba(25, 53, 70, .25);
    max-width: calc(100% - 380px);
  }

  .m3d-crumbs button {
    border: none;
    background: transparent;
    color: #065B98;
    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    font-weight: 600;
    padding: 5px 10px;
    border-radius: 999px;
    cursor: pointer;
    transition: background .2s, color .2s;
  }

  .m3d-crumbs button:hover { background: #065B98; color: #ffffff; }
  .m3d-crumbs .cur { font-size: 12px; font-weight: 700; color: #193546; padding: 5px 10px; }
  .m3d-crumbs .sep { color: #9ab3c1; font-size: 10px; }

  .m3d-btn {
    border: 1px solid #d6e4ec;
    background: rgba(255, 255, 255, .94);
    color: #065B98;
    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    font-weight: 600;
    padding: 8px 14px;
    border-radius: 999px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    box-shadow: 0 6px 18px -8px rgba(25, 53, 70, .25);
    transition: background .2s, color .2s;
  }

  .m3d-btn:hover:not(:disabled) { background: #065B98; color: #ffffff; }
  .m3d-btn:disabled { opacity: .5; cursor: default; }

  .m3d-hint {
    position: absolute;
    left: 14px;
    bottom: 14px;
    z-index: 3;
    background: rgba(255, 255, 255, .94);
    border: 1px solid #d6e4ec;
    border-radius: 14px;
    padding: 9px 13px;
    font-size: 11.5px;
    color: #546d7a;
    line-height: 1.5;
    max-width: 240px;
    box-shadow: 0 6px 18px -8px rgba(25, 53, 70, .25);
  }

  .m3d-hint strong { color: #065B98; }

  .m3d-panel {
    position: absolute;
    top: 62px;
    right: 14px;
    bottom: 14px;
    width: 340px;
    z-index: 3;
    background: rgba(255, 255, 255, .96);
    border: 1px solid #d6e4ec;
    border-radius: 18px;
    padding: 16px;
    display: flex;
    flex-direction: column;
    box-shadow: 0 14px 34px -12px rgba(25, 53, 70, .3);
    backdrop-filter: blur(8px);
    min-height: 0;
  }

  .m3d-body {
    flex: 1;
    overflow-y: auto;
    min-height: 0;
    padding-right: 4px;
  }

  .m3d-title {
    font-family: 'Lato', sans-serif;
    font-size: 17px;
    font-weight: 800;
    color: #193546;
  }

  .m3d-sub {
    font-size: 12.5px;
    color: #546d7a;
    line-height: 1.55;
    margin-top: 4px;
  }

  .m3d-list {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-top: 14px;
  }

  .m3d-item {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 11px 13px;
    border: 1px solid #dfebf2;
    border-radius: 13px;
    background: #F6FAFC;
    color: #193546;
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    font-weight: 600;
    text-align: left;
    cursor: pointer;
    transition: border-color .2s, background .2s;
  }

  .m3d-item:hover,
  .m3d-item:focus-visible {
    border-color: #0DB8D3;
    background: #ffffff;
    outline: none;
  }

  .m3d-item.is-empty { opacity: .6; }

  .m3d-pill {
    margin-left: auto;
    background: rgba(13, 184, 211, 0.16);
    color: #065B98;
    font-size: 11.5px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 999px;
    white-space: nowrap;
  }

  .m3d-item.is-empty .m3d-pill { background: #eaf0f4; color: #6b8492; }
  .m3d-item i.fa-chevron-right { font-size: 10px; color: #6b8492; }

  .m3d-empty {
    margin-top: 14px;
    padding: 16px;
    border: 1px dashed #b9d4e6;
    border-radius: 14px;
    font-size: 12.5px;
    color: #546d7a;
    line-height: 1.6;
  }

  .m3d-job {
    border: 1px solid #dfebf2;
    border-radius: 15px;
    padding: 13px 14px;
    background: #ffffff;
    transition: border-color .2s, box-shadow .2s;
  }

  .m3d-job + .m3d-job { margin-top: 10px; }
  .m3d-job.is-hot { border-color: #0DB8D3; box-shadow: 0 0 0 3px rgba(13, 184, 211, .16); }

  .m3d-job-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; }

  .m3d-job-title {
    font-family: 'Lato', sans-serif;
    font-size: 14.5px;
    font-weight: 800;
    color: #193546;
    line-height: 1.3;
  }

  .m3d-job-badge {
    flex-shrink: 0;
    background: #065B98;
    color: #ffffff;
    font-size: 10px;
    font-weight: 700;
    padding: 3px 9px;
    border-radius: 999px;
  }

  .m3d-job-company { font-size: 12px; font-weight: 600; color: #6b8492; margin-top: 4px; }

  .m3d-job-meta { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 9px; font-size: 11px; color: #546d7a; }
  .m3d-job-meta span { background: #eef6fa; padding: 3px 8px; border-radius: 6px; }

  .m3d-job-address { margin-top: 9px; font-size: 11.5px; color: #546d7a; line-height: 1.5; }
  .m3d-job-address i { color: #0DB8D3; margin-right: 6px; }
  .m3d-approx { color: #9a7b13; font-weight: 600; }

  .m3d-job-foot {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    margin-top: 11px;
    padding-top: 11px;
    border-top: 1px solid #e6f0f5;
  }

  .m3d-job-salary { font-size: 11px; color: #6b8492; }
  .m3d-job-salary strong { display: block; font-size: 12.5px; color: #065B98; }

  .m3d-actions { display: flex; gap: 6px; }

  .m3d-mini {
    padding: 7px 12px;
    border-radius: 10px;
    font-family: 'Lato', sans-serif;
    font-size: 11.5px;
    font-weight: 700;
    border: 1.5px solid #065B98;
    background: transparent;
    color: #065B98;
    cursor: pointer;
    transition: background .2s, color .2s;
  }

  .m3d-mini:hover:not(:disabled) { background: #065B98; color: #ffffff; }
  .m3d-mini.ghost { border-color: #cfe0ec; color: #546d7a; }
  .m3d-mini:disabled { opacity: .65; cursor: not-allowed; background: #eaf4f8; color: #546d7a; border-color: #cfe0ec; }

  /* Label HTML di atas peta */
  .m3d-label {
    border: none;
    cursor: pointer;
    font-family: 'Lato', sans-serif;
    font-weight: 900;
    font-size: 13px;
    color: #193546;
    background: rgba(255, 255, 255, .95);
    border-radius: 999px;
    padding: 5px 11px 5px 12px;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    box-shadow: 0 6px 16px -6px rgba(25, 53, 70, .45);
    white-space: nowrap;
  }

  .m3d-label:hover { background: #ffffff; box-shadow: 0 8px 18px -6px rgba(25, 53, 70, .6); }

  .m3d-label b {
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    font-weight: 700;
    color: #ffffff;
    background: #1B7FDC;
    border-radius: 999px;
    padding: 1px 8px;
  }

  .m3d-label.zero { font-weight: 700; font-size: 11.5px; color: #6b8492; background: rgba(255, 255, 255, .8); }
  .m3d-label.zero b { background: #b8cad5; }
  .m3d-label.city b { background: #065B98; }

  /* Pin lowongan */
  .m3d-pin {
    width: 40px;
    height: 40px;
    border-radius: 50% 50% 50% 0;
    transform: rotate(-45deg);
    background: linear-gradient(135deg, #065B98 0%, #1B7FDC 60%, #0DB8D3 100%);
    border: 3px solid #ffffff;
    box-shadow: 0 8px 18px -4px rgba(25, 53, 70, .55);
    display: grid;
    place-items: center;
    cursor: pointer;
    transition: box-shadow .15s, filter .15s;
  }

  .m3d-pin span {
    transform: rotate(45deg);
    color: #ffffff;
    font-family: 'Lato', sans-serif;
    font-weight: 900;
    font-size: 14px;
  }

  .m3d-pin.approx { background: linear-gradient(135deg, #8a6d0a 0%, #d9a91f 100%); }
  .m3d-pin:hover, .m3d-pin.is-hot { filter: brightness(1.15); box-shadow: 0 0 0 5px rgba(13, 184, 211, .35), 0 8px 18px -4px rgba(25, 53, 70, .55); }

  .m3d-popup { font-family: 'Poppins', sans-serif; min-width: 210px; }
  .m3d-popup h4 { font-family: 'Lato', sans-serif; font-size: 14.5px; font-weight: 800; color: #193546; line-height: 1.3; }
  .m3d-popup p { font-size: 11.5px; color: #546d7a; margin-top: 3px; line-height: 1.45; }
  .m3d-popup .row + .row { margin-top: 10px; padding-top: 10px; border-top: 1px solid #e6f0f5; }
  .m3d-popup .m3d-mini { margin-top: 8px; }

  .maplibregl-popup-content { border-radius: 14px; padding: 14px 16px; box-shadow: 0 14px 30px -10px rgba(25, 53, 70, .4); }
  .maplibregl-ctrl-attrib { font-size: 10px; }

  .m3d-toast {
    position: absolute;
    left: 50%;
    bottom: 18px;
    transform: translate(-50%, 20px);
    opacity: 0;
    z-index: 4;
    background: #193546;
    color: #ffffff;
    font-size: 12px;
    font-weight: 600;
    padding: 9px 16px;
    border-radius: 999px;
    transition: opacity .3s, transform .3s;
    pointer-events: none;
    white-space: nowrap;
  }

  .m3d-toast.show { opacity: 1; transform: translate(-50%, 0); }

  .m3d-credit { font-size: 11px; color: #8aa0ad; margin-top: 10px; line-height: 1.5; }
  .m3d-credit a { color: #546d7a; }

  @media (max-width: 992px) {
    .m3d-section { padding: 18px; border-radius: 20px; }
    .m3d-head h3 { font-size: 21px; }
    .m3d-stage { overflow: visible; border: none; background: transparent; }
    .m3d-mapwrap { position: relative; border-radius: 18px; overflow: hidden; border: 1px solid #d6e4ec; background: linear-gradient(180deg, #dff0f7 0%, #c9e4ef 100%); }
    #m3dMap { height: 460px; }
    .m3d-panel { position: static; width: auto; margin-top: 12px; max-height: 520px; backdrop-filter: none; }
    .m3d-crumbs { max-width: 100%; }
    .m3d-hint { display: none; }
  }
</style>

<section class="m3d-section" id="peta-lowongan" aria-labelledby="m3dHeading">
  <div class="m3d-head">
    <div>
      <h3 id="m3dHeading">Peta lowongan 3D seluruh Indonesia</h3>
      <p>Klik pulau untuk memperbesar, lalu pilih provinsi dan kota sampai terlihat pin lowongan di lokasi kantornya. Tinggi pilar menunjukkan banyaknya lowongan.</p>
    </div>
    <span class="m3d-live" id="m3dLive"><i class="dot"></i><span id="m3dLiveText">Menyambung data langsung...</span></span>
  </div>

  <div class="m3d-stage">
    <div class="m3d-mapwrap">
      <div id="m3dMap" data-lenis-prevent></div>

      <div class="m3d-top">
        <button type="button" class="m3d-btn" id="m3dBack" disabled><i class="fa-solid fa-arrow-left"></i> Kembali</button>
        <nav class="m3d-crumbs" id="m3dCrumbs" aria-label="Posisi pilihan peta"></nav>
      </div>

      <div class="m3d-hint"><strong>Tips:</strong> tahan Ctrl sambil menggulir untuk memperbesar manual. Tombol Esc kembali satu tingkat.</div>
      <div class="m3d-toast" id="m3dToast" role="status"></div>
    </div>

    <aside class="m3d-panel" id="m3dPanel" aria-live="polite">
      <div class="m3d-body" id="m3dBody" data-lenis-prevent></div>
    </aside>
  </div>

  <p class="m3d-credit">
    Peta dasar &copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> lewat
    <a href="https://openfreemap.org" target="_blank" rel="noopener">OpenFreeMap</a>. Batas provinsi dari
    <a href="https://github.com/Alf-Anas/batas-administrasi-indonesia" target="_blank" rel="noopener">Alf-Anas/batas-administrasi-indonesia</a>
    (disederhanakan). Pin berwarna emas berarti lokasi perkiraan di sekitar pusat kota.
  </p>
</section>

<script src="https://unpkg.com/maplibre-gl@4.7.1/dist/maplibre-gl.js"></script>
<script>
  (function () {
    // ------------------------------------------------------------------ data
    var REGIONS = @js(config('regions'));
    var JOBS = @js($mapJobs);
    var VERSION = @js($mapVersion);
    var DATA_URL = @js(route('loker.map'));
    var GEO_URL = @js(asset('geo/indonesia-provinsi.json'));
    var STYLE_URL = 'https://tiles.openfreemap.org/styles/liberty';
    var POLL_MS = 20000;

    // Bingkai kamera tiap pulau [barat, selatan, timur, utara]
    var ISLAND_BOUNDS = {
      sumatera: [95.0, -6.2, 106.4, 5.9],
      jawa: [105.0, -8.9, 116.2, -5.6],
      kalimantan: [108.6, -4.3, 119.2, 4.6],
      sulawesi: [118.6, -6.0, 125.5, 2.0],
      balinusa: [114.3, -11.0, 125.3, -8.0],
      maluku: [124.2, -8.4, 134.8, 2.6],
      papua: [130.5, -9.3, 141.3, 0.2]
    };
    var INDONESIA_BOUNDS = [94.8, -11.3, 141.3, 6.2];

    var ISLAND_ANCHOR = {
      sumatera: [101.4, -0.4], jawa: [110.6, -7.5], kalimantan: [114.4, 0.3], sulawesi: [121.0, -2.2],
      balinusa: [118.8, -9.3], maluku: [128.4, -2.2], papua: [138.4, -4.4]
    };

    // ----------------------------------------------------------------- state
    var state = { level: 0, island: null, province: null, city: null };
    var map = null;
    var mapReady = false;
    var geo = null;
    var provBounds = {};
    var provLabel = {};
    var baseSymbolLayers = [];
    var markers = [];
    var pinMarkers = [];
    var popup = null;
    var hoverKey = null;

    var bodyEl = document.getElementById('m3dBody');
    var crumbsEl = document.getElementById('m3dCrumbs');
    var backBtn = document.getElementById('m3dBack');
    var liveEl = document.getElementById('m3dLive');
    var liveText = document.getElementById('m3dLiveText');
    var toastEl = document.getElementById('m3dToast');

    // ---------------------------------------------------------------- helpers
    // Semua teks dari database dimasukkan lewat textContent (bukan innerHTML)
    // supaya aman dari isian HTML berbahaya pada judul atau alamat lowongan.
    function el(tag, cls, text) {
      var node = document.createElement(tag);
      if (cls) node.className = cls;
      if (text !== undefined && text !== null) node.textContent = text;
      return node;
    }

    function icon(cls) {
      var i = document.createElement('i');
      i.className = cls;
      return i;
    }

    function plural(n) { return n + ' lowongan'; }
    function islandLabel(key) { return REGIONS[key] ? REGIONS[key].label : key; }

    function jobsWhere(filter) { return JOBS.filter(filter); }
    function countIsland(k) { return jobsWhere(function (j) { return j.island === k; }).length; }
    function countProvince(p) { return jobsWhere(function (j) { return j.province === p; }).length; }
    function countCity(p, c) { return jobsWhere(function (j) { return j.province === p && j.city === c; }).length; }
    function provinceNames(island) { return Object.keys(REGIONS[island].provinces); }
    function cityJobs() { return jobsWhere(function (j) { return j.province === state.province && j.city === state.city; }); }

    function clock() {
      return new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    }

    function toast(msg) {
      toastEl.textContent = msg;
      toastEl.classList.add('show');
      setTimeout(function () { toastEl.classList.remove('show'); }, 3200);
    }

    // Lingkaran (poligon) berjari-jari meter di sekitar titik, untuk pilar kota.
    function circlePolygon(lat, lng, radiusM, steps) {
      var ring = [];
      var dLat = radiusM / 111320;
      var dLng = radiusM / (111320 * Math.cos(lat * Math.PI / 180));
      for (var i = 0; i <= steps; i++) {
        var a = (i / steps) * Math.PI * 2;
        ring.push([+(lng + dLng * Math.cos(a)).toFixed(6), +(lat + dLat * Math.sin(a)).toFixed(6)]);
      }
      return [ring];
    }

    function ringArea(ring) {
      var a = 0;
      for (var i = 0, n = ring.length - 1; i < n; i++) {
        a += ring[i][0] * ring[i + 1][1] - ring[i + 1][0] * ring[i][1];
      }
      return a / 2;
    }

    function ringCentroid(ring) {
      var a = ringArea(ring), cx = 0, cy = 0;
      if (Math.abs(a) < 1e-12) return ring[0];
      for (var i = 0, n = ring.length - 1; i < n; i++) {
        var f = ring[i][0] * ring[i + 1][1] - ring[i + 1][0] * ring[i][1];
        cx += (ring[i][0] + ring[i + 1][0]) * f;
        cy += (ring[i][1] + ring[i + 1][1]) * f;
      }
      return [cx / (6 * a), cy / (6 * a)];
    }

    // Hitung batas (bbox) dan titik label tiap provinsi dari GeoJSON.
    function indexGeo(fc) {
      fc.features.forEach(function (f) {
        var polys = f.geometry.type === 'MultiPolygon' ? f.geometry.coordinates : [f.geometry.coordinates];
        var w = 180, s = 90, e = -180, n = -90, best = null, bestArea = -1;
        polys.forEach(function (poly) {
          var outer = poly[0];
          outer.forEach(function (c) {
            if (c[0] < w) w = c[0];
            if (c[0] > e) e = c[0];
            if (c[1] < s) s = c[1];
            if (c[1] > n) n = c[1];
          });
          var area = Math.abs(ringArea(outer));
          if (area > bestArea) { bestArea = area; best = outer; }
        });
        provBounds[f.properties.name] = [w, s, e, n];
        provLabel[f.properties.name] = ringCentroid(best);
      });
    }

    function applyCountsToGeo() {
      if (!geo) return;
      geo.features.forEach(function (f) { f.properties.n = countProvince(f.properties.name); });
    }

    // -------------------------------------------------------- ekspresi gaya 3D
    function hotExpr() { return ['>', ['get', 'n'], 0]; }

    function heightExpr(st) {
      var cnt = ['min', ['get', 'n'], 8];
      if (st.level === 0) {
        return ['case', hotExpr(), ['+', 28000, ['*', 16000, cnt]], 6000];
      }
      var inIsland = ['==', ['get', 'island'], st.island || ''];
      if (st.level === 1) {
        return ['case', inIsland, ['case', hotExpr(), ['+', 14000, ['*', 8000, cnt]], 3500], 1200];
      }
      var isProv = ['==', ['get', 'name'], st.province || ''];
      return ['case', isProv, 2500, inIsland, ['case', hotExpr(), 6000, 2000], 1000];
    }

    function colorExpr(st) {
      var ramp = ['interpolate', ['linear'], ['min', ['get', 'n'], 6], 0, '#7fd3e3', 6, '#1B7FDC'];
      if (st.level === 0) return ['case', hotExpr(), ramp, '#d3e3ec'];
      var inIsland = ['==', ['get', 'island'], st.island || ''];
      if (st.level === 1) return ['case', inIsland, ['case', hotExpr(), ramp, '#bcd6e3'], '#e3edf2'];
      var isProv = ['==', ['get', 'name'], st.province || ''];
      return ['case', isProv, '#8fd8e6', inIsland, ['case', hotExpr(), ramp, '#cfe0e9'], '#e6eef3'];
    }

    function applyStyleForLevel() {
      if (!mapReady) return;
      map.setPaintProperty('prov-3d', 'fill-extrusion-height', heightExpr(state));
      map.setPaintProperty('prov-3d', 'fill-extrusion-color', colorExpr(state));
      map.setPaintProperty('prov-hover', 'fill-extrusion-height', ['+', heightExpr(state), 2500]);

      // Label peta dasar (nama jalan, tempat) hanya muncul pada tingkat kota.
      var vis = state.level === 3 ? 'visible' : 'none';
      baseSymbolLayers.forEach(function (id) { map.setLayoutProperty(id, 'visibility', vis); });
    }

    // --------------------------------------------------------------- kamera
    function toBounds(b) { return [[b[0], b[1]], [b[2], b[3]]]; }

    function padding() {
      var wide = window.innerWidth > 992;
      return { top: 70, bottom: 50, left: 50, right: wide ? 390 : 50 };
    }

    function flyToLevel() {
      if (!mapReady) return;
      var opts = { padding: padding(), duration: 1700, essential: true };

      if (state.level === 0) {
        map.fitBounds(toBounds(INDONESIA_BOUNDS), Object.assign(opts, { pitch: 48, bearing: -6 }));
      } else if (state.level === 1) {
        map.fitBounds(toBounds(ISLAND_BOUNDS[state.island]), Object.assign(opts, { pitch: 52, bearing: -8 }));
      } else if (state.level === 2) {
        map.fitBounds(toBounds(provBounds[state.province]), Object.assign(opts, { pitch: 55, bearing: 0, maxZoom: 9.5 }));
      } else {
        var list = cityJobs();
        var c = REGIONS[state.island].provinces[state.province][state.city];
        var pts = list.map(function (j) { return [j.lng, j.lat]; });
        if (!pts.length) pts = [[c[1], c[0]]];

        var b = new maplibregl.LngLatBounds(pts[0], pts[0]);
        pts.forEach(function (p) { b.extend(p); });

        var cam = map.cameraForBounds(b, { padding: padding() });
        var zoom = cam && cam.zoom ? Math.min(15.4, Math.max(11.8, cam.zoom - 0.3)) : 13;
        if (pts.length === 1) zoom = 15.2;
        var center = cam && cam.center ? cam.center : [c[1], c[0]];
        map.flyTo({ center: center, zoom: zoom, pitch: 62, bearing: -18, duration: 2200, essential: true });
      }
    }

    // ------------------------------------------------------ label & pin di peta
    function clearMarkers() {
      markers.forEach(function (m) { m.remove(); });
      markers = [];
      pinMarkers.forEach(function (p) { p.marker.remove(); });
      pinMarkers = [];
      if (popup) { popup.remove(); popup = null; }
    }

    function addLabel(lng, lat, text, count, cls, onClick) {
      var b = el('button', 'm3d-label' + (cls ? ' ' + cls : ''));
      b.type = 'button';
      b.appendChild(document.createTextNode(text));
      b.appendChild(el('b', null, String(count)));
      b.addEventListener('click', function (e) { e.stopPropagation(); onClick(); });
      markers.push(new maplibregl.Marker({ element: b, anchor: 'center' }).setLngLat([lng, lat]).addTo(map));
    }

    function drawLabels() {
      clearMarkers();
      if (!mapReady) return;

      if (state.level === 0) {
        Object.keys(REGIONS).forEach(function (k) {
          var n = countIsland(k);
          addLabel(ISLAND_ANCHOR[k][0], ISLAND_ANCHOR[k][1], islandLabel(k), n, n ? '' : 'zero', function () { go(1, k); });
        });
      } else if (state.level === 1) {
        provinceNames(state.island).forEach(function (p) {
          var pt = provLabel[p];
          if (!pt) return;
          var n = countProvince(p);
          addLabel(pt[0], pt[1], p, n, n ? '' : 'zero', function () { go(2, state.island, p); });
        });
      } else if (state.level === 2) {
        var cities = REGIONS[state.island].provinces[state.province];
        Object.keys(cities).forEach(function (c) {
          var n = countCity(state.province, c);
          if (!n) return;
          addLabel(cities[c][1], cities[c][0], c, n, 'city', function () { go(3, state.island, state.province, c); });
        });
      } else {
        drawPins();
      }
    }

    function drawPins() {
      // Pin yang titiknya sama persis dikelompokkan jadi satu.
      var groups = {};
      cityJobs().forEach(function (j) {
        var key = j.lat.toFixed(4) + ',' + j.lng.toFixed(4);
        (groups[key] = groups[key] || []).push(j);
      });

      Object.keys(groups).forEach(function (key) {
        var list = groups[key];
        var approx = list.every(function (j) { return j.approx; });

        var pin = el('div', 'm3d-pin' + (approx ? ' approx' : ''));
        pin.appendChild(el('span', null, list.length > 1 ? String(list.length) : '•'));
        pin.addEventListener('click', function (e) {
          e.stopPropagation();
          openPopup(list);
        });

        var marker = new maplibregl.Marker({ element: pin, anchor: 'bottom', offset: [0, 4] })
          .setLngLat([list[0].lng, list[0].lat])
          .addTo(map);
        pinMarkers.push({ marker: marker, el: pin, ids: list.map(function (j) { return j.id; }), list: list });
      });
    }

    function applyTo(job) {
      if (window.openApplyModal) window.openApplyModal(job.id, job.title, job.company);
    }

    function popupRow(job) {
      var row = el('div', 'row');
      row.appendChild(el('h4', null, job.title));
      row.appendChild(el('p', null, job.company + ' • ' + job.salary));
      if (job.address) row.appendChild(el('p', null, job.address));
      if (job.approx) row.appendChild(el('p', 'm3d-approx', 'Lokasi perkiraan di sekitar pusat kota'));
      var btn = el('button', 'm3d-mini', job.applied ? 'Sudah dilamar' : 'Lamar loker');
      btn.type = 'button';
      if (job.applied) btn.disabled = true;
      else btn.addEventListener('click', function () { applyTo(job); });
      row.appendChild(btn);
      return row;
    }

    function highlightJobs(ids) {
      document.querySelectorAll('.m3d-job').forEach(function (c) {
        c.classList.toggle('is-hot', ids.indexOf(Number(c.getAttribute('data-id'))) !== -1);
      });
      pinMarkers.forEach(function (p) {
        p.el.classList.toggle('is-hot', p.ids.some(function (id) { return ids.indexOf(id) !== -1; }));
      });
    }

    function openPopup(list) {
      if (popup) popup.remove();
      var wrap = el('div', 'm3d-popup');
      list.forEach(function (j) { wrap.appendChild(popupRow(j)); });
      popup = new maplibregl.Popup({ offset: 34, maxWidth: '300px', closeButton: true })
        .setLngLat([list[0].lng, list[0].lat])
        .setDOMContent(wrap)
        .addTo(map);
      highlightJobs(list.map(function (j) { return j.id; }));
    }

    // Pilar 3D kota pada tingkat provinsi
    function updateCityColumns() {
      if (!mapReady) return;
      var feats = [];
      if (state.level === 2) {
        var cities = REGIONS[state.island].provinces[state.province];
        Object.keys(cities).forEach(function (c) {
          var n = countCity(state.province, c);
          if (!n) return;
          feats.push({
            type: 'Feature',
            properties: { name: c, n: n },
            geometry: { type: 'Polygon', coordinates: circlePolygon(cities[c][0], cities[c][1], 9000, 36) }
          });
        });
      }
      map.getSource('city3d').setData({ type: 'FeatureCollection', features: feats });
    }

    // --------------------------------------------------------------- panel
    function listItem(name, total, onClick, empty) {
      var li = document.createElement('li');
      var btn = el('button', 'm3d-item' + (empty ? ' is-empty' : ''));
      btn.type = 'button';
      btn.appendChild(el('span', null, name));
      btn.appendChild(el('span', 'm3d-pill', plural(total)));
      btn.appendChild(icon('fa-solid fa-chevron-right'));
      btn.addEventListener('click', onClick);
      li.appendChild(btn);
      return li;
    }

    function jobCard(job) {
      var card = el('article', 'm3d-job');
      card.setAttribute('data-id', String(job.id));

      var top = el('div', 'm3d-job-top');
      top.appendChild(el('h4', 'm3d-job-title', job.title));
      if (job.badge) top.appendChild(el('span', 'm3d-job-badge', job.badge));
      card.appendChild(top);
      card.appendChild(el('div', 'm3d-job-company', job.company));

      var meta = el('div', 'm3d-job-meta');
      if (job.type) meta.appendChild(el('span', null, job.type));
      if (job.posted) meta.appendChild(el('span', null, job.posted));
      card.appendChild(meta);

      var addr = el('div', 'm3d-job-address');
      addr.appendChild(icon('fa-solid fa-location-dot'));
      addr.appendChild(document.createTextNode(job.address || (job.city + ', ' + job.province)));
      if (job.approx) addr.appendChild(el('div', 'm3d-approx', 'Lokasi perkiraan (HRD belum menandai titik pasti)'));
      card.appendChild(addr);

      var foot = el('div', 'm3d-job-foot');
      var salary = el('div', 'm3d-job-salary', 'Estimasi gaji pokok');
      salary.appendChild(el('strong', null, job.salary));
      foot.appendChild(salary);

      var actions = el('div', 'm3d-actions');
      var locate = el('button', 'm3d-mini ghost', 'Lihat di peta');
      locate.type = 'button';
      locate.addEventListener('click', function () {
        if (!mapReady) return;
        map.flyTo({ center: [job.lng, job.lat], zoom: 16.2, pitch: 64, duration: 1400, essential: true });
        var g = pinMarkers.filter(function (p) { return p.ids.indexOf(job.id) !== -1; })[0];
        if (g) openPopup(g.list);
        document.getElementById('m3dMap').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      });
      actions.appendChild(locate);

      var apply = el('button', 'm3d-mini', job.applied ? 'Sudah dilamar' : 'Lamar');
      apply.type = 'button';
      if (job.applied) apply.disabled = true;
      else apply.addEventListener('click', function () { applyTo(job); });
      actions.appendChild(apply);
      foot.appendChild(actions);
      card.appendChild(foot);

      card.addEventListener('mouseenter', function () { highlightJobs([job.id]); });
      card.addEventListener('mouseleave', function () { highlightJobs([]); });
      return card;
    }

    function renderPanel() {
      bodyEl.textContent = '';

      if (state.level === 0) {
        bodyEl.appendChild(el('h4', 'm3d-title', 'Pilih pulau'));
        bodyEl.appendChild(el('p', 'm3d-sub', 'Klik pulau di peta atau pilih dari daftar ini. Peta langsung memperbesar ke pulau yang dipilih.'));
        var list = el('ul', 'm3d-list');
        Object.keys(REGIONS).forEach(function (k) {
          var n = countIsland(k);
          list.appendChild(listItem(islandLabel(k), n, function () { go(1, k); }, n === 0));
        });
        bodyEl.appendChild(list);
        return;
      }

      if (state.level === 1) {
        bodyEl.appendChild(el('h4', 'm3d-title', 'Provinsi di ' + islandLabel(state.island)));
        var withJobs = provinceNames(state.island).filter(function (p) { return countProvince(p) > 0; });
        if (!withJobs.length) {
          bodyEl.appendChild(el('div', 'm3d-empty', 'Belum ada lowongan di ' + islandLabel(state.island) + '. Lowongan akan muncul di sini begitu HRD menayangkan posisi dengan alamat di pulau ini.'));
          return;
        }
        bodyEl.appendChild(el('p', 'm3d-sub', 'Pilih provinsi untuk melihat kota yang punya lowongan.'));
        var plist = el('ul', 'm3d-list');
        withJobs.sort(function (a, b) { return countProvince(b) - countProvince(a); }).forEach(function (p) {
          plist.appendChild(listItem(p, countProvince(p), function () { go(2, state.island, p); }));
        });
        bodyEl.appendChild(plist);
        return;
      }

      if (state.level === 2) {
        bodyEl.appendChild(el('h4', 'm3d-title', 'Kota di ' + state.province));
        var cities = Object.keys(REGIONS[state.island].provinces[state.province]).filter(function (c) { return countCity(state.province, c) > 0; });
        if (!cities.length) {
          bodyEl.appendChild(el('div', 'm3d-empty', 'Belum ada lowongan di ' + state.province + '.'));
          return;
        }
        bodyEl.appendChild(el('p', 'm3d-sub', 'Pilih kota untuk memperbesar peta ke kota tersebut.'));
        var clist = el('ul', 'm3d-list');
        cities.sort(function (a, b) { return countCity(state.province, b) - countCity(state.province, a); }).forEach(function (c) {
          clist.appendChild(listItem(c, countCity(state.province, c), function () { go(3, state.island, state.province, c); }));
        });
        bodyEl.appendChild(clist);
        return;
      }

      var jobs = cityJobs();
      bodyEl.appendChild(el('h4', 'm3d-title', plural(jobs.length) + ' di ' + state.city));
      bodyEl.appendChild(el('p', 'm3d-sub', 'Setiap pin di peta adalah lokasi kantor atau tempat penempatan. Klik pin untuk detail dan melamar.'));
      var wrap = el('div');
      wrap.style.marginTop = '12px';
      jobs.forEach(function (j) { wrap.appendChild(jobCard(j)); });
      bodyEl.appendChild(wrap);
    }

    function renderCrumbs() {
      crumbsEl.textContent = '';
      var trail = [{ label: 'Indonesia', to: [0] }];
      if (state.island) trail.push({ label: islandLabel(state.island), to: [1, state.island] });
      if (state.province) trail.push({ label: state.province, to: [2, state.island, state.province] });
      if (state.city) trail.push({ label: state.city, to: null });

      trail.forEach(function (step, i) {
        if (i > 0) crumbsEl.appendChild(el('span', 'sep', '›'));
        if (i === trail.length - 1 || !step.to) {
          crumbsEl.appendChild(el('span', 'cur', step.label));
        } else {
          var b = el('button', null, step.label);
          b.type = 'button';
          b.addEventListener('click', function () { go.apply(null, step.to); });
          crumbsEl.appendChild(b);
        }
      });
      backBtn.disabled = state.level === 0;
    }

    // ------------------------------------------------------------ navigasi
    function go(level, island, province, city) {
      state.level = level;
      state.island = island || null;
      state.province = province || null;
      state.city = city || null;
      render(true);
    }

    function up() {
      if (state.level === 3) go(2, state.island, state.province);
      else if (state.level === 2) go(1, state.island);
      else if (state.level === 1) go(0);
    }

    function render(moveCamera) {
      renderCrumbs();
      renderPanel();
      bodyEl.scrollTop = 0;
      if (mapReady) {
        applyStyleForLevel();
        updateCityColumns();
        drawLabels();
        if (moveCamera) flyToLevel();
      }
    }

    backBtn.addEventListener('click', up);
    document.addEventListener('keydown', function (e) {
      if (e.key !== 'Escape') return;
      var stage = document.querySelector('.m3d-stage');
      if (stage && stage.matches(':hover, :focus-within')) up();
    });

    // --------------------------------------------------- data real time (polling)
    function setLive(ok, text) {
      liveEl.classList.toggle('is-off', !ok);
      liveText.textContent = text;
    }

    function refresh() {
      if (document.hidden) return;
      fetch(DATA_URL, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin', cache: 'no-store' })
        .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
        .then(function (data) {
          if (data.version !== VERSION) {
            var before = JOBS.length;
            JOBS = data.jobs;
            VERSION = data.version;
            applyCountsToGeo();
            if (mapReady && geo) map.getSource('prov').setData(geo);

            // Bila kota yang sedang dibuka sudah tidak punya lowongan, naik satu tingkat.
            if (state.level === 3 && countCity(state.province, state.city) === 0) {
              go(2, state.island, state.province);
            } else {
              render(false);
            }

            var diff = JOBS.length - before;
            toast(diff > 0 ? diff + ' lowongan baru muncul di peta' : 'Data lowongan diperbarui');
          }
          setLive(true, 'Data langsung • diperbarui ' + clock());
        })
        .catch(function () { setLive(false, 'Koneksi terputus, mencoba lagi...'); });
    }

    setLive(true, 'Data langsung • dimuat ' + clock());
    setInterval(refresh, POLL_MS);
    document.addEventListener('visibilitychange', function () { if (!document.hidden) refresh(); });

    // ------------------------------------------------------------ peta
    function initMap() {
      try {
        map = new maplibregl.Map({
          container: 'm3dMap',
          style: STYLE_URL,
          center: [118, -2.5],
          zoom: 3.6,
          pitch: 48,
          bearing: -6,
          minZoom: 3,
          maxZoom: 18.5,
          maxPitch: 75,
          attributionControl: { compact: true },
          cooperativeGestures: true,
          locale: {
            'CooperativeGesturesHandler.WindowsHelpText': 'Gunakan Ctrl + gulir untuk memperbesar peta',
            'CooperativeGesturesHandler.MacHelpText': 'Gunakan ⌘ + gulir untuk memperbesar peta',
            'CooperativeGesturesHandler.MobileHelpText': 'Gunakan dua jari untuk menggeser peta'
          }
        });
      } catch (err) {
        setLive(false, 'Peta 3D tidak dapat dimuat di perangkat ini. Daftar lowongan tetap berfungsi.');
        return;
      }

      map.addControl(new maplibregl.NavigationControl({ visualizePitch: true }), 'bottom-left');

      map.on('error', function (e) {
        if (e && e.error && /Failed to fetch|NetworkError/i.test(String(e.error.message))) {
          setLive(false, 'Peta dasar gagal dimuat. Periksa koneksi internet.');
        }
      });

      map.on('load', function () {
        baseSymbolLayers = map.getStyle().layers
          .filter(function (l) { return l.type === 'symbol'; })
          .map(function (l) { return l.id; });

        map.setLight({ anchor: 'viewport', color: '#ffffff', intensity: 0.42, position: [1.4, 210, 50] });

        fetch(GEO_URL)
          .then(function (r) { return r.json(); })
          .then(function (fc) {
            geo = fc;
            indexGeo(geo);
            applyCountsToGeo();

            map.addSource('prov', { type: 'geojson', data: geo });
            map.addSource('city3d', { type: 'geojson', data: { type: 'FeatureCollection', features: [] } });

            var fade = ['interpolate', ['linear'], ['zoom'], 3, 0.97, 8.8, 0.97, 10.8, 0];

            map.addLayer({
              id: 'prov-3d', type: 'fill-extrusion', source: 'prov',
              paint: {
                'fill-extrusion-height': heightExpr(state),
                'fill-extrusion-color': colorExpr(state),
                'fill-extrusion-base': 0,
                'fill-extrusion-opacity': fade,
                'fill-extrusion-vertical-gradient': true
              }
            });

            map.addLayer({
              id: 'prov-hover', type: 'fill-extrusion', source: 'prov',
              filter: ['==', ['get', 'name'], '__none__'],
              paint: {
                'fill-extrusion-height': ['+', heightExpr(state), 2500],
                'fill-extrusion-color': '#0b6fa8',
                'fill-extrusion-base': 0,
                'fill-extrusion-opacity': fade
              }
            });

            map.addLayer({
              id: 'prov-line', type: 'line', source: 'prov',
              paint: {
                'line-color': '#ffffff',
                'line-width': 0.8,
                'line-opacity': ['interpolate', ['linear'], ['zoom'], 3, 0.7, 8.8, 0.7, 10.8, 0]
              }
            });

            map.addLayer({
              id: 'city-3d', type: 'fill-extrusion', source: 'city3d',
              paint: {
                'fill-extrusion-height': ['+', 9000, ['*', 7000, ['min', ['get', 'n'], 8]]],
                'fill-extrusion-color': '#065B98',
                'fill-extrusion-base': 0,
                'fill-extrusion-opacity': ['interpolate', ['linear'], ['zoom'], 3, 0.95, 9.5, 0.95, 11, 0]
              }
            });

            mapReady = true;
            bindInteractions();
            render(false);
          })
          .catch(function () { setLive(false, 'Data batas provinsi gagal dimuat.'); });
      });
    }

    function bindInteractions() {
      map.on('mousemove', function (e) {
        if (state.level === 3) return;
        var layers = state.level === 2 ? ['city-3d', 'prov-3d'] : ['prov-3d'];
        var f = map.queryRenderedFeatures(e.point, { layers: layers })[0];
        map.getCanvas().style.cursor = f ? 'pointer' : '';

        var key = null;
        if (f && f.layer.id === 'prov-3d') key = state.level === 0 ? 'i:' + f.properties.island : 'p:' + f.properties.name;
        if (key === hoverKey) return;
        hoverKey = key;

        if (!key) map.setFilter('prov-hover', ['==', ['get', 'name'], '__none__']);
        else if (key.indexOf('i:') === 0) map.setFilter('prov-hover', ['==', ['get', 'island'], key.slice(2)]);
        else map.setFilter('prov-hover', ['==', ['get', 'name'], key.slice(2)]);
      });

      map.on('mouseout', function () {
        hoverKey = null;
        map.setFilter('prov-hover', ['==', ['get', 'name'], '__none__']);
      });

      map.on('click', function (e) {
        if (state.level === 3) return;

        if (state.level === 2) {
          var col = map.queryRenderedFeatures(e.point, { layers: ['city-3d'] })[0];
          if (col) { go(3, state.island, state.province, col.properties.name); return; }
        }

        var f = map.queryRenderedFeatures(e.point, { layers: ['prov-3d'] })[0];
        if (!f) return;
        var p = f.properties;

        if (state.level === 0 || state.island !== p.island) go(1, p.island);
        else go(2, p.island, p.name);
      });
    }

    // Peta baru dibuat saat bagian ini hampir terlihat, supaya halaman tetap ringan.
    render(false);
    var section = document.getElementById('peta-lowongan');
    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (entries) {
        if (entries[0].isIntersecting) { io.disconnect(); initMap(); }
      }, { rootMargin: '500px 0px' });
      io.observe(section);
    } else {
      initMap();
    }
  })();
</script>
