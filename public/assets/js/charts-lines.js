document.addEventListener("DOMContentLoaded", function () {
    const months = window.chartMonths || ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul','Aug','Sep','Oct','Nov','Dec'];
    const total = window.chartTotal || [43, 48, 40, 54, 67, 73, 70];
    const pending = window.chartPending || [20, 18, 22, 25, 30, 32, 28];
    const accepted = window.chartAccepted || [15, 20, 18, 23, 27, 30, 33];
    const rejected = window.chartRejected || [8, 10, 12, 6, 10, 11, 9];

    const createChart = (ctxId, label, data, color) => {
        const ctx = document.getElementById(ctxId);
        if (!ctx) return;

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: label,
                    backgroundColor: color,
                    borderColor: color,
                    data: data,
                    fill: false,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                legend: {
                    display: false,
                },
                tooltips: {
                    mode: 'index',
                    intersect: false,
                },
                hover: {
                    mode: 'nearest',
                    intersect: true,
                },
                scales: {
                    xAxes: [{
                        display: true,
                        scaleLabel: {
                            display: true,
                            labelString: 'Month',
                        },
                    }],
                    yAxes: [{
                        display: true,
                        scaleLabel: {
                            display: true,
                            labelString: 'Count',
                        },
                        ticks: {
                            beginAtZero: true,
                            precision: 0,
                        },
                    }],
                },
            },
        });
    };

    createChart("totalChart", "Total Requests", total, "#0694a2");
    createChart("pendingChart", "Pending Requests", pending, "#f6ad55");
    createChart("acceptedChart", "Accepted Requests", accepted, "#48bb78");
    createChart("rejectedChart", "Rejected Requests", rejected, "#f56565");
});
