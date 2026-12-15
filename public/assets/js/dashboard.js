
document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('revenueChart');

    if (!canvas || typeof Chart === 'undefined') {
        return;
    }

    const labels = evolutionCA.map(function (item) {
        const date = new Date(item.date + 'T00:00:00');

        return date.toLocaleDateString('fr-FR', {
            day: '2-digit',
            month: 'short'
        });
    });

    const valeurs = evolutionCA.map(function (item) {
        return Number(item.total);
    });

    new Chart(canvas, {
        type: 'line',

        data: {
            labels: labels,

            datasets: [{
                label: "Chiffre d'affaires",
                data: valeurs,

                borderColor: '#B81D2A',
                backgroundColor: 'rgba(184, 29, 42, 0.10)',

                borderWidth: 3,
                pointRadius: 4,
                pointHoverRadius: 7,

                pointBackgroundColor: '#B81D2A',
                pointBorderColor: '#FFFFFF',
                pointBorderWidth: 2,

                fill: true,
                tension: 0.4
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            interaction: {
                intersect: false,
                mode: 'index'
            },

            plugins: {
                legend: {
                    display: false
                },

                tooltip: {
                    callbacks: {
                        label: function (context) {
                            return context.parsed.y.toLocaleString('fr-FR') + ' Ar';
                        }
                    }
                }
            },

            scales: {
                y: {
                    beginAtZero: true,

                    ticks: {
                        callback: function (value) {
                            return Number(value).toLocaleString('fr-FR') + ' Ar';
                        }
                    },

                    grid: {
                        color: '#EEE9E7'
                    }
                },

                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

});
