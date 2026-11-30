document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('tempChart').getContext('2d');
    const tempChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [57, 43], // 57% ocupado, 43% restante para completar el círculo
                backgroundColor: ['#dc2626', '#f3f4f6'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '75%', // Hace que el anillo sea delgado y elegante
            plugins: {
                legend: { display: false },
                tooltip: { enabled: false }
            }
        }
    });
});