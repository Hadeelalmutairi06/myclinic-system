/**
 * charts.js — renders dashboard charts using Chart.js (loaded from CDN).
 * Expects window.dashboardData to be set inline by dashboard.php with
 * PHP-generated JSON (trend + status breakdown).
 */
(function () {
  'use strict';
  if (typeof Chart === 'undefined' || !window.dashboardData) return;

  const data = window.dashboardData;
  const gridColor = getComputedStyle(document.documentElement).getPropertyValue('--border').trim() || '#E3E7F1';
  const textColor = getComputedStyle(document.documentElement).getPropertyValue('--ink-soft').trim() || '#5B6478';

  Chart.defaults.font.family = "'Inter', sans-serif";
  Chart.defaults.color = textColor;

  /* ---- Trend line: appointments over last 7 days ---- */
  const trendCtx = document.getElementById('trendChart');
  if (trendCtx) {
    const gradient = trendCtx.getContext('2d').createLinearGradient(0, 0, 0, 260);
    gradient.addColorStop(0, 'rgba(36,81,214,.28)');
    gradient.addColorStop(1, 'rgba(36,81,214,0)');

    new Chart(trendCtx, {
      type: 'line',
      data: {
        labels: data.trend.labels,
        datasets: [{
          label: 'Appointments',
          data: data.trend.values,
          borderColor: '#2451D6',
          backgroundColor: gradient,
          fill: true,
          tension: 0.4,
          pointRadius: 4,
          pointBackgroundColor: '#2451D6',
          pointBorderColor: '#fff',
          pointBorderWidth: 2,
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          x: { grid: { display: false } },
          y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: gridColor } }
        }
      }
    });
  }

  /* ---- Status breakdown doughnut ---- */
  const statusCtx = document.getElementById('statusChart');
  if (statusCtx) {
    new Chart(statusCtx, {
      type: 'doughnut',
      data: {
        labels: data.status.labels,
        datasets: [{
          data: data.status.values,
          backgroundColor: ['#F5A623', '#2451D6', '#1FAE6E', '#E5484D'],
          borderWidth: 0,
          hoverOffset: 6,
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '68%',
        plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, padding: 14 } } }
      }
    });
  }
})();
