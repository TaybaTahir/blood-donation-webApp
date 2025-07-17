document.addEventListener("DOMContentLoaded", function () {
    const months = window.chartMonths || ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul','Aug','Sep','Oct','Nov','Dec'];
    const total = window.chartTotal || [0, 0, 0, 0, 0, 0, 0];
    const pending = window.chartPending || [0, 0, 0, 0, 0, 0, 0];
    const accepted = window.chartAccepted || [0, 0, 0, 0, 0, 0, 0];
    const rejected = window.chartRejected || [0, 0, 0, 0, 0, 0, 0];
    const donationCounts = window.chartDonations || [0, 0, 0, 0, 0, 0, 0]; // ✅ Fixed
    console.log('Approval Chart Data:', window.regularApprovalChartData);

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
                        },
                    }],
                    yAxes: [{
                        display: true,
                        scaleLabel: {
                            display: true,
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

    createChart("totalChart", "Total Requests", total, "#7e3af2");
    createChart("pendingChart", "Pending Requests", pending, "#f6ad55");
    createChart("acceptedChart", "Accepted Requests", accepted, "#0694a2");
    createChart("rejectedChart", "Rejected Requests", rejected, "#f56565");
    createChart("donationCounts", "Total Donations", donationCounts, "#1c64f2"); // ✅ Corrected
});
