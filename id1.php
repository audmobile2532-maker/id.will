<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>แผนกช่างกล | วิทยาลัยอาชีวศึกษา</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <style>
    :root{
      --bg:#0e0f14;
      --panel:#151826;
      --card:#1b1f33;
      --accent:#ff9f1a;
      --text:#e9ecf1;
      --muted:#9aa3b2;
    }
    *{ box-sizing:border-box; margin:0; padding:0; font-family: "Segoe UI", Tahoma, sans-serif; }
    body{ background: radial-gradient(1200px 600px at 10% -10%, #1c2040, transparent 40%), var(--bg); color: var(--text); line-height:1.7; }

    header{
      background: linear-gradient(135deg, #11152a, #1c2145);
      border-bottom: 1px solid rgba(255,255,255,.06);
      position: sticky; top:0; z-index: 20;
      backdrop-filter: blur(6px);
    }
    .topbar{
      max-width: 1200px; margin:auto; padding:14px 16px;
      display:grid; grid-template-columns:auto 1fr auto; gap:12px; align-items:center;
    }
    .brand{
      display:flex; gap:10px; align-items:center;
    }
    .logo{
      width:44px; height:44px; border-radius:10px;
      background: linear-gradient(135deg, #ff9f1a, #ffd166);
      display:grid; place-items:center; color:#1b1f33; font-weight:900;
      box-shadow: 0 6px 18px rgba(255,159,26,.35);
    }
    .brand h1{ font-size: clamp(16px, 2.4vw, 22px); letter-spacing:.4px; }
    .brand small{ color: var(--muted); }

    .hamburger{
      display:none; background:transparent; border:0; color:var(--text);
      font-size:26px; cursor:pointer; position:relative; z-index:9999;
      -webkit-tap-highlight-color: transparent;
    }

    nav{ max-width:1200px; margin:0 auto 8px; padding: 0 16px; }
    nav ul{ list-style:none; display:flex; gap:10px; flex-wrap:wrap; }
    nav a{
      color:var(--text); text-decoration:none; font-weight:600;
      padding:10px 12px; border-radius:10px; display:inline-block;
      background: linear-gradient(135deg, rgba(255,255,255,.06), rgba(255,255,255,.02));
      border: 1px solid rgba(255,255,255,.06);
    }
    nav a:hover{ border-color: rgba(255,159,26,.6); box-shadow: 0 0 0 1px rgba(255,159,26,.35) inset; }

    .container{ max-width:1200px; margin:22px auto; padding:0 16px; }

    .hero{
      display:grid; grid-template-columns: 1.1fr .9fr; gap:18px;
      background: linear-gradient(180deg, rgba(255,255,255,.04), rgba(255,255,255,.02));
      border: 1px solid rgba(255,255,255,.08);
      border-radius: 18px; padding:18px;
      box-shadow: 0 18px 40px rgba(0,0,0,.45);
    }
    .hero h2{ color: #ffd166; font-size: clamp(18px, 2.6vw, 26px); margin-bottom:6px; }
    .hero p{ color: #d7dcff; }
    .hero img{ width:100%; height:auto; max-height:360px; object-fit:cover; border-radius:12px; filter: contrast(1.05) saturate(1.05); }

    .cta{
      display:inline-flex; gap:8px; align-items:center;
      margin-top:12px; padding:10px 14px; border-radius:12px;
      background: linear-gradient(135deg, #ff9f1a, #ffd166);
      color:#1b1f33; text-decoration:none; font-weight:800;
      box-shadow: 0 10px 26px rgba(255,159,26,.45);
    }
    .cta.secondary{
      background: transparent; color:#ffd166; border:1px dashed rgba(255,209,102,.7);
      box-shadow:none; margin-left:8px;
    }

    section{ margin-top:32px; }
    .section-title{
      display:flex; align-items:center; gap:10px; margin-bottom:12px;
    }
    .section-title span{
      width:10px; height:10px; background: var(--accent); border-radius:3px;
      box-shadow: 0 0 0 6px rgba(255,159,26,.12);
    }
    .section-title h3{ letter-spacing:.4px; }

    .grid{
      display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap:12px;
    }
    .tile{
      background: linear-gradient(180deg, rgba(255,255,255,.06), rgba(255,255,255,.02));
      border: 1px solid rgba(255,255,255,.08);
      border-radius: 14px; padding:14px;
      box-shadow: 0 10px 24px rgba(0,0,0,.45);
    }

    footer{
      margin-top:40px; padding:18px 16px; text-align:center;
      color: var(--muted); border-top:1px solid rgba(255,255,255,.08);
      background: linear-gradient(180deg, rgba(255,255,255,.03), rgba(255,255,255,.01));
    }

    @media (max-width: 768px){
      .hamburger{ display:block; }
      nav{ display:none; }
      nav.active{ display:block; }
      nav ul{ flex-direction:column; }
      .hero{ grid-template-columns:1fr; }
    }
  </style>
</head>
<body>

<header>
  <div class="topbar">
    <div class="brand">
      <div class="logo">⚙️</div>
      <div>
        <h1>แผนกช่างกล</h1>
        <small>วิทยาลัยการอาชีพหลวงประธานราษฎร์นิกร</small>
      </div>
    </div>
    <button class="hamburger" onclick="toggleMenu()">☰</button>
  </div>

  <nav id="mainNav">
    <ul>
      <li><a href="#home">หน้าแรก</a></li>
      <li><a href="#about">เกี่ยวกับแผนก</a></li>
      <li><a href="#study">เรียนอะไรบ้าง</a></li>
      <li><a href="#course">หลักสูตร</a></li>
      <li><a href="#career">อาชีพหลังจบ</a></li>
      <li><a href="https://www.lpt.ac.th/new/รับสมัครนักเรียน-นักศึกษาใหม่-รอบโควตา-ประจำปีการศึกษา-2569" target="_blank">สมัครเรียน</a></li>
      <li><a href="https://rms.lpt.ac.th/pms_graph.php?p=&people_dep_id=202&mod=&title=%E1%BC%B9%A1%C7%D4%AA%D2%AA%E8%D2%A7%A1%C5%E2%C3%A7%A7%D2%B9" target="_blank">บุคลากรครู</a></li>
      <li><a href="https://www.lpt.ac.th/content-us" target="_blank">ติดต่อเรา</a></li>
    </ul>
  </nav>
</header>

<div class="container" id="home">
  <section class="hero">
    <div>
      <h2>สายช่างตัวจริง งานหนักก็เอาอยู่</h2>
      <p>
        เรียนงานเครื่องกล งานโลหะ งานเชื่อม และซ่อมบำรุงเครื่องจักร
        ฝึกปฏิบัติจริงในเวิร์กช็อปมาตรฐานอุตสาหกรรม
        พร้อมประสบการณ์จากสถานประกอบการจริง
      </p>
      <a class="cta" href="https://www.lpt.ac.th/new/รับสมัครนักเรียน-นักศึกษาใหม่-รอบโควตา-ประจำปีการศึกษา-2569" target="_blank">สมัครเรียน</a>
      <a class="cta secondary" href="https://www.lpt.ac.th/index.php" target="_blank">เว็บไซต์วิทยาลัย</a>
    </div>
    <img src="mechanic.jpg" alt="">
  </section>

  <section id="about">
    <div class="section-title"><span></span><h3>เกี่ยวกับแผนก</h3></div>
    <div class="tile">
      แผนกช่างกล เน้นทักษะงานเครื่องมือช่าง งานเชื่อม งานโลหะ
      การซ่อมบำรุงเครื่องจักร และความปลอดภัยในการทำงาน
    </div>
  </section>

  <section id="study">
    <div class="section-title"><span></span><h3>เรียนอะไรบ้าง</h3></div>
    <div class="grid">
      <div class="tile">🔧 งานเครื่องมือช่าง</div>
      <div class="tile">⚙️ เครื่องกล/เครื่องยนต์</div>
      <div class="tile">🔥 งานเชื่อมโลหะ</div>
      <div class="tile">🛠️ ซ่อมบำรุงเครื่องจักร</div>
    </div>
  </section>

  <section id="course">
    <div class="section-title"><span></span><h3>หลักสูตร</h3></div>
    <div class="grid">
      <div class="tile">📘 ปวช. – พื้นฐานงานช่างกล</div>
      <div class="tile">📗 ปวส. – ช่างกลอุตสาหกรรมเชิงลึก</div>
    </div>
  </section>

  <section id="career">
    <div class="section-title"><span></span><h3>อาชีพหลังจบ</h3></div>
    <div class="grid">
      <div class="tile">ช่างซ่อมบำรุงเครื่องจักร</div>
      <div class="tile">ช่างเทคนิคโรงงาน</div>
      <div class="tile">ช่างเชื่อม/ช่างกล</div>
      <div class="tile">เปิดอู่ซ่อม</div>
    </div>
  </section>
</div>

<footer>
  <p>© 2026 เว็บไซต์แนะนำแผนก วิทยาลัยการอาชีพหลวงประธานราษฎร์นิกร</p>
</footer>

<script>
  function toggleMenu(){
    const nav = document.getElementById('mainNav');
    if(!nav) return;
    nav.classList.toggle('active');
  }
</script>

</body>
</html>