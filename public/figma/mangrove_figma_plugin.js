// =====================================================================
// MANGROVE EXPLORER - FIGMA DESKTOP DESIGN GENERATOR
// 100% Presisi Sesuai Website http://127.0.0.1:8000/app/index.html
// =====================================================================

(async () => {
  figma.notify("⏳ Membangun desain 100% persis website http://127.0.0.1:8000...", { timeout: 3000 });

  // 1. Load Font
  await Promise.all([
    figma.loadFontAsync({ family: "Inter", style: "Regular" }),
    figma.loadFontAsync({ family: "Inter", style: "Medium" }),
    figma.loadFontAsync({ family: "Inter", style: "Semi Bold" }),
    figma.loadFontAsync({ family: "Inter", style: "Bold" })
  ]);

  // Color Palette
  const C = {
    forestDark: { r: 0.024, g: 0.306, b: 0.231 },   // #064E3B
    emerald: { r: 0.020, g: 0.588, b: 0.412 },      // #059669
    emeraldLight: { r: 0.824, g: 0.949, b: 0.898 }, // #D1FAE5
    darkSlate: { r: 0.067, g: 0.094, b: 0.153 },    // #111827
    darkSurface: { r: 0.118, g: 0.161, b: 0.231 },  // #1F2937
    white: { r: 1, g: 1, b: 1 },
    gray50: { r: 0.976, g: 0.980, b: 0.984 },       // #F9FAFB
    gray100: { r: 0.949, g: 0.957, b: 0.969 },      // #F3F4F6
    gray200: { r: 0.898, g: 0.910, b: 0.925 },      // #E5E7EB
    gray400: { r: 0.612, g: 0.639, b: 0.686 },      // #9CA3AF
    gray500: { r: 0.420, g: 0.447, b: 0.502 },      // #6B7280
    gray800: { r: 0.122, g: 0.161, b: 0.216 },      // #1F2937
    red: { r: 0.937, g: 0.267, b: 0.267 },          // #EF4444
    redDark: { r: 0.722, g: 0.110, b: 0.110 }       // #B91C1C
  };

  function rgb(c, a = 1) {
    return [{ type: 'SOLID', color: { r: c.r, g: c.g, b: c.b }, opacity: a }];
  }

  function createText(chars, size = 14, style = "Regular", color = C.gray800, align = "LEFT") {
    const t = figma.createText();
    t.fontName = { family: "Inter", style: style };
    t.characters = chars;
    t.fontSize = size;
    t.fills = rgb(color);
    t.textAlignHorizontal = align;
    return t;
  }

  function createFrame(name, w, h, bg = C.white, radius = 0) {
    const f = figma.createFrame();
    f.name = name;
    f.resize(w, h);
    f.fills = rgb(bg);
    f.cornerRadius = radius;
    f.clipsContent = true;
    figma.currentPage.appendChild(f);
    return f;
  }

  function drawBrowserHeader(frame, url = "http://127.0.0.1:8000/app/index.html", title = "Mangrove Explorer - Wisata Alam") {
    const topBar = figma.createFrame();
    topBar.resize(1440, 42);
    topBar.fills = rgb(C.gray100);
    topBar.strokes = rgb(C.gray200);
    topBar.strokeWeight = 1;
    topBar.layoutMode = "HORIZONTAL";
    topBar.counterAxisAlignItems = "CENTER";
    topBar.paddingLeft = 16; topBar.paddingRight = 16; topBar.itemSpacing = 16;

    // Window control dots
    const dots = figma.createFrame();
    dots.layoutMode = "HORIZONTAL"; dots.itemSpacing = 8; dots.fills = [];
    const d1 = figma.createEllipse(); d1.resize(12, 12); d1.fills = rgb({ r: 0.94, g: 0.36, b: 0.36 });
    const d2 = figma.createEllipse(); d2.resize(12, 12); d2.fills = rgb({ r: 0.98, g: 0.76, b: 0.22 });
    const d3 = figma.createEllipse(); d3.resize(12, 12); d3.fills = rgb({ r: 0.20, g: 0.78, b: 0.35 });
    dots.appendChild(d1); dots.appendChild(d2); dots.appendChild(d3);
    topBar.appendChild(dots);

    // URL bar
    const urlBar = figma.createFrame();
    urlBar.resize(800, 28);
    urlBar.cornerRadius = 6;
    urlBar.fills = rgb(C.white);
    urlBar.strokes = rgb(C.gray200);
    urlBar.strokeWeight = 1;
    urlBar.layoutMode = "HORIZONTAL";
    urlBar.counterAxisAlignItems = "CENTER";
    urlBar.paddingLeft = 12;
    urlBar.appendChild(createText(`🔒 ${url}`, 11, "Regular", C.gray500));
    topBar.appendChild(urlBar);

    frame.appendChild(topBar);
  }

  function createBtn(label, bg = C.emerald, textCol = C.white, w = 200, h = 48, radius = 8) {
    const f = figma.createFrame();
    f.resize(w, h);
    f.cornerRadius = radius;
    f.fills = rgb(bg);
    f.layoutMode = "HORIZONTAL";
    f.primaryAxisAlignItems = "CENTER";
    f.counterAxisAlignItems = "CENTER";
    const t = createText(label, 14, "Semi Bold", textCol);
    f.appendChild(t);
    return f;
  }

  function createBadge(label, bg = C.emeraldLight, textCol = C.forestDark, radius = 12) {
    const f = figma.createFrame();
    f.cornerRadius = radius;
    f.fills = rgb(bg);
    f.layoutMode = "HORIZONTAL";
    f.paddingLeft = 10; f.paddingRight = 10; f.paddingTop = 4; f.paddingBottom = 4;
    f.primaryAxisAlignItems = "CENTER"; f.counterAxisAlignItems = "CENTER";
    f.appendChild(createText(label, 11, "Semi Bold", textCol));
    return f;
  }

  function createInput(label, placeholder, w = 320, h = 44) {
    const wrapper = figma.createFrame();
    wrapper.layoutMode = "VERTICAL";
    wrapper.itemSpacing = 6;
    wrapper.fills = [];
    wrapper.appendChild(createText(label.toUpperCase(), 11, "Semi Bold", C.gray500));
    const box = figma.createFrame();
    box.resize(w, h);
    box.cornerRadius = 6;
    box.fills = rgb(C.white);
    box.strokes = rgb(C.gray200);
    box.strokeWeight = 1;
    box.layoutMode = "HORIZONTAL";
    box.counterAxisAlignItems = "CENTER";
    box.paddingLeft = 14; box.paddingRight = 14;
    box.appendChild(createText(placeholder, 13, "Regular", C.gray400));
    wrapper.appendChild(box);
    return wrapper;
  }

  // Positioning
  let curX = 0;
  let curY = 0;
  const colSpacing = 1540;
  const rowSpacing = 1000;
  const allCreated = [];

  // =================================================================
  // 1. BERANDA WEB PENGGUNA (1440x900)
  // =================================================================
  const s1 = createFrame("01_Web_Beranda_Pengguna", 1440, 942, C.gray50);
  s1.x = curX; s1.y = curY;
  drawBrowserHeader(s1);

  const nav1 = figma.createFrame();
  nav1.resize(1440, 64);
  nav1.y = 42;
  nav1.fills = rgb(C.white);
  nav1.strokes = rgb(C.gray200);
  nav1.strokeWeight = 1;
  nav1.layoutMode = "HORIZONTAL";
  nav1.counterAxisAlignItems = "CENTER";
  nav1.paddingLeft = 48; nav1.paddingRight = 48; nav1.itemSpacing = 16;
  const logo1 = figma.createFrame(); logo1.resize(36, 36); logo1.cornerRadius = 18; logo1.fills = rgb(C.forestDark);
  nav1.appendChild(logo1);
  const brand1 = figma.createFrame(); brand1.layoutMode = "VERTICAL"; brand1.itemSpacing = 2; brand1.fills = [];
  brand1.appendChild(createText("Mangrove Explorer", 15, "Bold", C.forestDark));
  brand1.appendChild(createText("Kawasan Wisata Bengkalis", 11, "Regular", C.gray500));
  nav1.appendChild(brand1);
  const nSp1 = figma.createFrame(); nSp1.layoutGrow = 1; nSp1.fills = []; nav1.appendChild(nSp1);
  nav1.appendChild(createBadge("🌿 Ekowisata", C.emeraldLight, C.forestDark));
  s1.appendChild(nav1);

  const hero1 = figma.createFrame();
  hero1.resize(1344, 380); hero1.x = 48; hero1.y = 126; hero1.cornerRadius = 16; hero1.fills = rgb(C.forestDark);
  const heroContent = figma.createFrame();
  heroContent.resize(1344, 380); heroContent.layoutMode = "VERTICAL";
  heroContent.primaryAxisAlignItems = "CENTER"; heroContent.counterAxisAlignItems = "CENTER";
  heroContent.itemSpacing = 16; heroContent.fills = []; heroContent.paddingTop = 40;
  heroContent.appendChild(createBadge("Ekowisata & Konservasi Mangrove Bengkalis", { r: 0.05, g: 0.38, b: 0.28 }, C.emeraldLight));
  heroContent.appendChild(createText("Jelajahi Pesona Hijau &\nEdukasi Hutan Bakau", 36, "Bold", C.white, "CENTER"));
  heroContent.appendChild(createText("Navigasi pintar turn-by-turn, informasi flora-fauna interaktif, dan\npemantauan keselamatan real-time untuk pengalaman jelajah terbaik Anda.", 14, "Regular", C.emeraldLight, "CENTER"));
  const heroBtnRow = figma.createFrame();
  heroBtnRow.layoutMode = "HORIZONTAL"; heroBtnRow.itemSpacing = 16; heroBtnRow.fills = [];
  heroBtnRow.appendChild(createBtn("📷 Scan QR Masuk", C.emerald, C.white, 190, 48));
  heroBtnRow.appendChild(createBtn("📝 Registrasi Digital", C.darkSurface, C.white, 190, 48));
  heroContent.appendChild(heroBtnRow);
  hero1.appendChild(heroContent);
  s1.appendChild(hero1);

  const cardRow = figma.createFrame();
  cardRow.resize(1344, 88); cardRow.x = 48; cardRow.y = 526; cardRow.layoutMode = "HORIZONTAL"; cardRow.itemSpacing = 20; cardRow.fills = [];
  const feats = [
    { t: "GPS Realtime", d: "Panduan belokan akurat", ic: "🧭" },
    { t: "3 Pilihan Jalur", d: "Edukasi hingga pantai", ic: "🌿" },
    { t: "Mangrove AI", d: "Tanya jawab ekosistem", ic: "🤖" },
    { t: "Respons Darurat", d: "Bantuan cepat ranger", ic: "🚨" }
  ];
  for (const feat of feats) {
    const fc = figma.createFrame(); fc.resize(320, 88); fc.cornerRadius = 12; fc.fills = rgb(C.white);
    fc.strokes = rgb(C.gray200); fc.strokeWeight = 1; fc.layoutMode = "HORIZONTAL"; fc.counterAxisAlignItems = "CENTER";
    fc.paddingLeft = 20; fc.itemSpacing = 14;
    const icBox = figma.createFrame(); icBox.resize(44, 44); icBox.cornerRadius = 22; icBox.fills = rgb(C.emeraldLight);
    icBox.layoutMode = "HORIZONTAL"; icBox.primaryAxisAlignItems = "CENTER"; icBox.counterAxisAlignItems = "CENTER";
    icBox.appendChild(createText(feat.ic, 18, "Regular", C.forestDark));
    fc.appendChild(icBox);
    const txts = figma.createFrame(); txts.layoutMode = "VERTICAL"; txts.itemSpacing = 2; txts.fills = [];
    txts.appendChild(createText(feat.t, 14, "Bold", C.gray800));
    txts.appendChild(createText(feat.d, 12, "Regular", C.gray500));
    fc.appendChild(txts);
    cardRow.appendChild(fc);
  }
  s1.appendChild(cardRow);

  const ruteSec = figma.createFrame();
  ruteSec.resize(1344, 260); ruteSec.x = 48; ruteSec.y = 634; ruteSec.fills = []; ruteSec.layoutMode = "VERTICAL"; ruteSec.itemSpacing = 16;
  const ruteHdr = figma.createFrame(); ruteHdr.layoutMode = "VERTICAL"; ruteHdr.itemSpacing = 4; ruteHdr.fills = [];
  ruteHdr.appendChild(createText("JALUR EKSPLORASI", 11, "Bold", C.emerald));
  ruteHdr.appendChild(createText("Pilihan Rute Wisata Terbaik", 20, "Bold", C.gray800));
  ruteSec.appendChild(ruteHdr);
  const ruteGrid = figma.createFrame(); ruteGrid.layoutMode = "HORIZONTAL"; ruteGrid.itemSpacing = 24; ruteGrid.fills = [];
  const rutes = [
    { title: "Rute Edukasi Singkat", diff: "EASY", dist: "±500 meter", dur: "±40 menit" },
    { title: "Rute Eksplorasi", diff: "MEDIUM", dist: "±1200 meter", dur: "±90 menit" },
    { title: "Rute Riset & Flora", diff: "HARD", dist: "±2000 meter", dur: "±120 menit" }
  ];
  for (const r of rutes) {
    const rc = figma.createFrame(); rc.resize(432, 180); rc.cornerRadius = 12; rc.fills = rgb(C.white);
    rc.strokes = rgb(C.gray200); rc.strokeWeight = 1; rc.layoutMode = "VERTICAL";
    rc.paddingLeft = 20; rc.paddingRight = 20; rc.paddingTop = 16; rc.paddingBottom = 16; rc.itemSpacing = 10;
    const rowTop = figma.createFrame(); rowTop.layoutMode = "HORIZONTAL"; rowTop.fills = []; rowTop.counterAxisAlignItems = "CENTER"; rowTop.itemSpacing = 10;
    rowTop.appendChild(createBadge(r.diff, C.emeraldLight, C.forestDark));
    rowTop.appendChild(createText(r.dur, 12, "Medium", C.gray500));
    rc.appendChild(rowTop);
    rc.appendChild(createText(r.title, 16, "Bold", C.gray800));
    rc.appendChild(createText(r.dist, 13, "Semi Bold", C.emerald));
    rc.appendChild(createText("Pilih Jalur Ini →", 13, "Bold", C.forestDark));
    ruteGrid.appendChild(rc);
  }
  ruteSec.appendChild(ruteGrid);
  s1.appendChild(ruteSec);
  allCreated.push(s1);

  // =================================================================
  // 2. MODAL INFORMASI RUTE (1440x942)
  // =================================================================
  curX += colSpacing;
  const s2 = createFrame("02_Web_Modal_Informasi_Rute", 1440, 942, C.gray100);
  s2.x = curX; s2.y = curY;
  drawBrowserHeader(s2);
  const overlay2 = figma.createFrame(); overlay2.resize(1440, 900); overlay2.y = 42; overlay2.fills = rgb(C.darkSlate, 0.4); s2.appendChild(overlay2);
  const modal2 = createFrame("Modal_Rute_Detail", 680, 540, C.white, 16);
  modal2.x = (1440 - 680) / 2; modal2.y = 42 + (900 - 540) / 2; modal2.layoutMode = "VERTICAL";
  const imgBox2 = figma.createFrame(); imgBox2.resize(680, 240); imgBox2.fills = rgb(C.forestDark);
  imgBox2.layoutMode = "VERTICAL"; imgBox2.paddingLeft = 28; imgBox2.paddingBottom = 20;
  imgBox2.primaryAxisAlignItems = "MAX"; imgBox2.itemSpacing = 8;
  imgBox2.appendChild(createBadge("EASY", C.emerald, C.white));
  imgBox2.appendChild(createText("Rute Edukasi Singkat", 24, "Bold", C.white));
  modal2.appendChild(imgBox2);
  const modalBody2 = figma.createFrame(); modalBody2.resize(680, 300); modalBody2.layoutMode = "VERTICAL";
  modalBody2.paddingLeft = 32; modalBody2.paddingRight = 32; modalBody2.paddingTop = 24; modalBody2.itemSpacing = 20; modalBody2.fills = [];
  const metrics2 = figma.createFrame(); metrics2.resize(616, 68); metrics2.cornerRadius = 8; metrics2.fills = rgb(C.gray50);
  metrics2.strokes = rgb(C.gray200); metrics2.strokeWeight = 1; metrics2.layoutMode = "HORIZONTAL";
  metrics2.primaryAxisAlignItems = "SPACE_BETWEEN"; metrics2.counterAxisAlignItems = "CENTER"; metrics2.paddingLeft = 24; metrics2.paddingRight = 24;
  metrics2.appendChild(createText("Panjang Jalur:\n±500 meter", 13, "Bold", C.gray800, "CENTER"));
  metrics2.appendChild(createText("Estimasi Waktu:\n±40 menit", 13, "Bold", C.emerald, "CENTER"));
  metrics2.appendChild(createText("Tingkat Medan:\nMudah", 13, "Bold", C.gray800, "CENTER"));
  modalBody2.appendChild(metrics2);
  const descBox2 = figma.createFrame(); descBox2.layoutMode = "VERTICAL"; descBox2.itemSpacing = 6; descBox2.fills = [];
  descBox2.appendChild(createText("Deskripsi Jalur", 13, "Bold", C.gray800));
  descBox2.appendChild(createText("Jelajah santai mengenal ekosistem mangrove, cocok untuk keluarga dan anak-anak.", 13, "Regular", C.gray500));
  modalBody2.appendChild(descBox2);
  const actRow2 = figma.createFrame(); actRow2.layoutMode = "HORIZONTAL"; actRow2.itemSpacing = 16; actRow2.fills = [];
  actRow2.appendChild(createBtn("Mulai Rute Ini →", C.emerald, C.white, 480, 48));
  actRow2.appendChild(createBtn("Tutup", C.gray100, C.gray800, 120, 48));
  modalBody2.appendChild(actRow2);
  modal2.appendChild(modalBody2);
  s2.appendChild(modal2);
  allCreated.push(s2);

  // =================================================================
  // 3. FORMULIR KUNJUNGAN (SPLIT SCREEN 1440x942)
  // =================================================================
  curX += colSpacing;
  const s3 = createFrame("03_Web_Formulir_Kunjungan", 1440, 942, C.white);
  s3.x = curX; s3.y = curY;
  drawBrowserHeader(s3);
  const leftPanel = figma.createFrame(); leftPanel.resize(600, 900); leftPanel.y = 42; leftPanel.fills = rgb(C.forestDark); leftPanel.layoutMode = "VERTICAL";
  leftPanel.paddingLeft = 56; leftPanel.paddingRight = 56; leftPanel.paddingTop = 64; leftPanel.paddingBottom = 64; leftPanel.itemSpacing = 24;
  leftPanel.appendChild(createText("‹ Kembali ke Beranda", 14, "Medium", C.emeraldLight));
  leftPanel.appendChild(createBadge("PENDAFTARAN WISATAWAN", { r: 0.05, g: 0.38, b: 0.28 }, C.emeraldLight));
  leftPanel.appendChild(createText("Selamat Datang di\nKawasan Mangrove", 32, "Bold", C.white));
  leftPanel.appendChild(createText("Data kunjungan singkat ini membantu tim konservasi memantau daya dukung ekosistem dan menjaga keselamatan Anda.", 14, "Regular", C.emeraldLight));
  const leftSpacer = figma.createFrame(); leftSpacer.layoutGrow = 1; leftSpacer.fills = []; leftPanel.appendChild(leftSpacer);
  leftPanel.appendChild(createText("🛡️ Data tersimpan aman & terlindungi", 13, "Regular", C.emeraldLight));
  s3.appendChild(leftPanel);

  const rightPanel = figma.createFrame(); rightPanel.resize(840, 900); rightPanel.x = 600; rightPanel.y = 42; rightPanel.fills = rgb(C.white);
  rightPanel.layoutMode = "VERTICAL"; rightPanel.paddingLeft = 80; rightPanel.paddingRight = 100; rightPanel.paddingTop = 80; rightPanel.itemSpacing = 24;
  rightPanel.appendChild(createText("Formulir Kunjungan", 26, "Bold", C.gray800));
  rightPanel.appendChild(createText("Lengkapi data berikut sebelum masuk ke area titian kayu.", 14, "Regular", C.gray500));
  rightPanel.appendChild(createInput("Nama Lengkap", "Contoh: Rina Maharani", 660, 48));
  const row2Fields = figma.createFrame(); row2Fields.layoutMode = "HORIZONTAL"; row2Fields.itemSpacing = 20; row2Fields.fills = [];
  row2Fields.appendChild(createInput("Kota / Asal", "Dumai, Pekanbaru, dll.", 320, 48));
  row2Fields.appendChild(createInput("Instansi / Rombongan", "Keluarga, Kampus, atau Pribadi", 320, 48));
  rightPanel.appendChild(row2Fields);
  rightPanel.appendChild(createInput("Tujuan Kunjungan", "Pilih tujuan utama Anda (Rekreasi / Edukasi / Riset)", 660, 48));

  const partyWrap = figma.createFrame(); partyWrap.layoutMode = "VERTICAL"; partyWrap.itemSpacing = 6; partyWrap.fills = [];
  partyWrap.appendChild(createText("TOTAL PENGUNJUNG (TERMASUK ANDA)", 11, "Semi Bold", C.gray500));
  const partyBox = figma.createFrame(); partyBox.resize(660, 48); partyBox.cornerRadius = 6; partyBox.fills = rgb(C.white);
  partyBox.strokes = rgb(C.gray200); partyBox.strokeWeight = 1; partyBox.layoutMode = "HORIZONTAL"; partyBox.counterAxisAlignItems = "CENTER";
  partyBox.paddingLeft = 14; partyBox.paddingRight = 14;
  partyBox.appendChild(createText("1", 14, "Bold", C.gray800));
  const pSpace = figma.createFrame(); pSpace.layoutGrow = 1; pSpace.fills = []; partyBox.appendChild(pSpace);
  partyBox.appendChild(createBadge("👥 Regu / Rombongan", C.gray100, C.gray800));
  partyWrap.appendChild(partyBox);
  partyWrap.appendChild(createText("Isi 1 jika datang sendiri. Jika berombongan, masukkan total seluruh orang.", 12, "Regular", C.gray400));
  rightPanel.appendChild(partyWrap);
  rightPanel.appendChild(createBtn("Lanjutkan & Scan Gerbang →", C.emerald, C.white, 660, 52, 8));
  rightPanel.appendChild(createText("• Batalkan dan kembali ke Beranda", 13, "Regular", C.gray500, "CENTER"));
  s3.appendChild(rightPanel);
  allCreated.push(s3);

  // =================================================================
  // 4. ALERT REGISTRASI BERHASIL (1440x942)
  // =================================================================
  curX += colSpacing;
  const s4 = createFrame("04_Web_Alert_Registrasi_Berhasil", 1440, 942, C.gray100);
  s4.x = curX; s4.y = curY;
  drawBrowserHeader(s4);
  const overlay4 = figma.createFrame(); overlay4.resize(1440, 900); overlay4.y = 42; overlay4.fills = rgb(C.darkSlate, 0.5); s4.appendChild(overlay4);
  const alert4 = createFrame("Dialog_Browser_Alert", 460, 180, C.white, 12);
  alert4.x = (1440 - 460) / 2; alert4.y = 42 + (900 - 180) / 2; alert4.layoutMode = "VERTICAL";
  alert4.paddingLeft = 24; alert4.paddingRight = 24; alert4.paddingTop = 20; alert4.paddingBottom = 20; alert4.itemSpacing = 16;
  alert4.appendChild(createText("127.0.0.1:8000 says", 13, "Bold", C.gray500));
  alert4.appendChild(createText("Registrasi Berhasil! Silakan Scan QR untuk masuk.", 15, "Regular", C.gray800));
  const alertBtnRow = figma.createFrame(); alertBtnRow.layoutMode = "HORIZONTAL"; alertBtnRow.primaryAxisAlignItems = "MAX"; alertBtnRow.fills = [];
  alertBtnRow.appendChild(createBtn("OK", C.forestDark, C.white, 90, 36, 6));
  alert4.appendChild(alertBtnRow);
  s4.appendChild(alert4);
  allCreated.push(s4);

  // =================================================================
  // 5. SCAN QR GERBANG MASUK (1440x942)
  // =================================================================
  curX = 0; curY += rowSpacing;
  const s5 = createFrame("05_Web_Scan_QR_Gerbang", 1440, 942, C.darkSlate);
  s5.x = curX; s5.y = curY;
  drawBrowserHeader(s5);
  const scanNav = figma.createFrame(); scanNav.resize(1440, 60); scanNav.y = 42; scanNav.fills = []; scanNav.layoutMode = "HORIZONTAL";
  scanNav.counterAxisAlignItems = "CENTER"; scanNav.paddingLeft = 40; scanNav.paddingRight = 40;
  scanNav.appendChild(createText("✕", 18, "Bold", C.white));
  const sSpacer = figma.createFrame(); sSpacer.layoutGrow = 1; sSpacer.fills = []; scanNav.appendChild(sSpacer);
  const scanTitles = figma.createFrame(); scanTitles.layoutMode = "VERTICAL"; scanTitles.itemSpacing = 2; scanTitles.counterAxisAlignItems = "CENTER"; scanTitles.fills = [];
  scanTitles.appendChild(createText("CHECK-IN PENGUNJUNG", 11, "Semi Bold", C.emerald));
  scanTitles.appendChild(createText("Scan QR Gerbang Masuk", 14, "Bold", C.white));
  scanNav.appendChild(scanTitles);
  const sSpacer2 = figma.createFrame(); sSpacer2.layoutGrow = 1; sSpacer2.fills = []; scanNav.appendChild(sSpacer2);
  scanNav.appendChild(createText("🔄", 18, "Regular", C.white));
  s5.appendChild(scanNav);

  const reticleBox = figma.createFrame(); reticleBox.resize(480, 480); reticleBox.x = (1440 - 480) / 2; reticleBox.y = 150;
  reticleBox.cornerRadius = 24; reticleBox.fills = rgb(C.darkSurface); reticleBox.strokes = rgb(C.emerald); reticleBox.strokeWeight = 3;
  reticleBox.layoutMode = "VERTICAL"; reticleBox.primaryAxisAlignItems = "CENTER"; reticleBox.counterAxisAlignItems = "CENTER";
  reticleBox.itemSpacing = 20; reticleBox.paddingLeft = 32; reticleBox.paddingRight = 32;
  reticleBox.appendChild(createBadge("🟢 Kamera Aktif — Arahkan ke Layar Admin", C.forestDark, C.emeraldLight, 16));
  const lockBox = figma.createFrame(); lockBox.resize(140, 100); lockBox.cornerRadius = 8; lockBox.fills = rgb(C.darkSlate);
  lockBox.strokes = rgb(C.emeraldLight); lockBox.strokeWeight = 2; lockBox.layoutMode = "HORIZONTAL";
  lockBox.primaryAxisAlignItems = "CENTER"; lockBox.counterAxisAlignItems = "CENTER";
  lockBox.appendChild(createText("🔒", 32, "Regular", C.white));
  reticleBox.appendChild(lockBox);
  reticleBox.appendChild(createText("Arahkan kamera ke layar Dashboard Admin di loket gerbang untuk scan QR Code tiket masuk Anda.", 13, "Regular", C.gray400, "CENTER"));
  s5.appendChild(reticleBox);
  const btmScan = figma.createFrame(); btmScan.resize(1440, 120); btmScan.y = 690; btmScan.layoutMode = "VERTICAL";
  btmScan.primaryAxisAlignItems = "CENTER"; btmScan.counterAxisAlignItems = "CENTER"; btmScan.itemSpacing = 16; btmScan.fills = [];
  btmScan.appendChild(createBtn("📋 Input Kode Tiket Manual (dari Layar Admin)", C.darkSurface, C.white, 380, 48, 8));
  btmScan.appendChild(createText("Kembali ke Beranda", 13, "Regular", C.gray400));
  s5.appendChild(btmScan);
  allCreated.push(s5);

  // =================================================================
  // 6. PEMILIHAN RUTE KUNJUNGAN (1440x942)
  // =================================================================
  curX += colSpacing;
  const s6 = createFrame("06_Web_Pilih_Rute_Kunjungan", 1440, 942, C.gray50);
  s6.x = curX; s6.y = curY;
  drawBrowserHeader(s6);
  const rNav = figma.createFrame(); rNav.resize(1440, 60); rNav.y = 42; rNav.fills = rgb(C.white); rNav.strokes = rgb(C.gray200); rNav.strokeWeight = 1;
  rNav.layoutMode = "HORIZONTAL"; rNav.counterAxisAlignItems = "CENTER"; rNav.paddingLeft = 48; rNav.paddingRight = 48;
  rNav.appendChild(createText("Check-in Berhasil! 🎉 Langkah Terakhir: Pilih Rute Anda", 14, "Bold", C.forestDark));
  const rSpace = figma.createFrame(); rSpace.layoutGrow = 1; rSpace.fills = []; rNav.appendChild(rSpace);
  rNav.appendChild(createText("Tutup", 13, "Regular", C.gray500));
  s6.appendChild(rNav);

  const rBody = figma.createFrame(); rBody.resize(1344, 760); rBody.x = 48; rBody.y = 110; rBody.layoutMode = "VERTICAL";
  rBody.counterAxisAlignItems = "CENTER"; rBody.itemSpacing = 24; rBody.fills = [];
  rBody.appendChild(createBadge("Pilih Jalur Petualangan", C.emeraldLight, C.forestDark));
  rBody.appendChild(createText("Mau Menjelajah Jalur Mana?", 28, "Bold", C.gray800));
  rBody.appendChild(createText("Peta GPS akan memandu Anda mengikuti rute titian kayu yang Anda pilih di bawah ini.", 14, "Regular", C.gray500));
  const grid4 = figma.createFrame(); grid4.layoutMode = "HORIZONTAL"; grid4.itemSpacing = 20; grid4.fills = [];
  const cards4 = [
    { title: "Rute Edukasi Singkat", diff: "Easy", dist: "±500 meter", dur: "±40 menit", desc: "Jelajah santai mengenal ekosistem mangrove." },
    { title: "Rute Eksplorasi", diff: "Medium", dist: "±1200 meter", dur: "±90 menit", desc: "Melewati lebih banyak titik edukasi menarik." },
    { title: "Rute Riset", diff: "Hard", dist: "±2000 meter", dur: "±120 menit", desc: "Jalur terjauh untuk observasi mendalam." },
    { title: "Spot Pemancingan", diff: "Khusus", dist: "±850 meter", dur: "Fleksibel", desc: "Akses dermaga pemancingan muara laut." }
  ];
  for (const c of cards4) {
    const cardF = figma.createFrame(); cardF.resize(320, 360); cardF.cornerRadius = 14; cardF.fills = rgb(C.white);
    cardF.strokes = rgb(C.gray200); cardF.strokeWeight = 1; cardF.layoutMode = "VERTICAL"; cardF.clipsContent = true;
    const photoBox = figma.createFrame(); photoBox.resize(320, 160); photoBox.fills = rgb(C.forestDark);
    photoBox.layoutMode = "VERTICAL"; photoBox.paddingLeft = 14; photoBox.paddingTop = 14;
    photoBox.appendChild(createBadge(c.diff, C.white, C.forestDark));
    cardF.appendChild(photoBox);
    const cBody = figma.createFrame(); cBody.layoutMode = "VERTICAL"; cBody.paddingLeft = 18; cBody.paddingRight = 18; cBody.paddingTop = 16;
    cBody.itemSpacing = 8; cBody.fills = [];
    cBody.appendChild(createText(c.title, 16, "Bold", C.gray800));
    cBody.appendChild(createText(c.desc, 12, "Regular", C.gray500));
    cBody.appendChild(createText(`${c.dist}  •  ${c.dur}`, 12, "Semi Bold", C.emerald));
    const spC = figma.createFrame(); spC.resize(10, 10); spC.fills = []; cBody.appendChild(spC);
    cBody.appendChild(createText("Pilih Jalur →", 13, "Bold", C.forestDark));
    cardF.appendChild(cBody);
    grid4.appendChild(cardF);
  }
  rBody.appendChild(grid4);
  rBody.appendChild(createBtn("🧭 Mulai Navigasi Sekarang →", C.emerald, C.white, 320, 52, 26));
  s6.appendChild(rBody);
  allCreated.push(s6);

  // =================================================================
  // 7. PETA NAVIGASI AKTIF (SATELLITE 1440x942)
  // =================================================================
  curX += colSpacing;
  const s7 = createFrame("07_Web_Peta_Navigasi_Aktif", 1440, 942, { r: 0.08, g: 0.15, b: 0.12 });
  s7.x = curX; s7.y = curY;
  drawBrowserHeader(s7);
  const turnHud = figma.createFrame(); turnHud.resize(280, 52); turnHud.x = (1440 - 280) / 2; turnHud.y = 66;
  turnHud.cornerRadius = 26; turnHud.fills = rgb(C.forestDark); turnHud.layoutMode = "HORIZONTAL";
  turnHud.primaryAxisAlignItems = "CENTER"; turnHud.counterAxisAlignItems = "CENTER"; turnHud.itemSpacing = 12;
  turnHud.appendChild(createText("←", 20, "Bold", C.white));
  const turnTxt = figma.createFrame(); turnTxt.layoutMode = "VERTICAL"; turnTxt.itemSpacing = 2; turnTxt.fills = [];
  turnTxt.appendChild(createText("9 meter", 15, "Bold", C.white));
  turnTxt.appendChild(createText("Belok Kiri", 11, "Regular", C.emeraldLight));
  turnHud.appendChild(turnTxt);
  s7.appendChild(turnHud);

  const fabCol = figma.createFrame(); fabCol.x = 1360; fabCol.y = 66; fabCol.layoutMode = "VERTICAL"; fabCol.itemSpacing = 12; fabCol.fills = [];
  fabCol.appendChild(createBtn("🗺️", C.forestDark, C.white, 48, 48, 24));
  fabCol.appendChild(createBtn("📷", C.emerald, C.white, 48, 48, 24));
  fabCol.appendChild(createBtn("🚨", C.red, C.white, 48, 48, 24));
  s7.appendChild(fabCol);

  const btmDock = figma.createFrame(); btmDock.resize(1392, 140); btmDock.x = 24; btmDock.y = 776;
  btmDock.cornerRadius = 20; btmDock.fills = rgb(C.white); btmDock.layoutMode = "VERTICAL";
  btmDock.paddingLeft = 32; btmDock.paddingRight = 32; btmDock.paddingTop = 16; btmDock.itemSpacing = 12;
  const dockHdr = figma.createFrame(); dockHdr.resize(1328, 24); dockHdr.layoutMode = "HORIZONTAL"; dockHdr.counterAxisAlignItems = "CENTER"; dockHdr.fills = [];
  dockHdr.appendChild(createText("SESI NAVIGASI AKTIF", 11, "Bold", C.forestDark));
  dockHdr.appendChild(createText("  •  0.2 km  ⏱️ 3 mnt", 12, "Semi Bold", C.gray500));
  const dockSp = figma.createFrame(); dockSp.layoutGrow = 1; dockSp.fills = []; dockHdr.appendChild(dockSp);
  dockHdr.appendChild(createText("🟢 GPS Terhubung", 12, "Semi Bold", C.emerald));
  btmDock.appendChild(dockHdr);
  const dockBtns = figma.createFrame(); dockBtns.layoutMode = "HORIZONTAL"; dockBtns.itemSpacing = 16; dockBtns.fills = [];
  dockBtns.appendChild(createBtn("📷 Scan POI", C.forestDark, C.white, 430, 48, 10));
  dockBtns.appendChild(createBtn("🤖 Tanya AI", C.darkSurface, C.white, 430, 48, 10));
  dockBtns.appendChild(createBtn("🚨 SOS", C.red, C.white, 430, 48, 10));
  btmDock.appendChild(dockBtns);
  btmDock.appendChild(createText("☑️ Selesaikan Kunjungan (Check-out)", 12, "Medium", C.forestDark, "CENTER"));
  s7.appendChild(btmDock);
  allCreated.push(s7);

  // =================================================================
  // 8. ADMIN DASHBOARD OPERASIONAL (1440x942)
  // =================================================================
  curX += colSpacing;
  const s8 = createFrame("08_Admin_Dashboard_Operasional", 1440, 942, C.gray50);
  s8.x = curX; s8.y = curY;
  drawBrowserHeader(s8, "http://127.0.0.1:8000/admin/dashboard", "Dashboard - Mangrove Admin");
  const sb = figma.createFrame(); sb.resize(260, 900); sb.y = 42; sb.fills = rgb(C.forestDark); sb.layoutMode = "VERTICAL";
  sb.paddingLeft = 24; sb.paddingRight = 24; sb.paddingTop = 32; sb.itemSpacing = 24;
  sb.appendChild(createText("Mangrove.ID Admin", 18, "Bold", C.white));
  sb.appendChild(createBadge("Pos Loket Utama", { r: 0.05, g: 0.38, b: 0.28 }, C.emeraldLight));
  const navItems = ["📊 Ringkasan Dashboard", "🗺️ Peta Live Pengunjung", "📋 Log Buku Tamu", "📈 Statistik & Rekap", "🌿 Kelola Rute", "📍 Kelola Titik POI", "👮 Kelola Petugas / Ranger"];
  for (let i = 0; i < navItems.length; i++) {
    const item = figma.createFrame(); item.resize(212, 40); item.cornerRadius = 8;
    item.fills = i === 0 ? rgb({ r: 0.05, g: 0.38, b: 0.28 }) : [];
    item.layoutMode = "HORIZONTAL"; item.counterAxisAlignItems = "CENTER"; item.paddingLeft = 14;
    item.appendChild(createText(navItems[i], 13, i === 0 ? "Bold" : "Medium", C.white));
    sb.appendChild(item);
  }
  s8.appendChild(sb);

  const admMain = figma.createFrame(); admMain.resize(1180, 900); admMain.x = 260; admMain.y = 42; admMain.layoutMode = "VERTICAL";
  admMain.paddingLeft = 40; admMain.paddingRight = 40; admMain.paddingTop = 32; admMain.itemSpacing = 24; admMain.fills = [];
  admMain.appendChild(createText("Dashboard Ringkasan Operasional", 24, "Bold", C.gray800));

  const statsRow = figma.createFrame(); statsRow.layoutMode = "HORIZONTAL"; statsRow.itemSpacing = 20; statsRow.fills = [];
  const stats = [
    { label: "PENGUNJUNG AKTIF", val: "128 Orang", badge: "+12 vs kemarin" },
    { label: "TOTAL KUNJUNGAN HARI INI", val: "492 Orang", badge: "Kapasitas 60%" },
    { label: "PERINGATAN SOS AKTIF", val: "0 Kasus", badge: "Kondisi Aman" },
    { label: "PETUGAS SIAGA", val: "6 Personel", badge: "3 Titik Pos" }
  ];
  for (const st of stats) {
    const sc = figma.createFrame(); sc.resize(255, 110); sc.cornerRadius = 12; sc.fills = rgb(C.white);
    sc.strokes = rgb(C.gray200); sc.strokeWeight = 1; sc.layoutMode = "VERTICAL";
    sc.paddingLeft = 18; sc.paddingRight = 18; sc.paddingTop = 16; sc.itemSpacing = 8;
    sc.appendChild(createText(st.label, 11, "Bold", C.gray500));
    sc.appendChild(createText(st.val, 22, "Bold", C.forestDark));
    sc.appendChild(createText(st.badge, 11, "Semi Bold", C.emerald));
    statsRow.appendChild(sc);
  }
  admMain.appendChild(statsRow);

  const rowMiddle = figma.createFrame(); rowMiddle.layoutMode = "HORIZONTAL"; rowMiddle.itemSpacing = 24; rowMiddle.fills = [];
  const mapCard = figma.createFrame(); mapCard.resize(700, 560); mapCard.cornerRadius = 14; mapCard.fills = rgb(C.darkSlate);
  mapCard.layoutMode = "VERTICAL"; mapCard.paddingLeft = 24; mapCard.paddingRight = 24; mapCard.paddingTop = 20; mapCard.itemSpacing = 16;
  mapCard.appendChild(createText("🗺️ Pemantauan Titik GPS Wisatawan Real-time", 15, "Bold", C.white));
  mapCard.appendChild(createText("Satellite View Bengkalis Mangrove Boardwalk", 12, "Regular", C.gray400));
  rowMiddle.appendChild(mapCard);

  const qrCard = figma.createFrame(); qrCard.resize(380, 560); qrCard.cornerRadius = 14; qrCard.fills = rgb(C.white);
  qrCard.strokes = rgb(C.gray200); qrCard.strokeWeight = 1; qrCard.layoutMode = "VERTICAL";
  qrCard.paddingLeft = 24; qrCard.paddingRight = 24; qrCard.paddingTop = 24; qrCard.itemSpacing = 16;
  qrCard.appendChild(createText("QR Code Check-in Loket", 16, "Bold", C.gray800));
  qrCard.appendChild(createText("Tampilkan layar ini kepada wisatawan untuk di-scan dari ponsel mereka.", 13, "Regular", C.gray500));
  const qrBox = figma.createFrame(); qrBox.resize(332, 332); qrBox.cornerRadius = 12; qrBox.fills = rgb(C.gray100);
  qrBox.layoutMode = "HORIZONTAL"; qrBox.primaryAxisAlignItems = "CENTER"; qrBox.counterAxisAlignItems = "CENTER";
  qrBox.appendChild(createText("📸 [QR CODE GERBANG LOKET]", 14, "Bold", C.forestDark));
  qrCard.appendChild(qrBox);
  qrCard.appendChild(createBtn("Refresh QR Code", C.emerald, C.white, 332, 44, 8));
  rowMiddle.appendChild(qrCard);
  admMain.appendChild(rowMiddle);
  s8.appendChild(admMain);
  allCreated.push(s8);

  // Zoom into view
  figma.viewport.scrollAndZoomIntoView(allCreated);
  figma.notify("🎉 SELESAI! Seluruh 8 Layar Desktop 1440px + Dashboard Admin berhasil dibuat persis website!");
})();
