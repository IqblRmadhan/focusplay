<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
  <title>Main {{ $game->nama_game }} - FocusPlay</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@800;900&display=swap" rel="stylesheet">
  <style>
    *,
    *::before,
    *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: "Nunito", var(--font-sans, Arial, sans-serif);
      background: var(--color-background-tertiary, #f5f5f5);
      color: var(--color-text-primary, #1a1a1a);
      min-height: 100vh;
      padding: 1.5rem;
    }

    body.antar-si-domba-page {
      --antar-page-zoom: 1;
      background: #fff url("{{ asset('images/hero-bg-desktop.webp') }}") center / cover no-repeat fixed;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      width: 100vw;
      height: 100dvh;
      min-height: 100dvh;
      overflow: hidden;
    }

    body.urutkan-angka-page,
    body.pasang-kartu-page {
      background: #fff url("{{ asset('images/hero-bg-desktop.webp') }}") center / cover no-repeat fixed;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      width: 100vw;
      height: 100dvh;
      min-height: 100dvh;
      overflow: hidden;
    }

    .header {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 1.5rem;
    }

    .back-btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 7px 14px;
      border: 0.5px solid var(--color-border-secondary, #ccc);
      border-radius: var(--border-radius-md, 8px);
      background: var(--color-background-primary, #fff);
      color: var(--color-text-secondary, #555);
      text-decoration: none;
      font-size: 14px;
      cursor: pointer;
      transition: background 0.15s;
    }

    .back-btn:hover {
      background: var(--color-background-secondary, #f0f0f0);
    }

    h2 {
      font-size: 20px;
      font-weight: 500;
      color: var(--color-text-primary, #111);
      flex: 1;
    }

    .player-badge {
      font-size: 13px;
      padding: 5px 12px;
      background: var(--color-background-info, #e6f1fb);
      color: var(--color-text-info, #185fa5);
      border-radius: 99px;
      font-weight: 500;
    }

    .stats-row {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
      gap: 10px;
      margin-bottom: 1.25rem;
    }

    .stat-card {
      background: var(--color-background-primary, #fff);
      border: 0.5px solid var(--color-border-tertiary, #e0e0e0);
      border-radius: var(--border-radius-md, 8px);
      padding: 10px 14px;
      text-align: center;
    }

    .stat-label {
      font-size: 11px;
      color: var(--color-text-secondary, #888);
      text-transform: uppercase;
      letter-spacing: 0.05em;
      margin-bottom: 4px;
    }

    .stat-value {
      font-size: 22px;
      font-weight: 500;
      color: var(--color-text-primary, #111);
      line-height: 1.2;
    }

    .stat-unit {
      font-size: 12px;
      color: var(--color-text-secondary, #888);
    }

    .stat-card.timer-card .stat-value {
      color: #185fa5;
    }

    .stat-card.score-card .stat-value {
      color: #0f6e56;
    }

    .stat-card.correct-card .stat-value {
      color: #3b6d11;
    }

    .stat-card.wrong-card .stat-value {
      color: #993c1d;
    }

    .stat-card.accuracy-card .stat-value {
      color: #533ab7;
    }

    .stat-card.phase-card .stat-value {
      color: #ba7517;
    }

    .setting-info {
      font-size: 12px;
      color: var(--color-text-secondary, #888);
      margin-bottom: 1rem;
      padding: 8px 12px;
      background: var(--color-background-secondary, #f9f9f9);
      border-radius: var(--border-radius-md, 8px);
      border-left: 3px solid #378add;
    }

    .status-toast {
      position: fixed;
      top: 20px;
      left: 50%;
      transform: translateX(-50%) translateY(-60px);
      background: var(--color-background-primary, #fff);
      border: 0.5px solid var(--color-border-secondary, #ccc);
      border-radius: 99px;
      padding: 8px 20px;
      font-size: 14px;
      font-weight: 500;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
      transition: transform 0.3s ease;
      z-index: 999;
      pointer-events: none;
    }

    .status-toast.show {
      transform: translateX(-50%) translateY(0);
    }

    .status-toast.phase-up {
      color: #0f6e56;
      border-color: #5dcaa5;
    }

    .status-toast.phase-down {
      color: #993c1d;
      border-color: #f0997b;
    }

    .game-area {
      background: var(--color-background-primary, #fff);
      border: 0.5px solid var(--color-border-tertiary, #e0e0e0);
      border-radius: var(--border-radius-lg, 12px);
      min-height: 320px;
      padding: 2rem;
      margin-bottom: 1.5rem;
      position: relative;
    }

    .game-title {
      font-size: 16px;
      font-weight: 500;
      margin-bottom: 6px;
    }

    .game-desc {
      font-size: 14px;
      color: var(--color-text-secondary, #777);
      margin-bottom: 1.5rem;
    }

    /* ── ANTAR KE RUMAH ── */
    .drag-scene {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 1.5rem;
    }

    .drag-item-wrap {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 6px;
    }

    .drag-item {
      width: 90px;
      height: 90px;
      border-radius: var(--border-radius-md, 8px);
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: grab;
      font-size: 13px;
      font-weight: 500;
      color: #fff;
      border: 3px solid rgba(0, 0, 0, 0.15);
      transition: opacity 0.15s, transform 0.12s;
      user-select: none;
    }

    .drag-item:active {
      cursor: grabbing;
      opacity: 0.75;
      transform: scale(0.95);
    }

    .drag-label {
      font-size: 13px;
      font-weight: 500;
      color: var(--color-text-secondary, #666);
    }

    .drag-instruction {
      font-size: 14px;
      font-weight: 500;
      padding: 8px 18px;
      background: #e6f1fb;
      color: #185fa5;
      border-radius: 99px;
    }

    .drop-zones {
      display: flex;
      gap: 14px;
      justify-content: center;
      flex-wrap: wrap;
    }

    .drop-zone {
      width: 100px;
      height: 100px;
      border: 2.5px dashed #ccc;
      border-radius: var(--border-radius-md, 8px);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 4px;
      font-size: 12px;
      font-weight: 500;
      text-align: center;
      transition: border-color 0.15s, background 0.15s, transform 0.12s;
      cursor: default;
    }

    .drop-zone .zone-icon {
      font-size: 28px;
      line-height: 1;
    }

    .drop-zone.drag-over {
      background: #f5f5f5;
      transform: scale(1.06);
    }

    .drop-zone.flash-ok {
      background: #eaf3de;
      border-color: #639922;
      border-style: solid;
    }

    .drop-zone.flash-err {
      background: #fcebeb;
      border-color: #e24b4a;
      border-style: solid;
    }

    /* ── END ANTAR KE RUMAH ── */

    .card-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      justify-content: center;
      padding: 0.5rem 0;
    }

    .card {
      width: 86px;
      height: 86px;
      border: 0.5px solid var(--color-border-secondary, #ccc);
      border-radius: var(--border-radius-md, 8px);
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      font-size: 32px;
      background: var(--color-background-secondary, #f8f8f8);
      transition: transform 0.12s ease, background 0.15s;
      user-select: none;
    }

    .card:hover {
      transform: scale(1.05);
    }

    .card.matched {
      background: #eaf3de;
      border-color: #639922;
      pointer-events: none;
    }

    .number-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      justify-content: center;
      padding: 0.5rem 0;
    }

    .number-tile {
      width: 72px;
      height: 72px;
      border: 0.5px solid var(--color-border-secondary, #ccc);
      border-radius: var(--border-radius-md, 8px);
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      font-size: 26px;
      font-weight: 500;
      background: var(--color-background-primary, #fff);
      transition: transform 0.12s ease, background 0.15s, opacity 0.2s;
    }

    .number-tile:hover {
      transform: scale(1.08);
      background: var(--color-background-secondary, #f5f5f5);
    }

    .number-tile:active {
      transform: scale(0.95);
    }

    .finish-btn {
      display: block;
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: var(--border-radius-md, 8px);
      background: #185fa5;
      color: #fff;
      font-size: 15px;
      font-weight: 500;
      cursor: pointer;
      transition: background 0.15s, transform 0.1s;
      margin-top: 0.5rem;
    }

    .finish-btn:hover {
      background: #0c447c;
    }

    .finish-btn:active {
      transform: scale(0.98);
    }

    .phase-indicator {
      position: absolute;
      top: 1rem;
      right: 1rem;
      background: #faeeda;
      color: #854f0b;
      border-radius: 99px;
      padding: 4px 14px;
      font-size: 13px;
      font-weight: 500;
    }

    .result-overlay {
      position: fixed;
      inset: 0;
      z-index: 1200;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 20px;
      background: rgba(255, 255, 255, 0.64);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
    }

    .result-overlay.is-open {
      display: flex;
    }

    .result-card {
      width: min(100%, 430px);
      border-radius: 28px;
      padding: 24px;
      background: rgba(255, 255, 255, 0.96);
      border: 2px solid rgba(255, 255, 255, 0.85);
      box-shadow: 8px 10px 0 rgba(255, 150, 88, 0.16), 0 22px 44px rgba(37, 49, 60, 0.16);
      color: #25313c;
      text-align: center;
    }

    .result-card-badge {
      display: inline-flex;
      padding: 7px 16px;
      margin-bottom: 12px;
      border-radius: 999px;
      background: #fff4de;
      color: #c97b2a;
      font-size: 12px;
      font-weight: 900;
    }

    .result-card h3 {
      margin-bottom: 8px;
      color: #7a4c22;
      font-size: 28px;
      line-height: 1.08;
      font-weight: 900;
    }

    .result-card p {
      color: #6d523b;
      font-size: 14px;
      line-height: 1.55;
      font-weight: 700;
      margin-bottom: 18px;
    }

    .result-card-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 10px;
      margin-bottom: 18px;
    }

    .result-mini-card {
      min-height: 82px;
      padding: 12px;
      border-radius: 18px;
      background: #fff9ed;
      border: 1px solid rgba(122, 76, 34, 0.10);
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .result-mini-card span {
      color: #7b5b42;
      font-size: 12px;
      font-weight: 900;
      margin-bottom: 4px;
    }

    .result-mini-card strong {
      color: #25313c;
      font-size: 24px;
      line-height: 1;
      font-weight: 900;
    }

    .result-card-actions {
      display: grid;
      gap: 10px;
    }

    .result-save-btn,
    .result-dashboard-btn {
      min-height: 48px;
      border-radius: 999px;
      border: 0;
      font: inherit;
      font-size: 14px;
      font-weight: 900;
      cursor: pointer;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .result-save-btn:hover,
    .result-dashboard-btn:hover {
      transform: translateY(-2px);
    }

    .result-save-btn {
      background: linear-gradient(135deg, #ffdd00, #ff9658);
      color: #25313c;
      box-shadow: 0 7px 0 rgba(255, 150, 88, 0.22);
    }

    .result-dashboard-btn {
      background: #edf6ff;
      color: #2157d8;
      border: 2px solid rgba(33, 87, 216, 0.16);
    }

    .antar-si-domba-page .header,
    .antar-si-domba-page .stats-row,
    .antar-si-domba-page .setting-info,
    .antar-si-domba-page #resultForm,
    .antar-si-domba-page .footer,
    .antar-si-domba-page .phase-indicator,
    .urutkan-angka-page .header,
    .urutkan-angka-page .stats-row,
    .urutkan-angka-page .setting-info,
    .urutkan-angka-page #resultForm,
    .urutkan-angka-page .footer,
    .urutkan-angka-page .phase-indicator,
    .pasang-kartu-page .header,
    .pasang-kartu-page .stats-row,
    .pasang-kartu-page .setting-info,
    .pasang-kartu-page #resultForm,
    .pasang-kartu-page .footer,
    .pasang-kartu-page .phase-indicator {
      display: none;
    }

    .antar-si-domba-page .game-area {
      width: min(100vw, 56.25dvh, calc(430px / var(--antar-page-zoom)));
      height: min(100dvh, 177.7778vw, calc(764.44px / var(--antar-page-zoom)));
      min-height: 0;
      margin: 0 auto;
      padding: 0;
      border: 0;
      border-radius: 0;
      background: transparent;
      overflow: hidden;
      aspect-ratio: 9 / 16;
    }

    .sheep-game {
      position: relative;
      width: 100%;
      height: 100%;
      overflow: hidden;
      background: #fff url("{{ asset('images/games/antar-si-domba/bg_antar-si-domba.png') }}") center / cover no-repeat;
      touch-action: none;
      user-select: none;
    }

    .sheep-hud {
      position: absolute;
      inset: 0;
      z-index: 5;
      pointer-events: none;
    }

    .sheep-stat {
      position: absolute;
      top: 2.4%;
      width: 24.5%;
      aspect-ratio: 18 / 7;
      background-position: center;
      background-size: 100% 100%;
      background-repeat: no-repeat;
      font-family: "Nunito", var(--font-sans, Arial, sans-serif);
      font-size: min(4vw, calc(13px / var(--antar-page-zoom)));
      font-weight: 900;
      text-shadow: 0 1px 0 rgba(255, 255, 255, 0.8);
    }

    .sheep-stat span {
      position: absolute;
      left: 55%;
      top: 55%;
      transform: translate(-50%, -50%);
      line-height: 1;
      min-width: 2ch;
      text-align: center;
    }

    .sheep-stat-time {
      left: 14.2%;
      background-image: url("{{ asset('images/games/latar_waktu.png') }}");
      color: #5f3517;
    }

    .sheep-stat-score {
      left: 41.3%;
      background-image: url("{{ asset('images/games/latar_skor.png') }}");
      color: #123d74;
    }

    .sheep-stat-score span {
      left: 53%;
      top: 58%;
    }

    .sheep-stat-phase {
      right: 3%;
      background-image: url("{{ asset('images/games/latar_fase.png') }}");
      color: #2f641b;
    }

    .sheep-stat-phase span {
      left: 56%;
    }

    .sheep-menu-btn {
      position: absolute;
      left: 1.1%;
      top: 2.2%;
      width: 11.5%;
      aspect-ratio: 1;
      border: 0;
      background: transparent url("{{ asset('images/games/btn_menu.png') }}") center / contain no-repeat;
      cursor: pointer;
      z-index: 7;
    }

    .sheep-menu-overlay {
      position: absolute;
      inset: 0;
      display: none;
      align-items: center;
      justify-content: center;
      background: rgba(255, 255, 255, 0.24);
      z-index: 20;
    }

    .sheep-menu-overlay.is-open {
      display: flex;
    }

    .sheep-menu-panel {
      width: 50%;
      aspect-ratio: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 7%;
      padding: 12% 9% 12%;
      background: transparent url("{{ asset('images/games/latar_menu.png') }}") center / contain no-repeat;
    }

    .sheep-menu-action {
      width: 100%;
      height: 55%;
      border: 0;
      background-color: transparent;
      background-position: center;
      background-size: contain;
      background-repeat: no-repeat;
      cursor: pointer;
    }

    .sheep-menu-continue {
      background-image: url("{{ asset('images/games/btn_lanjutkan.png') }}");
    }

    .sheep-menu-about {
      background-image: url("{{ asset('images/games/btn_petunjuk.png') }}");
    }

    .sheep-menu-exit {
      background-image: url("{{ asset('images/games/btn_keluar.png') }}");
    }

    .sheep-about {
      position: absolute;
      left: 8%;
      right: 8%;
      bottom: 16%;
      display: none;
      z-index: 22;
      padding: 14px 16px;
      border-radius: 8px;
      background: rgba(255, 255, 255, 0.94);
      color: #422611;
      font-size: 14px;
      line-height: 1.45;
      text-align: center;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.16);
    }

    .sheep-about.is-open {
      display: block;
    }

    .sheep-stage {
      position: absolute;
      inset: 12% 3% 8%;
      z-index: 2;
    }

    .sheep-targets {
      position: absolute;
      left: 50%;
      top: 40%;
      width: 82%;
      display: grid;
      gap: 2%;
      align-items: center;
      justify-items: center;
      transform: translate(-50%, -50%);
    }

    .sheep-targets.count-2 {
      grid-template-columns: repeat(2, 1fr);
      width: 50%;
    }

    .sheep-targets.count-3 {
      grid-template-columns: repeat(3, 1fr);
      width: 68%;
    }

    .sheep-targets.count-4 {
      grid-template-columns: repeat(4, 1fr);
      width: 86%;
    }

    .sheep-home {
      width: 100%;
      max-width: calc(108px / var(--antar-page-zoom));
      aspect-ratio: 1;
      display: grid;
      place-items: center;
      border: 0;
      background: transparent;
      padding: 0;
      transition: transform 0.15s ease, filter 0.15s ease;
    }

    .sheep-home img,
    .sheep-drag img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      pointer-events: none;
      -webkit-user-drag: none;
    }

    .sheep-home.is-hover {
      transform: scale(1.08);
      filter: drop-shadow(0 8px 10px rgba(66, 38, 17, 0.18));
    }

    .sheep-home.flash-ok {
      animation: sheepPulse 0.42s ease;
    }

    .sheep-home.flash-err {
      animation: sheepShake 0.32s ease;
    }

    .sheep-drag {
      position: absolute;
      left: 50%;
      top: 43%;
      width: calc(25% / var(--antar-page-zoom));
      max-width: calc(108px / var(--antar-page-zoom));
      aspect-ratio: 1;
      border: 0;
      background: transparent;
      padding: 0;
      transform: translate(-50%, -50%);
      cursor: grab;
      z-index: 4;
      touch-action: none;
      transition: filter 0.15s ease;
    }

    .sheep-drag.is-dragging {
      cursor: grabbing;
      z-index: 12;
      filter: drop-shadow(0 14px 14px rgba(0, 0, 0, 0.18));
    }

    .urutkan-angka-page .game-area,
    .pasang-kartu-page .game-area {
      width: min(100vw, 56.25dvh, 430px);
      height: min(100dvh, 177.7778vw, 764.44px);
      min-height: 0;
      margin: 0 auto;
      padding: 0;
      border: 0;
      border-radius: 0;
      background: transparent;
      overflow: hidden;
      aspect-ratio: 9 / 16;
    }

    .number-game,
    .memory-game {
      position: relative;
      width: 100%;
      height: 100%;
      overflow: hidden;
      background:
        linear-gradient(to bottom, rgba(158, 231, 255, 0.04), rgba(255, 255, 255, 0.04)),
        url("{{ asset('images/hero-bg-mobile.webp') }}") center / cover no-repeat;
      user-select: none;
    }

    .number-game::after,
    .memory-game::after {
      content: "";
      position: absolute;
      inset: auto 0 0;
      height: 22%;
      background: linear-gradient(to top, rgba(63, 168, 73, 0.38), transparent);
      pointer-events: none;
      z-index: 1;
    }

    .number-hud,
    .memory-hud {
      position: absolute;
      inset: 0;
      z-index: 8;
      pointer-events: none;
    }

    .number-menu-btn,
    .memory-menu-btn {
      position: absolute;
      left: 1.1%;
      top: 2.2%;
      width: 11.5%;
      aspect-ratio: 1;
      border: 0;
      background: transparent url("{{ asset('images/games/btn_menu.png') }}") center / contain no-repeat;
      cursor: pointer;
      z-index: 12;
    }

    .number-stat,
    .memory-stat {
      position: absolute;
      top: 2.4%;
      width: 24.5%;
      aspect-ratio: 18 / 7;
      background-position: center;
      background-size: 100% 100%;
      background-repeat: no-repeat;
      font-size: min(4vw, 17px);
      font-weight: 900;
      text-shadow: 0 1px 0 rgba(255, 255, 255, 0.82);
    }

    .number-stat span,
    .memory-stat span {
      position: absolute;
      left: 55%;
      top: 55%;
      min-width: 2ch;
      text-align: center;
      line-height: 1;
      transform: translate(-50%, -50%);
    }

    .number-stat-time,
    .memory-stat-time {
      left: 14.2%;
      color: #5f3517;
      background-image: url("{{ asset('images/games/latar_waktu.png') }}");
    }

    .number-stat-score,
    .memory-stat-score {
      left: 41.3%;
      color: #123d74;
      background-image: url("{{ asset('images/games/latar_skor.png') }}");
    }

    .number-stat-score span,
    .memory-stat-score span {
      left: 53%;
      top: 58%;
    }

    .number-stat-phase,
    .memory-stat-phase {
      left: auto;
      right: 3%;
      color: #2f641b;
      background-image: url("{{ asset('images/games/latar_fase.png') }}");
    }

    .number-stat-phase span,
    .memory-stat-phase span {
      left: 56%;
    }

    .number-stage,
    .memory-stage {
      position: absolute;
      inset: 12% 5% 7%;
      z-index: 3;
      display: grid;
      grid-template-rows: auto 1fr auto;
      align-items: center;
      gap: 4%;
    }

    .urutkan-angka-page .number-stage {
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .number-guide,
    .memory-guide {
      justify-self: center;
      max-width: 92%;
      padding: 12px 16px;
      border-radius: 22px;
      background: rgba(255, 255, 255, 0.88);
      border: 2px solid rgba(255, 255, 255, 0.70);
      box-shadow: 0 12px 28px rgba(37, 49, 60, 0.12);
      text-align: center;
      color: #7a4c22;
    }

    .number-guide h3,
    .memory-guide h3 {
      font-family: "Nunito", var(--font-sans, Arial, sans-serif);
      font-size: clamp(22px, 6.2vw, 34px);
      line-height: 1;
      font-weight: 900;
      margin-bottom: 6px;
    }

    .number-guide p,
    .memory-guide p {
      color: #6d523b;
      font-size: clamp(12px, 3.5vw, 15px);
      font-weight: 900;
      line-height: 1.45;
    }

    .urutkan-angka-page .number-grid {
      align-self: center;
      display: flex;
      flex-wrap: wrap;
      gap: clamp(10px, 3.6vw, 16px);
      justify-content: center;
      align-items: center;
      max-width: 96%;
      margin: 0 auto;
      padding: clamp(16px, 5vw, 24px);
      border-radius: 28px;
      background: rgba(255, 255, 255, 0.42);
      border: 2px solid rgba(255, 255, 255, 0.34);
      backdrop-filter: blur(3px);
    }

    .urutkan-angka-page .number-tile {
      width: clamp(68px, 20vw, 92px);
      height: clamp(68px, 20vw, 92px);
      border: 4px solid rgba(255, 255, 255, 0.95);
      border-radius: 22px;
      color: #fff;
      font-size: clamp(32px, 10vw, 52px);
      font-weight: 900;
      background: linear-gradient(180deg, #4fc3ff, #2157d8);
      box-shadow: inset 0 -8px 0 rgba(8, 60, 154, 0.22), 0 12px 0 rgba(22, 91, 177, 0.20), 0 18px 28px rgba(37, 49, 60, 0.18);
      text-shadow: 0 3px 0 rgba(0, 0, 0, 0.16);
      transition: transform 0.14s ease, filter 0.14s ease, opacity 0.2s ease, background 0.15s ease;
    }

    .urutkan-angka-page .number-tile:nth-child(2n) {
      background: linear-gradient(180deg, #a9df4a, #4b9b32);
      box-shadow: inset 0 -8px 0 rgba(48, 103, 28, 0.22), 0 12px 0 rgba(75, 127, 82, 0.20), 0 18px 28px rgba(37, 49, 60, 0.18);
    }

    .urutkan-angka-page .number-tile:nth-child(3n) {
      background: linear-gradient(180deg, #ffdd00, #ff9658);
      box-shadow: inset 0 -8px 0 rgba(201, 123, 42, 0.22), 0 12px 0 rgba(255, 150, 88, 0.22), 0 18px 28px rgba(37, 49, 60, 0.18);
    }

    .urutkan-angka-page .number-tile:nth-child(4n) {
      background: linear-gradient(180deg, #b67cff, #7b2cff);
      box-shadow: inset 0 -8px 0 rgba(83, 58, 183, 0.22), 0 12px 0 rgba(83, 58, 183, 0.20), 0 18px 28px rgba(37, 49, 60, 0.18);
    }

    .urutkan-angka-page .number-tile:hover {
      transform: translateY(-7px) scale(1.04);
      filter: brightness(1.08);
    }

    .urutkan-angka-page .number-tile:active {
      transform: translateY(2px) scale(0.98);
    }

    .pasang-kartu-page .card-grid {
      align-self: center;
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: clamp(10px, 3vw, 14px);
      justify-content: center;
      align-items: center;
      width: 100%;
      max-width: 92%;
      margin: 0 auto;
      padding: clamp(14px, 4vw, 20px);
      border-radius: 28px;
      background: rgba(255, 255, 255, 0.42);
      border: 2px solid rgba(255, 255, 255, 0.34);
      backdrop-filter: blur(3px);
    }

    .pasang-kartu-page .memory-stage {
      inset: 10% 5% 6%;
      grid-template-rows: 1fr;
    }

    .pasang-kartu-page .card-grid.memory-count-6 {
      grid-template-columns: repeat(3, minmax(0, 1fr));
      max-width: 96%;
    }

    .pasang-kartu-page .card-grid.memory-count-8 {
      grid-template-columns: repeat(4, minmax(0, 1fr));
      max-width: 88%;
      gap: clamp(8px, 2.4vw, 12px);
    }

    .pasang-kartu-page .card-grid.memory-count-10,
    .pasang-kartu-page .card-grid.memory-count-12 {
      grid-template-columns: repeat(4, minmax(0, 1fr));
      max-width: 96%;
      gap: clamp(7px, 2vw, 10px);
      padding: clamp(10px, 3vw, 16px);
    }

    .pasang-kartu-page .card {
      position: relative;
      width: 100%;
      height: auto;
      aspect-ratio: 1;
      border: 4px solid rgba(255, 255, 255, 0.95);
      border-radius: 0;
      overflow: hidden;
      color: #fff;
      font-size: 0;
      font-weight: 900;
      background: linear-gradient(180deg, #4fc3ff, #2157d8);
      box-shadow: inset 0 -8px 0 rgba(8, 60, 154, 0.22), 0 12px 0 rgba(22, 91, 177, 0.20), 0 18px 28px rgba(37, 49, 60, 0.18);
      transition: transform 0.14s ease, filter 0.14s ease, opacity 0.2s ease, background 0.15s ease;
    }

    .pasang-kartu-page .card::before {
      content: "?";
      position: absolute;
      inset: 0;
      display: grid;
      place-items: center;
      color: #fff;
      font-size: clamp(34px, 11vw, 56px);
      line-height: 1;
      text-shadow: 0 3px 0 rgba(0, 0, 0, 0.16);
      background: linear-gradient(180deg, #ffdd00, #ff9658);
      transition: opacity 0.18s ease, transform 0.18s ease;
      z-index: 2;
    }

    .pasang-kartu-page .card:nth-child(2n)::before {
      background: linear-gradient(180deg, #a9df4a, #4b9b32);
    }

    .pasang-kartu-page .card:nth-child(3n)::before {
      background: linear-gradient(180deg, #4fc3ff, #2157d8);
    }

    .pasang-kartu-page .card:nth-child(4n)::before {
      background: linear-gradient(180deg, #b67cff, #7b2cff);
    }

    .pasang-kartu-page .card.is-open::before,
    .pasang-kartu-page .card.matched::before {
      opacity: 0;
      transform: scale(1.08);
      pointer-events: none;
    }

    .pasang-kartu-page .card img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transform: scale(1.42);
      transform-origin: center;
      display: block;
      pointer-events: none;
      -webkit-user-drag: none;
    }

    .pasang-kartu-page .card:hover {
      transform: translateY(-7px) scale(1.04);
      filter: brightness(1.08);
    }

    .pasang-kartu-page .card:active {
      transform: translateY(2px) scale(0.98);
    }

    .pasang-kartu-page .card.matched {
      pointer-events: none;
      filter: saturate(1.08);
      box-shadow: inset 0 -8px 0 rgba(48, 103, 28, 0.18), 0 10px 0 rgba(75, 127, 82, 0.18), 0 16px 24px rgba(37, 49, 60, 0.14);
    }

    .number-menu-overlay,
    .memory-menu-overlay {
      position: absolute;
      inset: 0;
      display: none;
      align-items: center;
      justify-content: center;
      background: rgba(255, 255, 255, 0.24);
      z-index: 30;
    }

    .number-menu-overlay.is-open,
    .memory-menu-overlay.is-open {
      display: flex;
    }

    .number-menu-panel,
    .memory-menu-panel {
      width: 50%;
      aspect-ratio: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 7%;
      padding: 12% 9%;
      background: transparent url("{{ asset('images/games/latar_menu.png') }}") center / contain no-repeat;
    }

    .number-menu-action,
    .memory-menu-action {
      width: 100%;
      height: 55%;
      border: 0;
      background-color: transparent;
      background-position: center;
      background-size: contain;
      background-repeat: no-repeat;
      cursor: pointer;
    }

    .number-menu-continue,
    .memory-menu-continue {
      background-image: url("{{ asset('images/games/btn_lanjutkan.png') }}");
    }

    .number-menu-about,
    .memory-menu-about {
      background-image: url("{{ asset('images/games/btn_petunjuk.png') }}");
    }

    .number-menu-exit,
    .memory-menu-exit {
      background-image: url("{{ asset('images/games/btn_keluar.png') }}");
    }

    .number-about,
    .memory-about {
      position: absolute;
      left: 50%;
      bottom: 10%;
      display: none;
      z-index: 32;
      width: 84%;
      padding: 14px 18px;
      border-radius: 18px;
      background: rgba(255, 255, 255, 0.94);
      color: #422611;
      font-size: 14px;
      line-height: 1.45;
      text-align: center;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.16);
      transform: translateX(-50%);
    }

    .number-about.is-open,
    .memory-about.is-open {
      display: block;
    }

    .number-finish-btn,
    .memory-finish-btn {
      justify-self: center;
      width: min(82%, 320px);
      min-height: 46px;
      border: 0;
      border-radius: 999px;
      background: linear-gradient(135deg, #ffdd00, #ff9658);
      color: #25313c;
      font: inherit;
      font-size: 14px;
      font-weight: 900;
      cursor: pointer;
      box-shadow: 0 7px 0 rgba(255, 150, 88, 0.22), 0 14px 22px rgba(37, 49, 60, 0.12);
      transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .number-finish-btn:hover,
    .memory-finish-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 9px 0 rgba(255, 150, 88, 0.24), 0 18px 26px rgba(37, 49, 60, 0.16);
    }

    @media (max-width: 430px) {
      .number-stat {
        font-size: 15px;
      }

      .number-guide,
      .memory-guide {
        padding: 10px 13px;
      }

      .urutkan-angka-page .number-tile {
        width: clamp(62px, 19vw, 80px);
        height: clamp(62px, 19vw, 80px);
        font-size: clamp(30px, 9vw, 46px);
      }

      .pasang-kartu-page .card-grid {
        gap: 9px;
        padding: 12px;
      }

      .pasang-kartu-page .card-grid.memory-count-8,
      .pasang-kartu-page .card-grid.memory-count-10,
      .pasang-kartu-page .card-grid.memory-count-12 {
        max-width: 94%;
      }
    }

    @keyframes sheepPulse {
      50% {
        transform: scale(1.16);
      }
    }

    @keyframes sheepShake {
      25% {
        transform: translateX(-7px);
      }

      75% {
        transform: translateX(7px);
      }
    }
  </style>
</head>

<body class="{{ $game->slug == 'antar-si-domba' ? 'antar-si-domba-page' : ($game->slug == 'urutkan-angka' ? 'urutkan-angka-page' : ($game->slug == 'pasang-kartu' ? 'pasang-kartu-page' : '')) }}">

  <div class="header">
    <a class="back-btn" href="{{ route('game.show', ['slug' => $game->slug, 'anak_id' => $anak->id]) }}">
      ← Kembali
    </a>
    <h2>{{ $game->nama_game }}</h2>
    <span class="player-badge">{{ $anak->nama }}</span>
  </div>

  <div class="stats-row">
    <div class="stat-card timer-card">
      <div class="stat-label">Waktu</div>
      <div class="stat-value"><span id="timer">0</span></div>
      <div class="stat-unit">detik</div>
    </div>
    <div class="stat-card score-card">
      <div class="stat-label">Skor</div>
      <div class="stat-value" id="score">0</div>
    </div>
    <div class="stat-card correct-card">
      <div class="stat-label">Benar</div>
      <div class="stat-value" id="correct">0</div>
    </div>
    <div class="stat-card wrong-card">
      <div class="stat-label">Salah</div>
      <div class="stat-value" id="wrong">0</div>
    </div>
    <div class="stat-card accuracy-card">
      <div class="stat-label">Akurasi</div>
      <div class="stat-value"><span id="accuracy">0</span><span class="stat-unit">%</span></div>
    </div>
    <div class="stat-card phase-card">
      <div class="stat-label">Fase</div>
      <div class="stat-value" id="phaseText">1</div>
    </div>
  </div>

  <div class="setting-info">
    Fase {{ $setting->fase }} &nbsp;·&nbsp;
    Waktu {{ $setting->batas_waktu }} detik &nbsp;·&nbsp;
    Kecepatan {{ $setting->kecepatan_objek }}
  </div>

  <div class="game-area" id="gameArea">
    <div class="phase-indicator">Fase <span id="phaseIndicator">1</span></div>

    @if ($game->slug == 'antar-si-domba')
    @include('game.partials.antar-si-domba')

    @elseif ($game->slug == 'pasang-kartu')
    @include('game.partials.pasang-kartu')

    @elseif ($game->slug == 'urutkan-angka')
    @include('game.partials.urutkan-angka')

    @else
    <p class="game-title">Game tidak ditemukan</p>
    <p class="game-desc">Permainan belum tersedia.</p>
    @endif
  </div>

  <form id="resultForm" action="{{ route('game.simpan') }}" method="POST">
    @csrf
    <input type="hidden" name="anak_id" value="{{ $anak->id }}">
    <input type="hidden" name="game_id" value="{{ $game->id }}">
    <input type="hidden" name="durasi" id="durasiInput">
    <input type="hidden" name="skor" id="skorInput">
    <input type="hidden" name="akurasi" id="akurasiInput">
    <input type="hidden" name="fase" id="faseInput">
    <input type="hidden" name="response_time" id="responseTimeInput">
    <button type="button" class="finish-btn" onclick="finishGame()">Selesai Bermain</button>
  </form>

  <div class="status-toast" id="statusToast"></div>

  <div class="result-overlay" id="resultOverlay" aria-hidden="true">
    <div class="result-card" role="dialog" aria-modal="true" aria-labelledby="resultCardTitle">
      <span class="result-card-badge">Permainan selesai</span>
      <h3 id="resultCardTitle">Hasil Sementara</h3>
      <p>Data sudah siap disimpan. Tekan lanjut untuk membuat catatan AI dan membuka halaman hasil lengkap.</p>

      <div class="result-card-grid">
        <div class="result-mini-card">
          <span>Skor</span>
          <strong id="resultCardScore">0</strong>
        </div>
        <div class="result-mini-card">
          <span>Akurasi</span>
          <strong><span id="resultCardAccuracy">0</span>%</strong>
        </div>
        <div class="result-mini-card">
          <span>Durasi</span>
          <strong><span id="resultCardDuration">0</span>s</strong>
        </div>
        <div class="result-mini-card">
          <span>Fase</span>
          <strong id="resultCardPhase">1</strong>
        </div>
      </div>

      <div class="result-card-actions">
        <button type="button" class="result-save-btn" onclick="submitResult()">Simpan & Lihat Hasil</button>
        <a class="result-dashboard-btn" href="{{ route('dashboard', ['anak_id' => $anak->id]) }}">Kembali ke Dashboard</a>
      </div>
    </div>
  </div>

  <script>
    const gameSlug = "{{ $game->slug }}";
    const adaptiveMode = @json((bool) ($setting->mode_adaptif ?? false));
    const adaptiveUpThreshold = Number("{{ $setting->naik_threshold ?? 5 }}");
    const adaptiveDownThreshold = Number("{{ $setting->turun_threshold ?? 3 }}");
    let timeLeft = Number("{{ $setting->batas_waktu ?? 60 }}");
    let initialTime = Number("{{ $setting->batas_waktu ?? 60 }}");

    let score = 0;
    let correct = 0;
    let wrong = 0;
    let startTime = Date.now();

    let phase = 1;

    let consecutiveCorrect = 0;
    let consecutiveWrong = 0;
    let isFinished = false;
    let phaseLock = false;
    let resultReady = false;

    const timerEl = document.getElementById('timer');
    const scoreEl = document.getElementById('score');
    const correctEl = document.getElementById('correct');
    const wrongEl = document.getElementById('wrong');
    const accuracyEl = document.getElementById('accuracy');
    const phaseText = document.getElementById('phaseText');
    const phaseIndicator = document.getElementById('phaseIndicator');
    const toastEl = document.getElementById('statusToast');
    const resultOverlay = document.getElementById('resultOverlay');

    let toastTimeout;

    function syncAntarPageZoom() {
      if (gameSlug !== 'antar-si-domba') return;

      const viewportZoom = window.visualViewport?.scale || 1;
      const windowZoom = window.outerWidth && window.innerWidth
        ? window.outerWidth / window.innerWidth
        : 1;
      const zoom = Math.min(2, Math.max(0.5, Math.abs(viewportZoom - 1) > 0.01 ? viewportZoom : windowZoom));

      document.body.style.setProperty('--antar-page-zoom', zoom.toFixed(3));
    }

    function showStatus(message, type = '') {
      clearTimeout(toastTimeout);
      toastEl.textContent = message;
      toastEl.className = 'status-toast show ' + type;
      toastTimeout = setTimeout(() => {
        toastEl.className = 'status-toast';
      }, 1400);
    }

    timerEl.innerText = timeLeft;
    phaseText.innerText = phase;
    phaseIndicator.innerText = phase;

    const timer = setInterval(() => {
      timeLeft--;
      timerEl.innerText = timeLeft;
      if (timeLeft <= 0) finishGame();
    }, 1000);

    function updateStats() {
      const total = correct + wrong;
      const accuracy = total > 0 ? Math.round((correct / total) * 100) : 0;
      scoreEl.innerText = score;
      correctEl.innerText = correct;
      wrongEl.innerText = wrong;
      accuracyEl.innerText = accuracy;
    }

    function updatePhase() {
      if (!adaptiveMode) {
        phaseText.innerText = phase;
        phaseIndicator.innerText = phase;
        return;
      }

      if (phaseLock) return;

      if (consecutiveCorrect >= adaptiveUpThreshold && phase < 3) {
        phaseLock = true;
        phase++;
        consecutiveCorrect = 0;
        consecutiveWrong = 0;
        phaseText.innerText = phase;
        phaseIndicator.innerText = phase;
        showStatus('Naik ke Fase ' + phase + '!', 'phase-up');
        restartCurrentGame();
        setTimeout(() => {
          phaseLock = false;
        }, 300);
        return;
      }

      if (consecutiveWrong >= adaptiveDownThreshold && phase > 1) {
        phaseLock = true;
        phase--;
        consecutiveCorrect = 0;
        consecutiveWrong = 0;
        phaseText.innerText = phase;
        phaseIndicator.innerText = phase;
        showStatus('Turun ke Fase ' + phase, 'phase-down');
        restartCurrentGame();
        setTimeout(() => {
          phaseLock = false;
        }, 300);
        return;
      }

      phaseText.innerText = phase;
      phaseIndicator.innerText = phase;
    }

    function flashStat(el, color) {
      el.style.transition = 'color 0.1s';
      el.style.color = color;
      setTimeout(() => {
        el.style.color = '';
      }, 500);
    }

    function addCorrect(point = 10) {
      correct++;
      score += point;
      consecutiveCorrect++;
      consecutiveWrong = 0;
      flashStat(scoreEl, '#0f6e56');
      updateStats();
      updatePhase();
    }

    function addWrong() {
      wrong++;
      if (score > 0) score -= 2;
      consecutiveWrong++;
      consecutiveCorrect = 0;
      flashStat(wrongEl, '#993c1d');
      updateStats();
      updatePhase();
    }

    function finishGame() {
      if (isFinished) {
        return;
      }

      isFinished = true;
      clearInterval(timer);

      const total = correct + wrong;
      const accuracy = total > 0 ? Math.round((correct / total) * 100) : 0;
      const duration = initialTime - timeLeft;
      const responseTime = total > 0 ? ((Date.now() - startTime) / 1000 / total).toFixed(2) : 0;

      document.getElementById('durasiInput').value = duration;
      document.getElementById('skorInput').value = score;
      document.getElementById('akurasiInput').value = accuracy;
      document.getElementById('faseInput').value = phase;
      document.getElementById('responseTimeInput').value = responseTime;

      document.getElementById('resultCardScore').innerText = score;
      document.getElementById('resultCardAccuracy').innerText = accuracy;
      document.getElementById('resultCardDuration').innerText = duration;
      document.getElementById('resultCardPhase').innerText = phase;

      resultReady = true;
      resultOverlay.classList.add('is-open');
      resultOverlay.setAttribute('aria-hidden', 'false');
    }

    function exitCurrentGame() {
      isFinished = true;
      clearInterval(timer);
      window.location.href = "{{ route('game.show', ['slug' => $game->slug, 'anak_id' => $anak->id]) }}";
    }

    function submitResult() {
      if (!resultReady) return;

      document.getElementById('resultForm').submit();
    }

    function shuffle(array) {
      return array.slice().sort(() => Math.random() - 0.5);
    }

    function restartCurrentGame() {
      if (gameSlug === 'antar-si-domba') {
        renderAntarRound();
      }

      if (gameSlug === 'pasang-kartu') {
        document.getElementById('cardContainer').innerHTML = '';
        initPasangKartu();
      }

      if (gameSlug === 'urutkan-angka') {
        document.getElementById('numberContainer').innerHTML = '';
        initUrutkanAngka();
      }

    }



    // ─────────────────────────────────────────────
    // INIT
    // ─────────────────────────────────────────────
    syncAntarPageZoom();
    window.addEventListener('resize', syncAntarPageZoom);
    window.visualViewport?.addEventListener('resize', syncAntarPageZoom);

    if (gameSlug === 'antar-si-domba') initAntarSiDomba();
    if (gameSlug === 'pasang-kartu') initPasangKartu();
    if (gameSlug === 'urutkan-angka') initUrutkanAngka();
  </script>

    @include('layout.footer')
</body>

</html>
