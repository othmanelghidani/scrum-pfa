// Global scripts placeholder (add page-specific JS as needed)
document.addEventListener('DOMContentLoaded', () => {
    // Flash fade-out
    const alert = document.querySelector('.alert');
    if (alert) {
        setTimeout(() => alert.style.display = 'none', 4000);
    }

    // Dashboard charts
    if (window.dashboardData && window.Chart) {
        const { statusLabels, statusValues, projectLabels, projectValues, timelineLabels, timelineValues } = window.dashboardData;

        const palette = [
            'rgba(36,211,238,0.8)',
            'rgba(14,165,233,0.8)',
            'rgba(124,58,237,0.8)',
            'rgba(99,102,241,0.8)',
            'rgba(34,197,94,0.8)',
            'rgba(248,113,113,0.8)',
        ];

        const ctxStatus = document.getElementById('chartStatus');
        if (ctxStatus) {
            new Chart(ctxStatus, {
                type: 'doughnut',
                data: {
                    labels: statusLabels,
                    datasets: [{
                        data: statusValues,
                        backgroundColor: palette,
                        borderWidth: 1,
                        borderColor: 'rgba(255,255,255,0.08)'
                    }]
                },
                options: {
                    plugins: { legend: { position: 'bottom', labels: { color: '#e2e8f0' } } },
                    cutout: '65%'
                }
            });
        }

        const ctxProjects = document.getElementById('chartProjects');
        if (ctxProjects) {
            new Chart(ctxProjects, {
                type: 'bar',
                data: {
                    labels: projectLabels,
                    datasets: [{
                        label: 'Tâches',
                        data: projectValues,
                        backgroundColor: 'rgba(36,211,238,0.35)',
                        borderColor: 'rgba(36,211,238,0.8)',
                        borderWidth: 1,
                        borderRadius: 6
                    }]
                },
                options: {
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { ticks: { color: '#cbd5e1' }, grid: { display: false } },
                        y: { ticks: { color: '#cbd5e1' }, grid: { color: 'rgba(255,255,255,0.05)' } }
                    }
                }
            });
        }

        const ctxTimeline = document.getElementById('chartTimeline');
        if (ctxTimeline) {
            new Chart(ctxTimeline, {
                type: 'line',
                data: {
                    labels: timelineLabels,
                    datasets: [{
                        label: 'Sprints démarrant',
                        data: timelineValues,
                        borderColor: 'rgba(124,58,237,0.8)',
                        backgroundColor: 'rgba(124,58,237,0.2)',
                        tension: 0.35,
                        fill: true,
                        pointRadius: 4,
                        pointBackgroundColor: 'rgba(124,58,237,0.9)'
                    }]
                },
                options: {
                    plugins: { legend: { labels: { color: '#cbd5e1' } } },
                    scales: {
                        x: { ticks: { color: '#cbd5e1' }, grid: { display: false } },
                        y: { ticks: { color: '#cbd5e1' }, grid: { color: 'rgba(255,255,255,0.05)' } }
                    }
                }
            });
        }
    }

    // Mobile menu toggle
    const mobileBtn = document.getElementById('mobileMenuBtn');
    const mobileNav = document.getElementById('mobileNav');
    if (mobileBtn && mobileNav) {
        mobileBtn.addEventListener('click', () => {
            mobileNav.classList.toggle('hidden');
        });
        mobileNav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => mobileNav.classList.add('hidden'));
        });
    }

    // Kanban drag & drop
    const board = document.getElementById('kanbanBoard');
    if (board) {
        let dragged = null;
        const endpoint = board.dataset.endpoint || '';

        board.querySelectorAll('.task-card').forEach(card => {
            card.addEventListener('dragstart', () => {
                dragged = card;
                card.classList.add('ring-2', 'ring-cyan-400');
            });
            card.addEventListener('dragend', () => {
                dragged = null;
                card.classList.remove('ring-2', 'ring-cyan-400');
            });
        });

        board.querySelectorAll('.kanban-column').forEach(col => {
            col.addEventListener('dragover', e => {
                e.preventDefault();
                col.classList.add('border-cyan-400');
            });
            col.addEventListener('dragleave', () => col.classList.remove('border-cyan-400'));
            col.addEventListener('drop', () => {
                col.classList.remove('border-cyan-400');
                if (!dragged) return;
                const status = col.dataset.status;
                col.appendChild(dragged);
                updateCounts(board);
                // Persist status
                if (endpoint) {
                    const form = new FormData();
                    form.append('_action', 'move');
                    form.append('id', dragged.dataset.taskId);
                    form.append('status', status);
                    fetch(endpoint, { method: 'POST', body: form })
                        .then(r => r.ok ? r.json() : Promise.reject())
                        .catch(() => console.warn('Move failed'));
                }
            });
        });
    }
});

function updateCounts(board) {
    board.querySelectorAll('.kanban-column').forEach(col => {
        const count = col.querySelectorAll('.task-card').length;
        const badge = col.querySelector('.task-count');
        if (badge) badge.textContent = count;
    });
}
