{{--
  Peta pulau interaktif untuk halaman /loker.
  Dipakai lewat: @include('partials.island-map')
  Variabel dari JobController: $mapData (pulau > provinsi > kota > lowongan) dan $mapTotal.
  Kunci data-island pada SVG harus sama dengan kunci di config/regions.php.
--}}
<style>
  .ism-section {
    margin-top: 44px;
    background: #ffffff;
    border: 1px solid #dfebf2;
    border-radius: 24px;
    padding: 28px;
    box-shadow: 0 10px 30px -10px rgba(25, 53, 70, 0.1);
  }

  .ism-head {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 20px;
  }

  .ism-head h3 {
    font-family: 'Lato', sans-serif;
    font-size: 24px;
    font-weight: 800;
    color: #065B98;
  }

  .ism-head p {
    font-size: 13px;
    color: #546d7a;
    margin-top: 4px;
    max-width: 560px;
    line-height: 1.55;
  }

  .ism-total {
    font-size: 13px;
    color: #546d7a;
  }

  .ism-total strong { color: #065B98; }

  .ism-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr);
    gap: 22px;
    align-items: stretch;
  }

  .ism-map-card {
    background: linear-gradient(180deg, #F2F9FC 0%, #E4F2F8 100%);
    border: 1px solid #d6e4ec;
    border-radius: 20px;
    padding: 14px 14px 10px;
    display: flex;
    flex-direction: column;
  }

  #ismSvg {
    width: 100%;
    height: auto;
    display: block;
  }

  .ism-isl { cursor: pointer; outline: none; }

  .ism-shape {
    fill: #d3e3ec;
    stroke: #d3e3ec;
    stroke-width: 6;
    stroke-linejoin: round;
    transition: fill .2s, stroke .2s;
  }

  .ism-isl.has-jobs .ism-shape { fill: #7fd3e3; stroke: #7fd3e3; }
  .ism-isl:hover .ism-shape,
  .ism-isl:focus-visible .ism-shape { fill: #0DB8D3; stroke: #0DB8D3; }
  .ism-isl.is-active .ism-shape { fill: #065B98; stroke: #065B98; }

  .ism-isl:focus-visible .ism-shape {
    stroke: #193546;
    stroke-width: 4;
  }

  .ism-label {
    font-family: 'Lato', sans-serif;
    font-weight: 900;
    font-size: 15px;
    fill: #193546;
    text-anchor: middle;
    paint-order: stroke;
    stroke: #ffffff;
    stroke-width: 4px;
    stroke-linejoin: round;
    pointer-events: none;
  }

  .ism-label .ism-count {
    font-family: 'Poppins', sans-serif;
    font-weight: 600;
    font-size: 12px;
    fill: #065B98;
  }

  .ism-legend {
    display: flex;
    flex-wrap: wrap;
    gap: 6px 16px;
    padding: 6px 6px 2px;
    font-size: 11.5px;
    color: #546d7a;
  }

  .ism-legend span { display: inline-flex; align-items: center; gap: 6px; }

  .ism-legend i {
    width: 12px;
    height: 12px;
    border-radius: 4px;
    display: inline-block;
  }

  .ism-panel {
    background: #ffffff;
    border: 1px solid #d6e4ec;
    border-radius: 20px;
    padding: 18px;
    display: flex;
    flex-direction: column;
    min-width: 0;
  }

  .ism-crumbs {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 4px 6px;
    font-size: 12px;
    padding-bottom: 12px;
    border-bottom: 1px solid #e6f0f5;
  }

  .ism-crumbs button {
    border: none;
    background: #eef6fa;
    color: #065B98;
    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    font-weight: 600;
    padding: 5px 11px;
    border-radius: 999px;
    cursor: pointer;
    transition: background .2s, color .2s;
  }

  .ism-crumbs button:hover { background: #065B98; color: #ffffff; }

  .ism-crumbs .ism-current {
    font-weight: 700;
    color: #193546;
    padding: 5px 4px;
  }

  .ism-crumbs .ism-sep { color: #9ab3c1; font-size: 10px; }

  .ism-body {
    margin-top: 14px;
    flex: 1;
    max-height: 430px;
    overflow-y: auto;
    padding-right: 4px;
  }

  .ism-title {
    font-family: 'Lato', sans-serif;
    font-size: 17px;
    font-weight: 800;
    color: #193546;
  }

  .ism-hint {
    font-size: 12.5px;
    color: #546d7a;
    line-height: 1.6;
    margin-top: 4px;
  }

  .ism-list {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-top: 14px;
  }

  .ism-item {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 12px 14px;
    border: 1px solid #dfebf2;
    border-radius: 14px;
    background: #F6FAFC;
    color: #193546;
    font-family: 'Poppins', sans-serif;
    font-size: 13.5px;
    font-weight: 600;
    text-align: left;
    cursor: pointer;
    transition: border-color .2s, background .2s;
  }

  .ism-item:hover,
  .ism-item:focus-visible {
    border-color: #0DB8D3;
    background: #ffffff;
    outline: none;
  }

  .ism-item .ism-pill {
    margin-left: auto;
    background: rgba(13, 184, 211, 0.16);
    color: #065B98;
    font-size: 11.5px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 999px;
    white-space: nowrap;
  }

  .ism-item i.fa-chevron-right { font-size: 10px; color: #6b8492; }

  .ism-empty {
    margin-top: 14px;
    padding: 18px;
    border: 1px dashed #b9d4e6;
    border-radius: 14px;
    font-size: 12.5px;
    color: #546d7a;
    line-height: 1.6;
  }

  .ism-job {
    border: 1px solid #dfebf2;
    border-radius: 16px;
    padding: 14px 16px;
    background: #ffffff;
  }

  .ism-job + .ism-job { margin-top: 10px; }

  .ism-job-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
  }

  .ism-job-title {
    font-family: 'Lato', sans-serif;
    font-size: 15px;
    font-weight: 800;
    color: #193546;
    line-height: 1.3;
  }

  .ism-job-badge {
    flex-shrink: 0;
    background: #065B98;
    color: #ffffff;
    font-size: 10px;
    font-weight: 700;
    padding: 3px 9px;
    border-radius: 999px;
  }

  .ism-job-company {
    font-size: 12px;
    font-weight: 600;
    color: #6b8492;
    margin-top: 4px;
  }

  .ism-job-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 10px;
    font-size: 11px;
    color: #546d7a;
  }

  .ism-job-meta span {
    background: #eef6fa;
    padding: 4px 8px;
    border-radius: 6px;
  }

  .ism-job-address {
    margin-top: 10px;
    font-size: 11.5px;
    color: #546d7a;
    line-height: 1.5;
  }

  .ism-job-address i { color: #0DB8D3; margin-right: 6px; }

  .ism-job-foot {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-top: 12px;
    padding-top: 12px;
    border-top: 1px solid #e6f0f5;
  }

  .ism-job-salary {
    font-size: 11px;
    color: #6b8492;
  }

  .ism-job-salary strong {
    display: block;
    font-size: 13px;
    color: #065B98;
  }

  .ism-apply {
    padding: 8px 16px;
    border-radius: 10px;
    font-family: 'Lato', sans-serif;
    font-size: 12px;
    font-weight: 700;
    border: 1.5px solid #065B98;
    background: transparent;
    color: #065B98;
    cursor: pointer;
    transition: background .2s, color .2s;
  }

  .ism-apply:hover:not(:disabled) { background: #065B98; color: #ffffff; }

  .ism-apply:disabled {
    opacity: .65;
    cursor: not-allowed;
    background: #eaf4f8;
    color: #546d7a;
    border-color: #cfe0ec;
  }

  @media (max-width: 992px) {
    .ism-section { padding: 18px; border-radius: 20px; }
    .ism-grid { grid-template-columns: minmax(0, 1fr); }
    .ism-head h3 { font-size: 21px; }
    .ism-body { max-height: none; overflow: visible; }
  }
</style>

<section class="ism-section" id="peta-pulau" aria-labelledby="ismHeading">
  <div class="ism-head">
    <div>
      <h3 id="ismHeading">Jelajahi lowongan berdasarkan pulau</h3>
      <p>Klik pulau, pilih provinsi, lalu pilih kota untuk melihat lowongan yang tersedia di sana.</p>
    </div>
    <span class="ism-total"><strong>{{ $mapTotal }}</strong> lowongan sudah tampil di peta</span>
  </div>

  <div class="ism-grid">
    <div class="ism-map-card">
      <svg id="ismSvg" viewBox="0 0 1040 420" role="group" aria-label="Peta pulau-pulau Indonesia">
        {{-- Peta skematis: bentuk pulau disederhanakan agar mudah diklik. --}}

        <g class="ism-isl" data-island="sumatera" tabindex="0" role="button" aria-label="Pulau Sumatera">
          <polygon class="ism-shape" points="6.5,28.7 54.3,37.4 80.3,67.8 119.4,98.1 169.3,124.2 195.3,128.5 208.3,169.8 238.7,211 234.4,276 221.7,278.2 208.3,258.7 158.4,232.7 130.2,193.6 104.2,161.1 80.3,117.7 54.3,87.3 21.7,65.6"/>
          <text class="ism-label" x="150" y="172"><tspan>Sumatera</tspan><tspan class="ism-count" x="150" dy="16"></tspan></text>
        </g>

        <g class="ism-isl" data-island="jawa" tabindex="0" role="button" aria-label="Pulau Jawa">
          <polygon class="ism-shape" points="221.7,297.8 238.7,280.4 282.1,286.9 336.4,297.8 379.8,299.9 421,317.3 423.2,339 368.9,332.5 314.7,319.5 260.4,313 227.9,299.9"/>
          <text class="ism-label" x="325" y="366"><tspan>Jawa</tspan><tspan class="ism-count" x="325" dy="16"></tspan></text>
        </g>

        <g class="ism-isl" data-island="kalimantan" tabindex="0" role="button" aria-label="Pulau Kalimantan">
          <polygon class="ism-shape" points="300.2,124.2 319.7,104.6 350.1,117.7 390.6,82.9 444.9,54.7 490.5,59.1 503.5,93.8 497,132.8 490.5,167.6 468.8,193.6 460.1,224 423.2,237 373.2,224 329.8,215.3 323.3,182.8 303.8,154.5"/>
          <text class="ism-label" x="400" y="148"><tspan>Kalimantan</tspan><tspan class="ism-count" x="400" dy="16"></tspan></text>
        </g>

        <g class="ism-isl" data-island="sulawesi" tabindex="0" role="button" aria-label="Pulau Sulawesi">
          <polygon class="ism-shape" points="538.2,132.8 596.8,126.3 653.2,115.5 651,126.3 607.6,141.5 564.2,141.5 583.7,167.6 616.3,169.7 609.8,187.1 572.9,187.1 579.4,211 599,215.3 612,239.2 605.4,267.4 583.7,252.2 572.9,237 562.1,221.8 551.2,243.5 553.4,271.7 531.7,269.6 529.5,232.7 518.6,208.8 533.9,169.7"/>
          <text class="ism-label" x="585" y="300"><tspan>Sulawesi</tspan><tspan class="ism-count" x="585" dy="16"></tspan></text>
        </g>

        <g class="ism-isl" data-island="balinusa" tabindex="0" role="button" aria-label="Bali dan Nusa Tenggara">
          <polygon class="ism-shape" points="427.5,328.1 449.2,325.9 449.2,339 431.8,341.2"/>
          <polygon class="ism-shape" points="455.7,330.3 470.9,330.3 470.9,343.3 457.9,345.5"/>
          <polygon class="ism-shape" points="477.4,330.3 514.3,328.1 520.8,336.8 503.5,343.3 477.4,341.2"/>
          <polygon class="ism-shape" points="538.2,332.5 575.1,330.3 612,330.3 607.6,341.2 572.9,341.2 542.5,341.2"/>
          <polygon class="ism-shape" points="523,356.4 553.4,354.2 564.2,367.2 529.5,371.5"/>
          <polygon class="ism-shape" points="618.5,369.4 651,349.8 679.2,351.9 640.2,373.7"/>
          <text class="ism-label" x="545" y="396"><tspan>Bali &amp; Nusa Tenggara</tspan><tspan class="ism-count" x="545" dy="16"></tspan></text>
        </g>

        <g class="ism-isl" data-island="maluku" tabindex="0" role="button" aria-label="Kepulauan Maluku">
          <polygon class="ism-shape" points="707.4,104.6 731.3,113.3 720.4,130.7 735.6,145.9 722.6,161.1 711.8,143.7 709.6,130.7 703.1,117.7"/>
          <polygon class="ism-shape" points="716.1,215.3 759.5,213.1 776.9,221.8 737.8,226.2 720.4,224"/>
          <polygon class="ism-shape" points="672.7,221.8 694.4,221.8 696.6,232.7 674.9,232.7"/>
          <text class="ism-label" x="735" y="262"><tspan>Maluku</tspan><tspan class="ism-count" x="735" dy="16"></tspan></text>
        </g>

        <g class="ism-isl" data-island="papua" tabindex="0" role="button" aria-label="Pulau Papua">
          <polygon class="ism-shape" points="781.2,171.9 811.6,158.9 846.3,167.6 859.3,197.9 881,224 909.2,197.9 943.9,187.1 976.5,202.3 998.2,206.6 998.2,347.7 976.5,330.3 943.9,330.3 922.3,313 907.1,263 868,241.3 839.8,230.5 809.4,215.3 820.3,202.3 789.9,182.8"/>
          <text class="ism-label" x="935" y="262"><tspan>Papua</tspan><tspan class="ism-count" x="935" dy="16"></tspan></text>
        </g>
      </svg>

      <div class="ism-legend" aria-hidden="true">
        <span><i style="background:#7fd3e3;"></i> Ada lowongan</span>
        <span><i style="background:#d3e3ec;"></i> Belum ada lowongan</span>
        <span><i style="background:#065B98;"></i> Pulau dipilih</span>
      </div>
    </div>

    <div class="ism-panel" id="ismPanel">
      <nav class="ism-crumbs" id="ismCrumbs" aria-label="Posisi pilihan peta"></nav>
      <div class="ism-body" id="ismBody" aria-live="polite" data-lenis-prevent></div>
    </div>
  </div>
</section>

<script>
  (function () {
    var DATA = @js($mapData);

    var svg = document.getElementById('ismSvg');
    var crumbsEl = document.getElementById('ismCrumbs');
    var bodyEl = document.getElementById('ismBody');
    var state = { island: null, province: null, city: null };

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

    function currentIsland() { return DATA[state.island]; }

    function currentProvince() {
      return currentIsland().provinces.find(function (p) { return p.name === state.province; });
    }

    function currentCity() {
      return currentProvince().cities.find(function (c) { return c.name === state.city; });
    }

    function go(island, province, city) {
      state.island = island || null;
      state.province = province || null;
      state.city = city || null;
      render();
    }

    function paintMap() {
      svg.querySelectorAll('.ism-isl').forEach(function (g) {
        var key = g.getAttribute('data-island');
        var info = DATA[key];
        var total = info ? info.total : 0;
        g.classList.toggle('has-jobs', total > 0);
        g.classList.toggle('is-active', state.island === key);
        g.querySelector('.ism-count').textContent = plural(total);
      });
    }

    function renderCrumbs() {
      crumbsEl.textContent = '';

      var trail = [{ label: 'Indonesia', onClick: function () { go(); } }];
      if (state.island) {
        trail.push({ label: currentIsland().label, onClick: function () { go(state.island); } });
      }
      if (state.province) {
        trail.push({ label: state.province, onClick: function () { go(state.island, state.province); } });
      }
      if (state.city) {
        trail.push({ label: state.city, onClick: null });
      }

      trail.forEach(function (step, idx) {
        if (idx > 0) crumbsEl.appendChild(el('span', 'ism-sep', '›'));
        var isLast = idx === trail.length - 1;
        if (isLast || !step.onClick) {
          crumbsEl.appendChild(el('span', 'ism-current', step.label));
        } else {
          var btn = el('button', null, step.label);
          btn.type = 'button';
          btn.addEventListener('click', step.onClick);
          crumbsEl.appendChild(btn);
        }
      });
    }

    function listItem(name, total, onClick) {
      var li = document.createElement('li');
      var btn = el('button', 'ism-item');
      btn.type = 'button';
      btn.appendChild(el('span', null, name));
      btn.appendChild(el('span', 'ism-pill', plural(total)));
      btn.appendChild(icon('fa-solid fa-chevron-right'));
      btn.addEventListener('click', onClick);
      li.appendChild(btn);
      return li;
    }

    function jobCard(job) {
      var card = el('article', 'ism-job');

      var top = el('div', 'ism-job-top');
      top.appendChild(el('h4', 'ism-job-title', job.title));
      if (job.badge) top.appendChild(el('span', 'ism-job-badge', job.badge));
      card.appendChild(top);

      card.appendChild(el('div', 'ism-job-company', job.company));

      var meta = el('div', 'ism-job-meta');
      if (job.type) meta.appendChild(el('span', null, job.type));
      card.appendChild(meta);

      if (job.address) {
        var addr = el('div', 'ism-job-address');
        addr.appendChild(icon('fa-solid fa-location-dot'));
        addr.appendChild(document.createTextNode(job.address));
        card.appendChild(addr);
      }

      var foot = el('div', 'ism-job-foot');
      var salary = el('div', 'ism-job-salary', 'Estimasi gaji pokok');
      salary.appendChild(el('strong', null, job.salary));
      foot.appendChild(salary);

      var btn = el('button', 'ism-apply', job.applied ? 'Sudah dilamar' : 'Lamar loker');
      btn.type = 'button';
      if (job.applied) {
        btn.disabled = true;
      } else {
        btn.addEventListener('click', function () {
          if (window.openApplyModal) window.openApplyModal(job.id, job.title, job.company);
        });
      }
      foot.appendChild(btn);
      card.appendChild(foot);

      return card;
    }

    function renderBody() {
      bodyEl.textContent = '';

      // Level 0: belum memilih pulau
      if (!state.island) {
        bodyEl.appendChild(el('h4', 'ism-title', 'Pilih pulau di peta'));
        bodyEl.appendChild(el('p', 'ism-hint', 'Pulau berwarna biru muda sudah punya lowongan. Setelah memilih pulau, daftar provinsi akan muncul di sini.'));

        var withJobs = Object.keys(DATA).filter(function (k) { return DATA[k].total > 0; });
        if (withJobs.length === 0) {
          bodyEl.appendChild(el('div', 'ism-empty', 'Belum ada lowongan dengan alamat wilayah. Lowongan akan muncul di peta begitu HRD menayangkannya.'));
          return;
        }

        var list = el('ul', 'ism-list');
        withJobs.forEach(function (k) {
          list.appendChild(listItem(DATA[k].label, DATA[k].total, function () { go(k); }));
        });
        bodyEl.appendChild(list);
        return;
      }

      var island = currentIsland();

      // Level 1: daftar provinsi
      if (!state.province) {
        bodyEl.appendChild(el('h4', 'ism-title', 'Provinsi di ' + island.label));
        if (island.provinces.length === 0) {
          bodyEl.appendChild(el('div', 'ism-empty', 'Belum ada lowongan di ' + island.label + '. Lowongan akan muncul di sini setelah HRD menayangkan posisi dengan alamat di pulau ini.'));
          return;
        }
        bodyEl.appendChild(el('p', 'ism-hint', 'Pilih provinsi untuk melihat kota yang punya lowongan.'));
        var provList = el('ul', 'ism-list');
        island.provinces.forEach(function (p) {
          provList.appendChild(listItem(p.name, p.total, function () { go(state.island, p.name); }));
        });
        bodyEl.appendChild(provList);
        return;
      }

      var province = currentProvince();

      // Level 2: daftar kota
      if (!state.city) {
        bodyEl.appendChild(el('h4', 'ism-title', 'Kota di ' + province.name));
        bodyEl.appendChild(el('p', 'ism-hint', 'Pilih kota untuk melihat lowongan yang tersedia.'));
        var cityList = el('ul', 'ism-list');
        province.cities.forEach(function (c) {
          cityList.appendChild(listItem(c.name, c.total, function () { go(state.island, state.province, c.name); }));
        });
        bodyEl.appendChild(cityList);
        return;
      }

      // Level 3: lowongan di kota terpilih
      var city = currentCity();
      bodyEl.appendChild(el('h4', 'ism-title', plural(city.total) + ' di ' + city.name));
      var jobsWrap = el('div');
      jobsWrap.style.marginTop = '14px';
      city.jobs.forEach(function (job) { jobsWrap.appendChild(jobCard(job)); });
      bodyEl.appendChild(jobsWrap);
    }

    function render() {
      paintMap();
      renderCrumbs();
      renderBody();
      bodyEl.scrollTop = 0;
    }

    svg.querySelectorAll('.ism-isl').forEach(function (g) {
      function pick() {
        go(g.getAttribute('data-island'));
        // Di layar kecil panel berada di bawah peta, jadi bawa ke sana.
        if (window.innerWidth <= 992) {
          document.getElementById('ismPanel').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
      }
      g.addEventListener('click', pick);
      g.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          pick();
        }
      });
    });

    render();
  })();
</script>
