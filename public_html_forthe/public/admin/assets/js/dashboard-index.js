document.addEventListener('DOMContentLoaded', function () {

    ////////////////// Project Stage Chart //////////////////

    const stageChart = document.getElementById('projectsByStageChart');

    if (stageChart) {
        new Chart(stageChart, {
            type: 'bar',
            data: {
                labels: window.projectStageLabels || [],
                datasets: [{
                    label: 'Projects',
                    data: window.projectStageValues || [],
                    backgroundColor: '#93c5fd',
                    borderColor: '#38bdf8',
                    borderWidth: 1,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        callbacks: {
                            afterLabel: function (context) {
                                let stage = context.label;
                                let projects = window.stageProjects?.[stage] || [];

                                return projects.length ? projects : ['No project found'];
                            }
                        }
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    }


    ////////////////// Project Type Chart //////////////////

    const typeChart = document.getElementById('projectsByTypeChart');

    if (typeChart) {
        new Chart(typeChart, {
            type: 'doughnut',
            data: {
                labels: window.projectTypeLabels || [],
                datasets: [{
                    label: 'Projects',
                    data: window.projectTypeValues || [],
                 backgroundColor: window.projectTypeLabels.map(function(type) {
                    if (type === 'EC') return '#3b82f6';   // Blue
                    if (type === 'CTO') return '#f59e0b';  // Orange
                    if (type === 'CTE') return '#50b72a';  // Green
                    return '#6c757d';
                }),
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        position: 'top'
                    },

                    tooltip: {
                        callbacks: {
                            afterLabel: function (context) {
                                let type = context.label;
                                let projects = window.typeProjects?.[type] || [];

                                return projects.length ? projects : ['No project found'];
                            }
                        }
                    }
                }
            }
        });
    }

});