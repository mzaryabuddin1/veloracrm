 document.addEventListener("DOMContentLoaded", function () {
  const ctx = document.getElementById("columnChart").getContext("2d");

  // Sample data - Replace this with your actual data
  const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Sept"];
  const values = [60, 100, 150, 350, 250, 200, 80, 100];

  const chartConfig = {
    type: "bar",
    data: {
      labels: months,
      datasets: [
        {
          data: values,
          backgroundColor: "#5b6acf", // Blue columns
          barThickness: "10", // Thin bars
          borderRadius: {
            topLeft: 10, // Rounded top-left corner
            topRight: 10, // Rounded top-right corner
          },
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        x: {
          grid: {
            display: false,
          },
        },
        y: {
          grid: {
            display: false, // Hide the grid lines on the y-axis
          },
          min: 0,
          max: 400,
          ticks: {
            stepSize: 100,
          },
        },
      },
      plugins: {
        title: {
          display: true,
        },
        legend: {
          display: false,
        },
      },
    },
  };

  const myChart = new Chart(ctx, chartConfig);
});
// calender 
document.addEventListener('DOMContentLoaded', function() {
  var calendarEl = document.getElementById('calendar');

  var calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'dayGridMonth',
    initialDate: '2023-07-07',
    headerToolbar: {
      right: 'prev,next today',
      left: 'title',
      center: 'dayGridMonth,timeGridWeek,timeGridDay'
    },
    events: [
      {
        title: 'All Day Event',
        start: '2023-07-02T00:00:00',
        end: '2023-07-05T23:59:59',
        className: 'category-event' // Assign the category class to the event
      },
      {
        title: 'Holiday Event',
        start: '2023-07-25T10:00:00',
        end: '2023-07-27T17:30:00',
        className: 'category-conference'
      },
      {
        title: 'Birthday Event',
        start: '2023-07-18T15:00:00',
        end: '2023-07-19T16:30:00',
        className: 'category-meeting' 
      }
      // Add more events with appropriate categories and class names

    ],
    eventContent: function(arg) {
      function formatEventTime(event) {
        return `${moment(event.start).format('h:mm A')} - ${moment(event.end).format('h:mm A')}`;
      }

      return {
        html: `
          <div class="fc-event-main">
            <div class="fc-event-title">${arg.event.title}</div>
            <div class="fc-event-time">${formatEventTime(arg.event)}</div>
          </div>
        `,
      };
    },
    editable: true, 
    eventMouseEnter: function(info) {
      // Create and show the tooltip
      var tooltip = document.createElement('div');
      tooltip.className = 'fc-event-tooltip';
      tooltip.innerHTML = info.event.title;
      document.body.appendChild(tooltip);

      // Position the tooltip
      var rect = info.el.getBoundingClientRect();
      tooltip.style.top = (rect.top + window.scrollY - tooltip.offsetHeight - 5) + 'px';
      tooltip.style.left = (rect.left + window.scrollX + rect.width / 2 - tooltip.offsetWidth / 2) + 'px';
    },
    eventMouseLeave: function(info) {
      // Remove the tooltip when leaving the event
      var tooltip = document.querySelector('.fc-event-tooltip');
      if (tooltip) {
        document.body.removeChild(tooltip);
      }
    }
  });

  calendar.render();
});

// Donut chart 
const dntctx = document.getElementById('myChart').getContext('2d');
        const data = {
            labels: ["UK (20%)                   654",
                      "Canada (50%)           123",
                        "United (30%)              34",
                        "?(10%)                       136"],
            datasets: [{
                data: [20, 50, 30, 10],
                backgroundColor: [
                    'rgb(244 105 76)',
                    'rgb(91 106 207)',
                    'rgb(65 178 184)',
                    'rgb(181 199 219)'
                ],
                borderWidth: 0
            }]
        };

        const options = {
            responsive: true,
            maintainAspectRatio: false,
            cutoutPercentage: 100,
            plugins: {
                legend: {
                    position: 'left', // Change the position to 'left'
                    align: 'center', // Align the legend items to start (left) side
                    labels: {
                        boxWidth: 10,
                        padding:36.7,
                    },
                },
                tooltip: {
                    enabled: true, // Disable tooltips to hide percentage values
                }
            }
        };
        new Chart(dntctx, {
            type: 'doughnut', // Use pie chart type instead of doughnut
            data: data,
            options: options,
            responsive: true,
        });
        // map chart code 
        am5.ready(function() {
          // Create root element
          var root = am5.Root.new("chartdiv");
          root._logo.dispose();
    
          // Set themes
          root.setThemes([
            am5themes_Animated.new(root)
          ]);
    
          // Create the map chart
          var chart = root.container.children.push(am5map.MapChart.new(root, {
            panX: "translateX",
            panY: "translateY",
            projection: am5map.geoEquirectangular()
          }));
    
          // Create main polygon series for countries
          var polygonSeries = chart.series.push(am5map.MapPolygonSeries.new(root, {
            geoJSON: am5geodata_worldLow,
            exclude: ["AQ"]
          }));
    
        // GeoJSON data
        var cities = {
          "type": "FeatureCollection",
          "features": [
            {
              "type": "Feature",
              "properties": { "name": "Sydney" },
              "geometry": { "type": "Point", "coordinates": [151.209900, -33.865143] }
            },
            {
              "type": "Feature",
              "properties": { "name": "Tokyo" },
              "geometry": { "type": "Point", "coordinates": [139.691706, 35.689487] }
            },
            {
              "type": "Feature",
              "properties": { "name": "Paris" },
              "geometry": { "type": "Point", "coordinates": [2.352222, 48.856613] }
            },
            {
              "type": "Feature",
              "properties": { "name": "Cairo" },
              "geometry": { "type": "Point", "coordinates": [31.235712, 30.044420] }
            },
            {
              "type": "Feature",
              "properties": { "name": "Dubai" },
              "geometry": { "type": "Point", "coordinates": [55.270783, 25.204849] }
            },
            {
              "type": "Feature",
              "properties": { "name": "San Francisco" },
              "geometry": { "type": "Point", "coordinates": [-122.419416, 37.774929] }
            },
            {
              "type": "Feature",
              "properties": { "name": "Berlin" },
              "geometry": { "type": "Point", "coordinates": [13.404954, 52.520008] }
            },
            {
              "type": "Feature",
              "properties": { "name": "Moscow" },
              "geometry": { "type": "Point", "coordinates": [37.617300, 55.755825] }
            },
            {
              "type": "Feature",
              "properties": { "name": "Rio de Janeiro" },
              "geometry": { "type": "Point", "coordinates": [-43.172897, -22.906847] }
            },
            {
              "type": "Feature",
              "properties": { "name": "Los Angeles" },
              "geometry": { "type": "Point", "coordinates": [-118.243683, 34.052235] }
            },
            {
              "type": "Feature",
              "properties": { "name": "Shanghai" },
              "geometry": { "type": "Point", "coordinates": [121.473701, 31.230416] }
            },
            {
              "type": "Feature",
              "properties": { "name": "Mumbai" },
              "geometry": { "type": "Point", "coordinates": [72.877656, 19.076090] }
            },
            {
              "type": "Feature",
              "properties": { "name": "Toronto" },
              "geometry": { "type": "Point", "coordinates": [-79.383186, 43.653225] }
            },
            {
              "type": "Feature",
              "properties": { "name": "São Paulo" },
              "geometry": { "type": "Point", "coordinates": [-46.633308, -23.550520] }
            }
          ]
        };
        
        // Create point series
              var pointSeries = chart.series.push(
                am5map.MapPointSeries.new(root, {
                  geoJSON: cities
                })
              );

            pointSeries.bullets.push(function() {
              return am5.Bullet.new(root, {
                sprite: am5.Circle.new(root, {
                  radius: 5,
                  fill: am5.color("#f4694c")
                })
          });
        });
           
          // Set the fill color for all map areas
          polygonSeries.mapPolygons.template.set("fill", am5.color("#29aae3"));
    
          // Set the fill color for selected areas
          polygonSeries.mapPolygons.template.states.create("active", {
            fill: am5.color("#FF5733")
          });
    
          // Set the fill color for hovered areas
          polygonSeries.mapPolygons.template.states.create("hover", {
            fill: am5.color("#000")
          });
    
          polygonSeries.mapPolygons.template.setAll({
            tooltipText: "{name}",
            toggleKey: "active",
            interactive: true
          });
    
          // US Series
          // Create main polygon series for countries
          var polygonSeriesUS = chart.series.push(am5map.MapPolygonSeries.new(root, {
            geoJSON: am5geodata_chinaLow
          }));
    
          // Set the fill color for all map areas in the US
          polygonSeriesUS.mapPolygons.template.set("fill", am5.color("#000"));
    
          // Set the fill color for selected areas in the US
          polygonSeriesUS.mapPolygons.template.states.create("active", {
            fill: am5.color("#f4694c")
          });
    
          // Set the fill color for hovered areas in the US
          polygonSeriesUS.mapPolygons.template.states.create("hover", {
            fill: am5.color("#FF6600")
          });
    
          polygonSeriesUS.mapPolygons.template.setAll({
            tooltipText: "{name}",
            toggleKey: "active",
            interactive: true
          });

          // Make stuff animate on load
          chart.appear(1000, 100);
    
        });

// filter button active bg 
document.addEventListener("DOMContentLoaded", function () {
  const buttons = document.querySelectorAll(".filter-button");

  buttons.forEach(button => {
    button.addEventListener("click", function () {
      // Remove 'active' class from all buttons
      buttons.forEach(btn => btn.classList.remove("filteractive"));
      
      // Add 'active' class to the clicked button
      this.classList.add("filteractive");
    });
  });
});

// data Table code 

$(document).ready(function () {
  const table = $('#myTable').DataTable({
    paging: true,
    ordering: false,
    responsive: {
      breakpoints: [
        { name: 'desktop', width: Infinity }, // No maximum width
        { name: 'tablet-l', width: 1024 },    // 1024px and down
        { name: 'tablet-p', width: 768 },     // 768px and down
        { name: 'mobile', width: 480 }   
      ],
    },
    select: {
      style: 'os',
      selector: 'td:not(:first-child)',
    },
    order: [[1, 'asc']],
    language: {
      lengthMenu: 'Rows per page: _MENU_', // Change the label here
      searchPlaceholder: "Search by name, email or username", // Replace with your desired placeholder text
    },
  });

  // Handle the "select all" checkbox click
  $('#selectAll').on('click', function () {
    const checked = this.checked;
    table.rows({ search: 'applied' }).every(function () {
      const row = this.node();
      $('input[type="checkbox"]', row).prop('checked', checked);
    });
    table.rows({ search: 'applied' }).select(checked);
  });

  // Handle individual row checkbox click
  $('#myTable tbody').on('click', 'input[type="checkbox"]', function (e) {
    const tr = $(this).closest('tr');
    const checked = this.checked;
    if (checked) {
      table.row(tr).select();
    } else {
      table.row(tr).deselect();
    }
  });

  // Disable DataTable row selection on click outside checkboxes
  $('#myTable tbody').on('click', 'tr', function (e) {
    const checkbox = $(this).find('input[type="checkbox"]');
    if (e.target !== checkbox[0]) {
      checkbox.prop('checked', !checkbox.prop('checked'));
    }
  });

  // Handle clicks on the table body to deselect rows and uncheck "select all" checkbox
  $('#myTable').on('click', 'tbody', function (e) {
    const target = e.target;
    // Check if the clicked element is an input checkbox
    if (target.tagName === 'INPUT' && target.type === 'checkbox') {
      // Individual row checkbox was clicked, do nothing
      return;
    }

    // Deselect all rows and uncheck "select all" checkbox
    const checked = $('#selectAll').prop('checked');
    if (checked) {
      $('#selectAll').prop('checked', false);
      table.rows({ search: 'applied' }).deselect();
    }

    // Uncheck all individual row checkboxes
    $('#myTable tbody input[type="checkbox"]').prop('checked', false);
  });

  // Handle button clicks to filter the table based on the data-id attribute
  $('.filter-button').on('click', function () {
    const id = $(this).data('id');
    // Filter based on the data-id attribute or show all users
    const searchValue = (id === 'all') ? '' : id;
    table.column(6).search(searchValue).draw(); // Assuming the column index is 2 (0-based index) for the customer column
  });

  // Handle row delete button click
  $('#myTable tbody').on('click', '.delete-button', function (e) {
    const tr = $(this).closest('tr');
    // Remove the row from the DataTable and redraw
    table.row(tr).remove().draw();
  });

});

