






// // ATTENDANCE CHART+
// var trendOptions = {
//     series: [
//         { name: 'Present', data: [600, 300, 300, 700, 400, 600, 600], color: '#f37021' }, // Orange
//         { name: 'Late', data: [50, 40, 50, 40, 30, 80, 70], color: '#004b67' },         // Dark Blue
//         { name: 'Absent', data: [80, 100, 130, 90, 130, 100, 130], color: '#ffcc00' }   // Yellow
//     ],
//     chart: {
//         type: 'bar',
//         height: 350,
//         stacked: true, // THIS IS THE KEY FEATURE
//         toolbar: { show: false },
//         foreColor: '#ffffff',
//     },
//     plotOptions: {
//         bar: {
//             horizontal: false,
//             columnWidth: '30%', // Makes bars thin like in your image
//             borderRadius: 4     // Gives that soft look
//         },
//     },
//     xaxis: {
//         categories: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
//         axisBorder: { show: false },
//     },

//     legend: {
//         position: 'top',
//         horizontalAlign: 'right',
//         labels: {
//             colors: '#ffffff'
//         }
//     },

//     tooltip: {
//         theme: 'dark'
//     },
//     grid: {
//         borderColor: '#333' // Subtle lines instead of bright white ones
//     }
// };

var trendChart = new ApexCharts(document.querySelector("#attendance-bar-chart"), trendOptions);
trendChart.render();