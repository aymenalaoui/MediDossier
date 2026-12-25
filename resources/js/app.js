import * as bootstrap from 'bootstrap';
import Chart from 'chart.js/auto';
import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap-icons/font/bootstrap-icons.css';
import '../css/app.css';

// Menu mobile
document.querySelectorAll('[data-menu]').forEach(el => el.addEventListener('click', () => document.body.classList.toggle('menu-open')));

// Notifications Toast
document.querySelectorAll('.toast').forEach(el => new bootstrap.Toast(el, { delay: 4500 }).show());

// Modale de confirmation : tout formulaire avec data-confirm
const modalEl = document.getElementById('confirmModal');
if (modalEl) {
    const modal = new bootstrap.Modal(modalEl);
    let cible = null;
    document.querySelectorAll('form[data-confirm]').forEach(form => form.addEventListener('submit', e => {
        e.preventDefault();
        cible = form;
        modalEl.querySelector('.modal-body').textContent = form.dataset.confirm;
        modal.show();
    }));
    modalEl.querySelector('[data-ok]').addEventListener('click', () => cible?.submit());
}

document.querySelectorAll('[data-print]').forEach(b => b.addEventListener('click', () => window.print()));

// Lignes de médicaments dynamiques
const lignes = document.getElementById('lignes');
if (lignes) {
    let index = lignes.children.length;
    document.getElementById('ajouter-ligne').addEventListener('click', () => {
        const html = document.getElementById('modele-ligne').innerHTML.replaceAll('__i__', index++);
        lignes.insertAdjacentHTML('beforeend', html);
    });
    lignes.addEventListener('click', e => {
        if (e.target.closest('[data-retirer]') && lignes.children.length > 1) e.target.closest('.ligne').remove();
    });
}

// Graphiques : <canvas data-chart='{"type":"bar","labels":[],"valeurs":[]}'>
const couleurs = ['#1769c2', '#0fb5ae', '#22a565', '#d9485f', '#f0a202'];
document.querySelectorAll('canvas[data-chart]').forEach(canvas => {
    const d = JSON.parse(canvas.dataset.chart);
    const rond = d.type === 'doughnut';
    new Chart(canvas, {
        type: d.type,
        data: { labels: d.labels, datasets: [{ label: d.label, data: d.valeurs, backgroundColor: rond ? couleurs : '#1769c2', borderRadius: rond ? 0 : 7, maxBarThickness: 34 }] },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: rond, position: 'bottom' } },
            scales: rond ? {} : { y: { beginAtZero: true, ticks: { precision: 0 } }, x: { grid: { display: false } } },
        },
    });
});
