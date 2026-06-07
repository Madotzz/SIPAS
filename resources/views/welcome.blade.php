<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SIPAS – Sistem Informasi Peminjaman Aset Desa</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Sora:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
  --blue: #1a56db;
  --blue-dark: #1240a8;
  --blue-light: #3b82f6;
  --blue-glow: rgba(26, 86, 219, 0.25);
  --teal: #0d9488;
  --surface: #ffffff;
  --surface-2: #f8faff;
  --border: rgba(26, 86, 219, 0.12);
  --text: #0f172a;
  --text-muted: #64748b;
  --text-light: #94a3b8;
  --shadow: 0 4px 24px rgba(26, 86, 219, 0.10);
  --shadow-lg: 0 20px 60px rgba(26, 86, 219, 0.18);
  --radius: 16px;
  --radius-sm: 10px;
}

html { scroll-behavior: smooth; }

body {
  font-family: 'Plus Jakarta Sans', sans-serif;
  background: #f8faff;
  color: var(--text);
  overflow-x: hidden;
  cursor: none;
}

/* ── Custom Cursor ── */
#cursor {
  position: fixed;
  width: 10px; height: 10px;
  background: var(--blue);
  border-radius: 50%;
  pointer-events: none;
  z-index: 9999;
  transform: translate(-50%, -50%);
  transition: width .2s, height .2s, background .2s;
  mix-blend-mode: multiply;
}
#cursor-ring {
  position: fixed;
  width: 36px; height: 36px;
  border: 2px solid var(--blue);
  border-radius: 50%;
  pointer-events: none;
  z-index: 9998;
  transform: translate(-50%, -50%);
  transition: transform .12s ease, width .3s, height .3s, opacity .3s;
  opacity: 0.5;
}
body:has(a:hover) #cursor, body:has(button:hover) #cursor,
body:has(.card-hover:hover) #cursor {
  width: 16px; height: 16px;
  background: var(--teal);
}
body:has(a:hover) #cursor-ring, body:has(button:hover) #cursor-ring,
body:has(.card-hover:hover) #cursor-ring {
  width: 52px; height: 52px;
  opacity: 0.3;
}

/* ── Background Mesh ── */
.bg-mesh {
  position: fixed;
  inset: 0;
  z-index: 0;
  background:
    radial-gradient(ellipse 80% 60% at 10% 0%, rgba(26,86,219,0.08) 0%, transparent 60%),
    radial-gradient(ellipse 60% 60% at 90% 100%, rgba(13,148,136,0.07) 0%, transparent 60%),
    radial-gradient(ellipse 50% 40% at 50% 50%, rgba(59,130,246,0.04) 0%, transparent 70%);
  pointer-events: none;
}

/* ── Navbar ── */
nav {
  position: fixed;
  top: 0; left: 0; right: 0;
  z-index: 100;
  padding: 0 5vw;
  height: 68px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  background: rgba(248, 250, 255, 0.82);
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
  border-bottom: 1px solid rgba(26, 86, 219, 0.08);
  transition: box-shadow .3s;
}
nav.scrolled { box-shadow: 0 2px 20px rgba(26,86,219,0.10); }

.nav-brand {
  display: flex;
  align-items: center;
  gap: 12px;
  text-decoration: none;
}
.nav-logo {
  width: 38px; height: 38px;
  background: linear-gradient(135deg, var(--blue), var(--blue-light));
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  box-shadow: 0 4px 12px var(--blue-glow);
  transition: transform .3s, box-shadow .3s;
}
.nav-brand:hover .nav-logo {
  transform: rotate(-8deg) scale(1.08);
  box-shadow: 0 8px 20px var(--blue-glow);
}
.nav-title {
  font-family: 'Sora', sans-serif;
  font-weight: 700;
  font-size: 16px;
  color: var(--text);
  letter-spacing: -0.02em;
}
.nav-subtitle { font-size: 11px; color: var(--text-muted); margin-top: 1px; }

.nav-links {
  display: flex;
  align-items: center;
  gap: 32px;
  list-style: none;
}
.nav-links a {
  text-decoration: none;
  font-size: 13.5px;
  font-weight: 500;
  color: var(--text-muted);
  position: relative;
  transition: color .2s;
}
.nav-links a::after {
  content: '';
  position: absolute;
  bottom: -4px; left: 0;
  width: 0; height: 2px;
  background: var(--blue);
  border-radius: 99px;
  transition: width .25s ease;
}
.nav-links a:hover { color: var(--blue); }
.nav-links a:hover::after { width: 100%; }

.btn-nav {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 9px 22px;
  background: var(--blue);
  color: #fff;
  border-radius: 10px;
  font-size: 13px;
  font-weight: 600;
  text-decoration: none;
  transition: background .2s, transform .2s, box-shadow .2s;
  box-shadow: 0 4px 14px var(--blue-glow);
}
.btn-nav:hover {
  background: var(--blue-dark);
  transform: translateY(-1px);
  box-shadow: 0 8px 20px var(--blue-glow);
}

.hamburger {
  display: none;
  flex-direction: column;
  gap: 5px;
  background: none;
  border: none;
  cursor: none;
  padding: 8px;
}
.hamburger span {
  display: block;
  width: 24px; height: 2px;
  background: var(--text);
  border-radius: 2px;
  transition: transform .3s, opacity .3s;
}

/* ── Hero ── */
.hero {
  position: relative;
  z-index: 1;
  min-height: 100vh;
  display: flex;
  align-items: center;
  padding: 68px 5vw 0;
  overflow: hidden;
}

.hero-inner {
  max-width: 1160px;
  margin: 0 auto;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 60px;
  align-items: center;
  width: 100%;
  padding: 80px 0 60px;
}

.hero-badge {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: rgba(26,86,219,0.08);
  border: 1px solid rgba(26,86,219,0.18);
  border-radius: 99px;
  padding: 6px 14px;
  font-size: 12px;
  font-weight: 600;
  color: var(--blue);
  margin-bottom: 24px;
  animation: fadeSlideUp .6s ease both;
}
.hero-badge .dot {
  width: 7px; height: 7px;
  background: var(--blue);
  border-radius: 50%;
  animation: pulse 2s infinite;
}

@keyframes pulse {
  0%, 100% { opacity: 1; transform: scale(1); }
  50% { opacity: 0.5; transform: scale(1.3); }
}

.hero-title {
  font-family: 'Sora', sans-serif;
  font-size: clamp(32px, 4.5vw, 56px);
  font-weight: 700;
  line-height: 1.12;
  letter-spacing: -0.03em;
  color: var(--text);
  animation: fadeSlideUp .6s .1s ease both;
}
.hero-title .accent {
  background: linear-gradient(135deg, var(--blue) 0%, var(--blue-light) 50%, var(--teal) 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.hero-desc {
  margin-top: 20px;
  font-size: 15.5px;
  line-height: 1.75;
  color: var(--text-muted);
  max-width: 500px;
  animation: fadeSlideUp .6s .2s ease both;
}

.hero-actions {
  display: flex;
  gap: 14px;
  margin-top: 36px;
  flex-wrap: wrap;
  animation: fadeSlideUp .6s .3s ease both;
}

.btn-primary {
  display: inline-flex;
  align-items: center;
  gap: 9px;
  padding: 14px 28px;
  background: linear-gradient(135deg, var(--blue), var(--blue-light));
  color: #fff;
  border-radius: 12px;
  font-size: 14px;
  font-weight: 700;
  text-decoration: none;
  transition: transform .25s, box-shadow .25s;
  box-shadow: 0 6px 24px var(--blue-glow);
}
.btn-primary:hover {
  transform: translateY(-3px) scale(1.02);
  box-shadow: 0 14px 36px rgba(26,86,219,0.28);
}
.btn-primary svg { transition: transform .25s; }
.btn-primary:hover svg { transform: translateX(4px); }

.btn-secondary {
  display: inline-flex;
  align-items: center;
  gap: 9px;
  padding: 14px 26px;
  background: transparent;
  color: var(--text);
  border: 1.5px solid var(--border);
  border-radius: 12px;
  font-size: 14px;
  font-weight: 600;
  text-decoration: none;
  transition: border-color .2s, background .2s, transform .2s;
}
.btn-secondary:hover {
  border-color: var(--blue);
  background: rgba(26,86,219,0.05);
  transform: translateY(-2px);
}

.hero-stats {
  display: flex;
  gap: 28px;
  margin-top: 44px;
  animation: fadeSlideUp .6s .4s ease both;
}
.hero-stat {}
.hero-stat .num {
  font-family: 'Sora', sans-serif;
  font-size: 26px;
  font-weight: 700;
  color: var(--blue);
  letter-spacing: -0.03em;
}
.hero-stat .lbl {
  font-size: 12px;
  color: var(--text-muted);
  margin-top: 2px;
}

/* ── Hero Visual ── */
.hero-visual {
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
  animation: fadeSlideRight .8s .2s ease both;
}

.mockup-card {
  background: #fff;
  border-radius: 20px;
  box-shadow: var(--shadow-lg);
  padding: 24px;
  width: 100%;
  max-width: 420px;
  border: 1px solid var(--border);
  transition: transform .4s ease, box-shadow .4s ease;
}
.mockup-card:hover {
  transform: translateY(-8px) rotate(-0.5deg);
  box-shadow: 0 32px 80px rgba(26,86,219,0.22);
}

.mockup-topbar {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 20px;
}
.mockup-dots { display: flex; gap: 6px; }
.mockup-dots span {
  width: 10px; height: 10px;
  border-radius: 50%;
}
.mockup-dots span:nth-child(1) { background: #ff5f57; }
.mockup-dots span:nth-child(2) { background: #febc2e; }
.mockup-dots span:nth-child(3) { background: #28c840; }
.mockup-title {
  font-size: 11px;
  color: var(--text-muted);
  background: var(--surface-2);
  border-radius: 6px;
  padding: 4px 12px;
  flex: 1;
  text-align: center;
  font-family: monospace;
}

.mockup-stats {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 10px;
  margin-bottom: 18px;
}
.mockup-stat {
  background: var(--surface-2);
  border-radius: 10px;
  padding: 12px;
  text-align: center;
  border: 1px solid var(--border);
  transition: transform .2s, background .2s;
}
.mockup-stat:hover {
  transform: translateY(-2px);
  background: rgba(26,86,219,0.06);
}
.mockup-stat .n {
  font-size: 20px;
  font-weight: 800;
  color: var(--blue);
  font-family: 'Sora', sans-serif;
}
.mockup-stat .l { font-size: 10px; color: var(--text-muted); margin-top: 2px; }

.mockup-list { display: flex; flex-direction: column; gap: 8px; }
.mockup-row {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 12px;
  background: var(--surface-2);
  border-radius: 10px;
  border: 1px solid transparent;
  transition: border-color .2s, transform .2s;
}
.mockup-row:hover {
  border-color: var(--border);
  transform: translateX(3px);
}
.mockup-icon {
  width: 32px; height: 32px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 15px;
  flex-shrink: 0;
}
.ic-blue { background: rgba(26,86,219,0.1); }
.ic-green { background: rgba(5,150,105,0.1); }
.ic-amber { background: rgba(245,158,11,0.1); }
.ic-red { background: rgba(239,68,68,0.1); }
.mockup-row-text { flex: 1; }
.mockup-row-label { font-size: 12px; font-weight: 600; color: var(--text); }
.mockup-row-sub { font-size: 10px; color: var(--text-muted); margin-top: 1px; }
.mockup-row-badge {
  font-size: 10px;
  font-weight: 600;
  padding: 3px 8px;
  border-radius: 6px;
}
.rb-green { background: #d1fae5; color: #065f46; }
.rb-amber { background: #fef3c7; color: #92400e; }
.rb-blue { background: #dbeafe; color: #1d4ed8; }

/* floating shapes */
.float-shape {
  position: absolute;
  border-radius: 50%;
  opacity: 0.15;
  filter: blur(40px);
  pointer-events: none;
  animation: floatAnim 6s ease-in-out infinite;
}
.fs-1 {
  width: 200px; height: 200px;
  background: var(--blue);
  top: -60px; right: -60px;
  animation-delay: 0s;
}
.fs-2 {
  width: 140px; height: 140px;
  background: var(--teal);
  bottom: -40px; left: -40px;
  animation-delay: -3s;
}

@keyframes floatAnim {
  0%, 100% { transform: translateY(0) scale(1); }
  50% { transform: translateY(-20px) scale(1.05); }
}

/* ── Section Common ── */
section {
  position: relative;
  z-index: 1;
}

.section-inner {
  max-width: 1160px;
  margin: 0 auto;
  padding: 0 5vw;
}

.section-tag {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 12px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.1em;
  color: var(--blue);
  margin-bottom: 14px;
}

.section-title {
  font-family: 'Sora', sans-serif;
  font-size: clamp(26px, 3vw, 38px);
  font-weight: 700;
  letter-spacing: -0.03em;
  color: var(--text);
  line-height: 1.2;
}

.section-desc {
  font-size: 15px;
  color: var(--text-muted);
  line-height: 1.7;
  max-width: 540px;
  margin-top: 12px;
}

/* ── Fitur Section ── */
.fitur {
  padding: 90px 0;
  background: #fff;
}

.fitur-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
  margin-top: 48px;
}

.fitur-card {
  background: var(--surface-2);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 28px;
  transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease, background .3s ease;
  cursor: none;
  position: relative;
  overflow: hidden;
}
.fitur-card::before {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, rgba(26,86,219,0.06) 0%, transparent 70%);
  opacity: 0;
  transition: opacity .3s;
  border-radius: inherit;
}
.fitur-card:hover {
  transform: translateY(-6px);
  box-shadow: var(--shadow-lg);
  border-color: rgba(26,86,219,0.25);
  background: #fff;
}
.fitur-card:hover::before { opacity: 1; }

.fitur-icon {
  width: 48px; height: 48px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 22px;
  margin-bottom: 18px;
  transition: transform .3s;
}
.fitur-card:hover .fitur-icon { transform: scale(1.12) rotate(-5deg); }
.fi-1 { background: rgba(26,86,219,0.1); }
.fi-2 { background: rgba(5,150,105,0.1); }
.fi-3 { background: rgba(245,158,11,0.1); }
.fi-4 { background: rgba(139,92,246,0.1); }
.fi-5 { background: rgba(239,68,68,0.1); }
.fi-6 { background: rgba(14,165,233,0.1); }

.fitur-card h3 {
  font-size: 15px;
  font-weight: 700;
  color: var(--text);
  margin-bottom: 8px;
}
.fitur-card p {
  font-size: 13px;
  color: var(--text-muted);
  line-height: 1.65;
}

/* ── Role Section ── */
.role-section {
  padding: 90px 0;
  background: var(--surface-2);
}

.role-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
  margin-top: 48px;
}

.role-card {
  background: #fff;
  border-radius: var(--radius);
  padding: 32px;
  border: 1px solid var(--border);
  transition: transform .3s, box-shadow .3s, border-color .3s;
  cursor: none;
  position: relative;
  overflow: hidden;
}
.role-card:hover {
  transform: translateY(-8px);
  box-shadow: var(--shadow-lg);
  border-color: var(--blue);
}
.role-card.featured {
  background: linear-gradient(135deg, var(--blue) 0%, #2563eb 100%);
  border-color: transparent;
  color: #fff;
}
.role-card.featured:hover { box-shadow: 0 20px 60px rgba(26,86,219,0.35); }

.role-badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 11px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.08em;
  padding: 5px 12px;
  border-radius: 99px;
  margin-bottom: 20px;
}
.rb-admin { background: rgba(26,86,219,0.1); color: var(--blue); }
.rb-pengelola { background: #fff; color: var(--blue); }
.rb-peminjam { background: rgba(13,148,136,0.1); color: var(--teal); }

.role-card.featured .role-badge {
  background: rgba(255,255,255,0.2);
  color: #fff;
}

.role-card h3 {
  font-size: 20px;
  font-weight: 700;
  color: var(--text);
  margin-bottom: 10px;
  font-family: 'Sora', sans-serif;
}
.role-card.featured h3 { color: #fff; }

.role-card .role-desc {
  font-size: 13px;
  color: var(--text-muted);
  line-height: 1.65;
  margin-bottom: 22px;
}
.role-card.featured .role-desc { color: rgba(255,255,255,0.8); }

.role-perks { list-style: none; display: flex; flex-direction: column; gap: 8px; }
.role-perks li {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 13px;
  color: var(--text-muted);
}
.role-card.featured .role-perks li { color: rgba(255,255,255,0.9); }
.role-perks li::before {
  content: '✓';
  width: 18px; height: 18px;
  background: rgba(26,86,219,0.1);
  color: var(--blue);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 10px;
  font-weight: 800;
  flex-shrink: 0;
}
.role-card.featured .role-perks li::before {
  background: rgba(255,255,255,0.2);
  color: #fff;
}

/* ── CTA Section ── */
.cta-section {
  padding: 90px 0;
  background: #fff;
}

.cta-box {
  max-width: 760px;
  margin: 0 auto;
  text-align: center;
  background: linear-gradient(135deg, var(--blue) 0%, #3b82f6 50%, var(--teal) 100%);
  border-radius: 24px;
  padding: 60px 48px;
  position: relative;
  overflow: hidden;
}
.cta-box::before {
  content: '';
  position: absolute;
  inset: 0;
  background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
}
.cta-box h2 {
  font-family: 'Sora', sans-serif;
  font-size: clamp(24px, 3vw, 36px);
  font-weight: 700;
  color: #fff;
  line-height: 1.2;
  letter-spacing: -0.02em;
  margin-bottom: 16px;
  position: relative;
}
.cta-box p {
  color: rgba(255,255,255,0.8);
  font-size: 15px;
  line-height: 1.7;
  margin-bottom: 36px;
  position: relative;
}
.cta-box .btn-white {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 15px 32px;
  background: #fff;
  color: var(--blue);
  border-radius: 12px;
  font-size: 14px;
  font-weight: 700;
  text-decoration: none;
  transition: transform .25s, box-shadow .25s;
  box-shadow: 0 8px 28px rgba(0,0,0,0.2);
  position: relative;
}
.cta-box .btn-white:hover {
  transform: translateY(-3px);
  box-shadow: 0 14px 40px rgba(0,0,0,0.25);
}

/* ── Footer ── */
footer {
  background: #0f172a;
  color: rgba(255,255,255,0.6);
  padding: 40px 5vw;
  text-align: center;
  position: relative;
  z-index: 1;
}
footer .footer-brand {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  margin-bottom: 14px;
}
footer .footer-logo {
  width: 32px; height: 32px;
  background: linear-gradient(135deg, var(--blue), var(--blue-light));
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 15px;
}
footer .footer-name {
  font-family: 'Sora', sans-serif;
  font-weight: 700;
  color: #fff;
  font-size: 15px;
}
footer p { font-size: 12px; }

/* ── Animations ── */
@keyframes fadeSlideUp {
  from { opacity: 0; transform: translateY(24px); }
  to { opacity: 1; transform: translateY(0); }
}
@keyframes fadeSlideRight {
  from { opacity: 0; transform: translateX(40px); }
  to { opacity: 1; transform: translateX(0); }
}

.reveal {
  opacity: 0;
  transform: translateY(30px);
  transition: opacity .6s ease, transform .6s ease;
}
.reveal.visible {
  opacity: 1;
  transform: translateY(0);
}

/* ── Responsive ── */
@media (max-width: 900px) {
  .fitur-grid, .role-grid { grid-template-columns: 1fr 1fr; }
  .hero-inner { grid-template-columns: 1fr; gap: 40px; padding: 60px 0 40px; }
  .hero-visual { display: none; }
  .nav-links { display: none; }
  .hamburger { display: flex; }
}
@media (max-width: 600px) {
  .fitur-grid, .role-grid { grid-template-columns: 1fr; }
  .hero-actions { flex-direction: column; }
  .hero-stats { gap: 20px; }
  .cta-box { padding: 40px 24px; }
  #cursor, #cursor-ring { display: none; }
  body { cursor: auto; }
}

/* Mobile menu */
.mobile-menu {
  display: none;
  position: fixed;
  top: 68px; left: 0; right: 0;
  background: rgba(248, 250, 255, 0.97);
  backdrop-filter: blur(20px);
  padding: 20px 5vw 28px;
  border-bottom: 1px solid var(--border);
  z-index: 99;
  flex-direction: column;
  gap: 4px;
}
.mobile-menu.open { display: flex; }
.mobile-menu a {
  display: block;
  padding: 12px 16px;
  border-radius: 10px;
  font-size: 14px;
  font-weight: 500;
  color: var(--text);
  text-decoration: none;
  transition: background .2s;
}
.mobile-menu a:hover { background: rgba(26,86,219,0.06); color: var(--blue); }
.mobile-menu .btn-primary { margin-top: 8px; justify-content: center; }
</style>
</head>
<body>

<div id="cursor"></div>
<div id="cursor-ring"></div>
<div class="bg-mesh"></div>

<!-- NAVBAR -->
<nav id="navbar">
  <a href="/" class="nav-brand">
    <div class="nav-logo">🏛️</div>
    <div>
      <div class="nav-title">SIPAS</div>
      <div class="nav-subtitle">Sistem Peminjaman Aset Desa</div>
    </div>
  </a>

  <ul class="nav-links">
    <li><a href="#fitur">Fitur</a></li>
    <li><a href="#role">Pengguna</a></li>
    <li><a href="#tentang">Tentang</a></li>
  </ul>

  <div style="display:flex;align-items:center;gap:12px">
    @auth
      <a href="{{ route('dashboard') }}" class="btn-nav">
        Dashboard
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
      </a>
    @else
      <a href="{{ route('login') }}" class="btn-nav">
        Masuk
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg>
      </a>
    @endauth

    <button class="hamburger" id="menuBtn" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>

<div class="mobile-menu" id="mobileMenu">
  <a href="#fitur">Fitur</a>
  <a href="#role">Pengguna</a>
  <a href="#tentang">Tentang</a>
  @auth
    <a href="{{ route('dashboard') }}" class="btn-primary" style="text-align:center">Dashboard</a>
  @else
    <a href="{{ route('login') }}" class="btn-primary" style="text-align:center">Masuk ke Sistem</a>
  @endauth
</div>

<!-- HERO -->
<section class="hero">
  <div class="hero-inner">
    <div class="hero-content">
      {{-- <div class="hero-badge">
        <span class="dot"></span>
        Sistem Peminjaman Aset Desa
      </div> --}}

      <h1 class="hero-title">
        Kelola Aset Desa<br>
        dengan <span class="accent">Lebih Cerdas</span>
      </h1>

      <p class="hero-desc">
        SIPAS memudahkan pencatatan, peminjaman, dan pengembalian aset desa secara digital — transparan, efisien, dan mudah digunakan oleh seluruh perangkat desa.
      </p>

      <div class="hero-actions">
        @auth
          <a href="{{ route('dashboard') }}" class="btn-primary">
            Buka Dashboard
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
        @else
          <a href="{{ route('login') }}" class="btn-primary">
            Mulai Sekarang
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
          <a href="#fitur" class="btn-secondary">
            Lihat Fitur
          </a>
        @endauth
      </div>

      <div class="hero-stats">
        <div class="hero-stat">
          <div class="num">6+</div>
          <div class="lbl">Jenis Aset</div>
        </div>
        <div class="hero-stat">
          <div class="num">3</div>
          <div class="lbl">Level Akses</div>
        </div>
        <div class="hero-stat">
          <div class="num">100%</div>
          <div class="lbl">Berbasis Web</div>
        </div>
      </div>
    </div>

    <div class="hero-visual">
      <div class="float-shape fs-1"></div>
      <div class="float-shape fs-2"></div>
      <div class="mockup-card card-hover">
        <div class="mockup-topbar">
          <div class="mockup-dots">
            <span></span><span></span><span></span>
          </div>
          <div class="mockup-title">sipas.desa.id/dashboard</div>
        </div>

        <div class="mockup-stats">
          <div class="mockup-stat">
            <div class="n">24</div>
            <div class="l">Total Aset</div>
          </div>
          <div class="mockup-stat">
            <div class="n" style="color:#059669">5</div>
            <div class="l">Dipinjam</div>
          </div>
          <div class="mockup-stat">
            <div class="n" style="color:#d97706">2</div>
            <div class="l">Pending</div>
          </div>
        </div>

        <div class="mockup-list">
          <div class="mockup-row">
            <div class="mockup-icon ic-blue">🏘️</div>
            <div class="mockup-row-text">
              <div class="mockup-row-label">Balai Desa Utama</div>
              <div class="mockup-row-sub">Gedung · Tersedia</div>
            </div>
            <span class="mockup-row-badge rb-green">Tersedia</span>
          </div>
          <div class="mockup-row">
            <div class="mockup-icon ic-amber">🔊</div>
            <div class="mockup-row-text">
              <div class="mockup-row-label">Sound System Portable</div>
              <div class="mockup-row-sub">Elektronik · Dipinjam</div>
            </div>
            <span class="mockup-row-badge rb-amber">Dipinjam</span>
          </div>
          <div class="mockup-row">
            <div class="mockup-icon ic-blue">🚜</div>
            <div class="mockup-row-text">
              <div class="mockup-row-label">Traktor Tangan</div>
              <div class="mockup-row-sub">Alat Berat · Tersedia</div>
            </div>
            <span class="mockup-row-badge rb-blue">Tersedia</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FITUR -->
<section class="fitur" id="fitur">
  <div class="section-inner">
    <div class="reveal">
      <div class="section-tag">✦ Fitur Utama</div>
      <h2 class="section-title">Semua yang Dibutuhkan<br>Pengelola Desa</h2>
      <p class="section-desc">Dari pencatatan aset hingga laporan cetak — semua tersedia dalam satu sistem yang mudah digunakan.</p>
    </div>

    <div class="fitur-grid">
      <div class="fitur-card card-hover reveal" style="transition-delay:.1s">
        <div class="fitur-icon fi-1">📦</div>
        <h3>Manajemen Aset</h3>
        <p>Catat, kelola, dan pantau kondisi seluruh aset desa. Dilengkapi dengan kategori, foto, dan riwayat lengkap.</p>
      </div>
      <div class="fitur-card card-hover reveal" style="transition-delay:.15s">
        <div class="fitur-icon fi-2">📋</div>
        <h3>Pencatatan Peminjaman</h3>
        <p>Proses peminjaman aset dengan alur yang jelas — dari pengajuan, persetujuan, hingga pengembalian.</p>
      </div>
      <div class="fitur-card card-hover reveal" style="transition-delay:.2s">
        <div class="fitur-icon fi-3">⏱️</div>
        <h3>Kalkulasi Denda Otomatis</h3>
        <p>Sistem menghitung denda keterlambatan secara otomatis berdasarkan tarif yang dikonfigurasi admin.</p>
      </div>
      <div class="fitur-card card-hover reveal" style="transition-delay:.25s">
        <div class="fitur-icon fi-4">📊</div>
        <h3>Dashboard Analitik</h3>
        <p>Pantau statistik peminjaman, kondisi aset, dan tren penggunaan lewat dashboard yang informatif.</p>
      </div>
      <div class="fitur-card card-hover reveal" style="transition-delay:.3s">
        <div class="fitur-icon fi-5">🖨️</div>
        <h3>Laporan & Cetak</h3>
        <p>Generate laporan aset dan peminjaman berdasarkan periode, lalu cetak langsung dari browser.</p>
      </div>
      <div class="fitur-card card-hover reveal" style="transition-delay:.35s">
        <div class="fitur-icon fi-6">🔐</div>
        <h3>Kontrol Akses Berbasis Role</h3>
        <p>Tiga level akses: Admin, Pengelola, dan Peminjam — setiap role melihat fitur yang relevan saja.</p>
      </div>
    </div>
  </div>
</section>

<!-- ROLE -->
<section class="role-section" id="role">
  <div class="section-inner">
    <div class="reveal">
      <div class="section-tag">✦ Pengguna Sistem</div>
      <h2 class="section-title">Dirancang untuk<br>Semua Peran Desa</h2>
      <p class="section-desc">Setiap pengguna mendapat tampilan dan akses yang sesuai dengan tanggung jawabnya.</p>
    </div>

    <div class="role-grid" style="margin-top:48px">
      <div class="role-card card-hover reveal" style="transition-delay:.1s">
        <div class="role-badge rb-admin">👑 Admin</div>
        <h3>Administrator</h3>
        <p class="role-desc">Kontrol penuh atas seluruh sistem — kelola pengguna, aset, dan konfigurasi sistem.</p>
        <ul class="role-perks">
          <li>Kelola semua pengguna & role</li>
          <li>Konfigurasi denda & pengaturan</li>
          <li>Akses semua laporan & data</li>
          <li>CRUD penuh semua data</li>
        </ul>
      </div>

      <div class="role-card featured card-hover reveal" style="transition-delay:.15s">
        <div class="role-badge rb-pengelola">🏛️ Pengelola</div>
        <h3>Pengelola Aset</h3>
        <p class="role-desc">Mengelola operasional peminjaman sehari-hari — dari catat peminjaman hingga proses pengembalian.</p>
        <ul class="role-perks">
          <li>Catat & kelola peminjaman</li>
          <li>Proses pengembalian & denda</li>
          <li>CRUD aset & kategori</li>
          <li>Cetak laporan operasional</li>
        </ul>
      </div>

      <div class="role-card card-hover reveal" style="transition-delay:.2s">
        <div class="role-badge rb-peminjam">👤 Peminjam</div>
        <h3>Peminjam Aset</h3>
        <p class="role-desc">Warga atau petugas yang meminjam aset desa — dapat memantau status peminjaman sendiri.</p>
        <ul class="role-perks">
          <li>Lihat daftar aset tersedia</li>
          <li>Pantau status peminjaman</li>
          <li>Riwayat peminjaman pribadi</li>
          <li>Notifikasi jatuh tempo</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section" id="tentang">
  <div class="section-inner">
    <div class="cta-box reveal">
      <h2>Siap Digitalisasi<br>Aset Desa Anda?</h2>
      <p>Mulai gunakan SIPAS sekarang — gratis, open-source, dan mudah dipasang di server desa Anda.</p>
      @auth
        <a href="{{ route('dashboard') }}" class="btn-white">
          Buka Dashboard
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
      @else
        <a href="{{ route('login') }}" class="btn-white">
          Masuk ke Sistem
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg>
        </a>
      @endauth
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="footer-brand">
    <div class="footer-logo">🏛️</div>
    <span class="footer-name">SIPAS</span>
  </div>
  <p>Sistem Informasi Peminjaman Aset Desa · Laravel · {{ date('Y') }}</p>
  <p style="margin-top:6px;font-size:11px">Dibuat untuk kemajuan administrasi desa Indonesia</p>
</footer>

<script>
// Custom cursor
const cursor = document.getElementById('cursor');
const ring = document.getElementById('cursor-ring');
let mouseX = 0, mouseY = 0, ringX = 0, ringY = 0;
document.addEventListener('mousemove', e => {
  mouseX = e.clientX; mouseY = e.clientY;
  cursor.style.left = mouseX + 'px';
  cursor.style.top = mouseY + 'px';
});
function animateRing() {
  ringX += (mouseX - ringX) * 0.12;
  ringY += (mouseY - ringY) * 0.12;
  ring.style.left = ringX + 'px';
  ring.style.top = ringY + 'px';
  requestAnimationFrame(animateRing);
}
animateRing();

// Navbar scroll
const nav = document.getElementById('navbar');
window.addEventListener('scroll', () => {
  nav.classList.toggle('scrolled', window.scrollY > 20);
});

// Mobile menu
const menuBtn = document.getElementById('menuBtn');
const mobileMenu = document.getElementById('mobileMenu');
menuBtn.addEventListener('click', () => {
  mobileMenu.classList.toggle('open');
});
mobileMenu.querySelectorAll('a').forEach(a => {
  a.addEventListener('click', () => mobileMenu.classList.remove('open'));
});

// Reveal on scroll
const observer = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if (e.isIntersecting) { e.target.classList.add('visible'); }
  });
}, { threshold: 0.12 });
document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
</script>
</body>
</html>