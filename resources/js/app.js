// SecureMind front-end entry file (bundled by Vite).
// Bootstrap gives us the layout/components, Chart.js draws the progress and report charts.
import * as bootstrap from 'bootstrap';
import Chart from 'chart.js/auto';

// Make them available to the small inline scripts inside Blade views.
window.bootstrap = bootstrap;
window.Chart = Chart;

// Default chart font/colour so every chart matches the portal theme.
Chart.defaults.font.family = "'Segoe UI', system-ui, -apple-system, sans-serif";
Chart.defaults.color = '#475569';
