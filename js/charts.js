document.addEventListener('DOMContentLoaded', function() {
    const canvas = document.getElementById('causesChart');
    if (canvas) {
        const ctx = canvas.getContext('2d');
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Intensive Agriculture', 'Deforestation', 'Overgrazing', 'Urbanization', 'Chemical Overuse'],
                datasets: [{
                    data: [30, 25, 20, 15, 10],
                    backgroundColor: ['#ff6b6b', '#4ecdc4', '#45b7d1', '#96ceb4', '#ffeaa7'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { font: { size: 12 } }
                    },
                    title: {
                        display: true,
                        text: 'Global Causes of Soil Degradation',
                        font: { size: 16 }
                    }
                }
            }
        });
    }
});