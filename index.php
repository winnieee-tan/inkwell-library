<?php
/**
 * Inkwell Library - Submission Portal
 * Student: Winnie Tan (Student ID: A00048023)
 * Module: Web Development Assignment 2026
 */
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Inkwell Library | Two Submission Versions</title>
  <link rel="stylesheet" href="library_v2_ai_improved/style.css">
  <style>
    .portal-hero {
      background: var(--burgundy);
      color: #f7eed7;
      padding: 36px 5vw;
      border-bottom: 3px solid var(--gold);
      text-align: center;
    }
    .portal-hero h1 {
      color: #fff;
      margin: 0 0 10px;
      font-size: clamp(2rem, 4.5vw, 2.8rem);
    }
    .portal-badge {
      display: inline-block;
      background: rgba(181, 135, 61, 0.25);
      border: 1px solid var(--gold);
      padding: 6px 16px;
      border-radius: 20px;
      font-size: 0.95rem;
      margin-top: 8px;
    }
    .portal-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
      gap: 28px;
      margin: 40px auto;
      max-width: 1040px;
      padding: 0 5vw;
    }
    .portal-card {
      background: var(--notebook-bg);
      border: 1px solid var(--card-border);
      border-radius: 8px;
      padding: 28px;
      box-shadow: var(--shadow-card);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      position: relative;
    }
    .portal-card.v2 {
      border-top: 5px solid var(--burgundy);
    }
    .portal-card.v1 {
      border-top: 5px solid #5a6268;
    }
    .portal-card.doc {
      border-top: 5px solid var(--gold);
    }
    .portal-card h2 {
      margin-top: 0;
      font-size: 1.5rem;
    }
    .portal-card ul {
      padding-left: 20px;
      color: var(--ink);
      line-height: 1.6;
    }
    .portal-card .btn {
      width: 100%;
      text-align: center;
      padding: 12px;
      font-size: 1.05rem;
      margin-top: 20px;
    }
    .tag {
      display: inline-block;
      padding: 3px 10px;
      border-radius: 4px;
      font-size: 0.78rem;
      font-weight: bold;
      text-transform: uppercase;
      margin-bottom: 12px;
    }
    .tag-v1 { background: #e2e3e5; color: #383d41; }
    .tag-v2 { background: #faecef; color: var(--burgundy); border: 1px solid var(--burgundy); }
    .tag-doc { background: #fdfaf2; color: #8a6729; border: 1px solid var(--gold); }
    .demo-creds {
      background: #faf5ea;
      border: 1px dashed var(--gold);
      padding: 16px 20px;
      border-radius: 6px;
      margin: 30px auto 10px;
      max-width: 1040px;
    }
  </style>
</head>
<body>

<header class="top">
  <div class="logo">
    <svg width="28" height="28" viewBox="0 0 32 32" aria-hidden="true">
      <rect x="4" y="5" width="7" height="22" rx="1" fill="#f0d58f"/>
      <rect x="13" y="3" width="7" height="24" rx="1" fill="#e2c277"/>
      <rect x="22" y="7" width="6" height="20" rx="1" fill="#b78a2d"/>
      <rect x="3" y="27" width="26" height="2" fill="#f3e7c9"/>
    </svg>
    Inkwell Library Coursework Submission
  </div>
  <div style="color: #f7eed7; font-weight: 600;">
    Winnie Tan (A00048023)
  </div>
</header>

<div class="portal-hero">
  <h1>Inkwell Library — Academic Submission</h1>
  <p style="margin: 0; font-size: 1.15rem; color: #e8d9b8;">Web Development Assignment 2026 · Technological University Dublin</p>
  <div class="portal-badge">
    <strong>Author:</strong> Winnie Tan &nbsp;|&nbsp; <strong>Student ID:</strong> A00048023 &nbsp;|&nbsp; <strong>Deadline:</strong> 4 Dec 2026, 9:00 AM
  </div>
</div>

<main>
  <div class="portal-grid">
    <!-- Version 1 Card -->
    <div class="portal-card v1">
      <div>
        <span class="tag tag-v1">Baseline Functional Version</span>
        <h2>Version 1: Functional</h2>
        <p><strong>Code Folder:</strong> <code>library_v1_basic/</code></p>
        <p>Demonstrates 100% adherence to all functional specifications in the course brief using clean PHP, MySQL, and standard HTML tables.</p>
        <ul>
          <li><strong>Search:</strong> Partial title & author matching + category dropdown</li>
          <li><strong>Pagination:</strong> 5 items per page (search & reservations)</li>
          <li><strong>Reservation Engine:</strong> Concurrency-safe reserve & cancellation</li>
          <li><strong>Authentication:</strong> 10-digit mobile & exactly 6-character password</li>
          <li><strong>Stage 7:</strong> Simple feedback submission & response list</li>
        </ul>
      </div>
      <a class="btn" style="background: #495057;" href="/library_v1_basic/login.php">Launch Version 1 &rarr;</a>
    </div>

    <!-- Version 2 Card -->
    <div class="portal-card v2">
      <div>
        <span class="tag tag-v2">&#9733; Final AI-Improved Version</span>
        <h2>Version 2: AI Improved</h2>
        <p><strong>Code Folder:</strong> <code>library_v2_ai_improved/</code></p>
        <p>The polished, complete version upgraded with AI-assisted engineering, sophisticated styling, and local NLP intelligence.</p>
        <ul>
          <li><strong>Visual Identity:</strong> Antique notebook & Oxford burgundy theme with bundled offline fonts</li>
          <li><strong>Local AI Features:</strong>
            <ul>
              <li>Bilingual natural-language search ("科技书", "a good novel")</li>
              <li>Floating AI Librarian drawer (<strong>Page</strong>)</li>
              <li>Dynamic collaborative recommendations ("Picked for you")</li>
            </ul>
          </li>
          <li><strong>Stage 7 Evolution:</strong> Member satisfaction metrics, automated redesign necessity assessment, & "You said, we improved" loop</li>
          <li><strong>Security:</strong> Anti-CSRF tokens, bcrypt password hashing, input sanitization</li>
        </ul>
      </div>
      <a class="btn" href="/library_v2_ai_improved/login.php">Launch Version 2 (AI Improved) &rarr;</a>
    </div>

    <!-- Documentation Card -->
    <div class="portal-card doc">
      <div>
        <span class="tag tag-doc">Official Documentation</span>
        <h2>Documentation PDF</h2>
        <p><strong>Document:</strong> <code>Inkwell_Library_Documentation.pdf</code></p>
        <p>The complete 43-page formal report submitted via Brightspace:</p>
        <ul>
          <li><strong>Section 1:</strong> Design document & Web Life Cycle Model (Stage 7)</li>
          <li><strong>Section 2:</strong> Page architecture & interaction map</li>
          <li><strong>Section 3:</strong> 18 Application screenshots (Version 1 & Version 2)</li>
          <li><strong>Section 4:</strong> Comprehensive test suite & validation matrix</li>
          <li><strong>Section 5:</strong> Complete source code listing (Version 2)</li>
          <li><strong>Section 6:</strong> Complete source code listing (Version 1)</li>
        </ul>
      </div>
      <a class="btn btn-brass" style="background: var(--gold);" href="Inkwell_Library_Documentation.pdf" target="_blank">View 43-Page PDF Report &rarr;</a>
    </div>
  </div>

  <div class="demo-creds">
    <h3 style="margin-top:0; color: var(--burgundy);">Demo Login Credentials (Shared Across Both Versions)</h3>
    <table style="width: 100%; border-collapse: collapse;">
      <thead>
        <tr style="text-align: left; border-bottom: 2px solid var(--card-border);">
          <th style="padding: 6px;">Username</th>
          <th style="padding: 6px;">Password</th>
          <th style="padding: 6px;">Pre-seeded State</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td style="padding: 6px;"><code>tommy100</code></td>
          <td style="padding: 6px;"><code>123456</code></td>
          <td style="padding: 6px;">Tom Behan (1 active reservation: <em>How to cook Italian food</em>)</td>
        </tr>
        <tr>
          <td style="padding: 6px;"><code>joecrotty</code></td>
          <td style="padding: 6px;"><code>kj7899</code></td>
          <td style="padding: 6px;">Joseph Crotty (1 active reservation: <em>My ranch in Texas</em>)</td>
        </tr>
        <tr>
          <td style="padding: 6px;"><code>alanjmckenna</code></td>
          <td style="padding: 6px;"><code>t1234s</code></td>
          <td style="padding: 6px;">Alan McKenna (0 active reservations)</td>
        </tr>
      </tbody>
    </table>
  </div>
</main>

<footer>
  <div style="font-weight: 600; color: #f7eed7;">Inkwell Library · Technological University Dublin</div>
  <div style="margin-top: 6px;">Student: Winnie Tan (A00048023) · Web Development Assignment 2026</div>
</footer>

</body>
</html>
