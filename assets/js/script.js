document.addEventListener('DOMContentLoaded', function () {

    // Chart colors
    const chartColors = [
        '#2563EB', // Blue
        '#059669', // Green
        '#DC2626', // Red
        '#8B5CF6', // Purple
        '#06B6D4'  // Cyan
    ];

    // Chart font settings
    Chart.defaults.font.family = "'Inter', Arial, sans-serif";
    Chart.defaults.color = '#64748b';

    // Category chart
    const miniCtx = document.getElementById('miniChart');
    if (miniCtx && typeof chartLabels !== 'undefined') {
        new Chart(miniCtx, {
            type: 'doughnut', // This makes it a circle with a hole in the middle
            data: {
                labels: chartLabels, // The names of categories (like Food, Rent)
                datasets: [{
                    data: chartData, // The money amounts
                    backgroundColor: chartColors,
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right', // Put the labels on the right side
                        labels: { boxWidth: 10, usePointStyle: true }
                    }
                },
                cutout: '70%'
            }
        });
    }

    // Income vs Expenses chart
    const barCtx = document.getElementById('barChart');
    if (barCtx && typeof barLabels !== 'undefined') {
        new Chart(barCtx, {
            type: 'bar', // This makes it a bar graph
            data: {
                labels: barLabels, // The months (Jan, Feb, Mar...)
                datasets: [
                    {
                        label: 'Income', // Money coming in
                        data: incomeValues,
                        backgroundColor: '#2563EB', // Blue
                        borderRadius: 6
                    },
                    {
                        label: 'Expenses', // Money going out
                        data: expenseValues,
                        backgroundColor: '#DC2626', // Red
                        borderRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true, // Start counting from 0
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        grid: { display: false } // Hide the vertical grid lines
                    }
                }
            }
        });
    }



    // Autocomplete search
    const searchInput = document.getElementById('searchInput');
    const searchSuggestions = document.getElementById('searchSuggestions');

    if (searchInput && searchSuggestions) {
        searchInput.addEventListener('input', function () {
            const query = this.value.trim();

            if (query.length < 2) {
                searchSuggestions.style.display = 'none';
                return;
            }

            // Fetch suggestions
            fetch(`suggest.php?q=${encodeURIComponent(query)}`)
                .then(response => response.json()) // We expect a list of names back
                .then(data => {
                    searchSuggestions.innerHTML = '';

                    // Show suggestions
                    if (data.length > 0) {
                        data.forEach(item => {
                            const div = document.createElement('div');
                            div.textContent = item.label;

                            // Make it look nice
                            div.style.padding = '12px 16px';
                            div.style.cursor = 'pointer';
                            div.style.borderBottom = '1px solid #f1f5f9';
                            div.style.color = '#1e293b';

                            // Change color when mouse moves over it
                            div.onmouseover = function () { this.style.backgroundColor = '#f8fafc'; };
                            div.onmouseout = function () { this.style.backgroundColor = 'transparent'; };

                            // When clicked, put the text in the box and hide the list
                            div.onclick = function () {
                                searchInput.value = item.value;
                                searchSuggestions.style.display = 'none';
                            };

                            searchSuggestions.appendChild(div);
                        });
                        searchSuggestions.style.display = 'block';
                    } else {
                        searchSuggestions.style.display = 'none';
                    }
                })
                .catch(err => {
                    console.error('Search error:', err);
                });
        });

        // Hide suggestions on click outside
        document.addEventListener('click', function (e) {
            if (e.target !== searchInput && e.target !== searchSuggestions) {
                searchSuggestions.style.display = 'none';
            }
        });
    }
});
