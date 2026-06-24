document.addEventListener('DOMContentLoaded', function () {
    if (typeof Chart === 'undefined') {
        console.error('Chart.js غير محمل');
        return;
    }

    Chart.defaults.global.defaultFontFamily = 'Tahoma, Arial, sans-serif';
    Chart.defaults.global.defaultFontSize = 14;
    Chart.defaults.global.defaultFontColor = '#111827';

    const isSmall = window.innerWidth < 768;

    const projectEl = document.getElementById('projectsChart');

    if (projectEl) {
        new Chart(projectEl, {
            type: 'doughnut',
            data: {
                labels: ['قيد العمل', 'تم الإنجاز'],
                datasets: [{
                    data: [
                        Number(projectEl.dataset.working || 0),
                        Number(projectEl.dataset.completed || 0)
                    ],
                    backgroundColor: ['#f59e0b', '#10b981'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutoutPercentage: 65,
                legend: {
                    position: 'bottom',
                    labels: {
                        fontSize: isSmall ? 13 : 16,
                        fontStyle: 'bold',
                        padding: 18,
                        boxWidth: 16
                    }
                },
                tooltips: {
                    bodyFontSize: 15,
                    titleFontSize: 15
                }
            }
        });
    }

    const proposalEl = document.getElementById('proposalsChart');

    if (proposalEl) {
        new Chart(proposalEl, {
            type: 'bar',
            data: {
                labels: ['جديد', 'مقبول', 'مرفوض', 'تعديل'],
                datasets: [{
                    data: [
                        Number(proposalEl.dataset.pending || 0),
                        Number(proposalEl.dataset.accepted || 0),
                        Number(proposalEl.dataset.rejected || 0),
                        Number(proposalEl.dataset.edit || 0)
                    ],
                    backgroundColor: ['#facc15', '#22c55e', '#ef4444', '#3b82f6'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                legend: {
                    display: false
                },
                tooltips: {
                    bodyFontSize: 15,
                    titleFontSize: 15
                },
                scales: {
                    xAxes: [{
                        ticks: {
                            fontSize: isSmall ? 12 : 15,
                            fontStyle: 'bold'
                        },
                        gridLines: {
                            display: false
                        }
                    }],
                    yAxes: [{
                        ticks: {
                            beginAtZero: true,
                            precision: 0,
                            fontSize: isSmall ? 12 : 14,
                            fontStyle: 'bold'
                        }
                    }]
                }
            }
        });
    }
});