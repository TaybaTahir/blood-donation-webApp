document.addEventListener("DOMContentLoaded", function () {
    const approvalData = window.regularApprovalChartData || [];

    // Sum all pending, approved, rejected counts from all days
    let totalPending = 0, totalApproved = 0, totalRejected = 0;

    approvalData.forEach(item => {
        totalPending += item.pending;
        totalApproved += item.approved;
        totalRejected += item.rejected;
    });

    const ctx = document.getElementById("regularApprovalChart");

    if (ctx) {
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Approved', 'Rejected'],
                datasets: [{
                    data: [totalPending, totalApproved, totalRejected],
                    backgroundColor: ['#0694a2', '#1c64f2', '#7e3af2'],
                }]
            },
            options: {
                responsive: true,
                cutoutPercentage:70,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    title: {
                        display: true,
                        text: 'Regular Blood Request Approvals (All Time)'
                    }
                }
            }
        });
    }
});
