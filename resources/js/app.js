// SecureMind front-end entry file (bundled by Vite).
// Bootstrap gives us the layout/components, Chart.js draws the progress and report charts.
import * as bootstrap from 'bootstrap';
import Chart from 'chart.js/auto';
import { attachPasswordMeters, attachPasswordToggles, crackTime, evaluatePassword } from './password-strength';

// Make them available to the small inline scripts inside Blade views.
window.bootstrap = bootstrap;
window.Chart = Chart;
window.SecureMind = { evaluatePassword, crackTime };

// Default chart font/colour so every chart matches the portal theme.
Chart.defaults.font.family = "'Segoe UI', system-ui, -apple-system, sans-serif";
Chart.defaults.color = '#475569';

document.addEventListener('DOMContentLoaded', () => {
    attachPasswordMeters();
    attachPasswordToggles();
    attachLinkStatusBar();
    attachImageZoom();
});

// ------------------------------------------------------------------
// Simulated links: hovering (or tapping) a .sim-link[data-href] shows the REAL destination in a
// browser-style status bar, exactly like hovering a link in a real email client.
// The links themselves can never be opened.
// ------------------------------------------------------------------
function attachLinkStatusBar() {
    const links = document.querySelectorAll('.sim-link[data-href]');
    if (!links.length) return;

    const bar = document.createElement('div');
    bar.className = 'sim-statusbar';
    bar.setAttribute('role', 'status');
    document.body.appendChild(bar);

    const show = link => {
        bar.innerHTML = '<i class="bi bi-link-45deg"></i> ';
        bar.appendChild(document.createTextNode(link.dataset.href));
        bar.classList.add('visible');
    };
    const hide = () => bar.classList.remove('visible');

    links.forEach(link => {
        link.setAttribute('tabindex', '0');
        link.title = 'Simulated link (cannot be opened). Hover to see where it really goes.';
        link.addEventListener('mouseenter', () => show(link));
        link.addEventListener('mouseleave', hide);
        link.addEventListener('focus', () => show(link));
        link.addEventListener('blur', hide);
        link.addEventListener('click', e => { e.preventDefault(); show(link); setTimeout(hide, 3500); });
    });
}

// ------------------------------------------------------------------
// Click an image with .zoomable to see it full size in a modal.
// ------------------------------------------------------------------
function attachImageZoom() {
    const images = document.querySelectorAll('img.zoomable');
    if (!images.length) return;

    let modal = document.getElementById('imageZoomModal');
    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'imageZoomModal';
        modal.className = 'modal fade';
        modal.tabIndex = -1;
        modal.innerHTML = `
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header py-2">
                        <span class="badge sim-badge">TRAINING SIMULATION</span>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center p-2"><img class="img-fluid" alt=""></div>
                </div>
            </div>`;
        document.body.appendChild(modal);
    }

    const target = modal.querySelector('.modal-body img');
    const instance = bootstrap.Modal.getOrCreateInstance(modal);

    images.forEach(img => {
        img.setAttribute('tabindex', '0');
        img.setAttribute('role', 'button');
        const open = () => {
            target.src = img.src;
            target.alt = img.alt;
            instance.show();
        };
        img.addEventListener('click', open);
        img.addEventListener('keydown', e => { if (e.key === 'Enter') open(); });
    });
}
