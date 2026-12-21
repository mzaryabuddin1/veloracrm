// document.addEventListener("DOMContentLoaded", function () {
//   const ctx = document.getElementById("columnChart").getContext("2d");

//   // Sample data - Replace this with your actual data
//   const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sept", "Oct", "Nov", "Dec"];
//   const values = [10,20,30,40,50,60,70,80,90,100,110,120];

//   const chartConfig = {
//     type: "bar",
//     data: {
//       labels: months,
//       datasets: [
//         {
//           data: values,
//           backgroundColor: "#5b6acf", // Blue columns
//           barThickness: "10", // Thin bars
//           borderRadius: {
//             topLeft: 10, // Rounded top-left corner
//             topRight: 10, // Rounded top-right corner
//           },
//         },
//       ],
//     },
//     options: {
//       responsive: true,
//       maintainAspectRatio: false,
//       scales: {
//         x: {
//           grid: {
//             display: false,
//           },
//         },
//         y: {
//           grid: {
//             display: false, // Hide the grid lines on the y-axis
//           },
//           min: 0,
//           max: 400,
//           ticks: {
//             stepSize: 100,
//           },
//         },
//       },
//       plugins: {
//         title: {
//           display: true,
//         },
//         legend: {
//           display: false,
//         },
//       },
//     },
//   };

//   const myChart = new Chart(ctx, chartConfig);
// });
// calender 
// document.addEventListener('DOMContentLoaded', function() {
//   var calendarEl = document.getElementById('calendar');

//   var calendar = new FullCalendar.Calendar(calendarEl, {
//     height: 700,
//     initialView: 'dayGridMonth',
//     initialDate: '2023-07-07',
//     headerToolbar: {
//       right: 'prev,next today',
//       left: 'title',
//       center: 'dayGridMonth,timeGridWeek,timeGridDay'
//     },
//     events: [
//       {
//         title: 'All Day Event',
//         start: '2023-07-02T00:00:00',
//         end: '2023-07-05T23:59:59',
//         className: 'category-event' // Assign the category class to the event
//       },
//       {
//         title: 'Holiday Event',
//         start: '2023-07-25T10:00:00',
//         end: '2023-07-27T17:30:00',
//         className: 'category-conference'
//       },
//       {
//         title: 'Birthday Event',
//         start: '2023-07-18T15:00:00',
//         end: '2023-07-19T16:30:00',
//         className: 'category-meeting' 
//       }
//       // Add more events with appropriate categories and class names

//     ],
//     eventContent: function(arg) {
//       function formatEventTime(event) {
//         return `${moment(event.start).format('h:mm A')} - ${moment(event.end).format('h:mm A')}`;
//       }

//       return {
//         html: `
//           <div class="fc-event-main">
//             <div class="fc-event-title">${arg.event.title}</div>
//             <div class="fc-event-time">${formatEventTime(arg.event)}</div>
//           </div>
//         `,
//       };
//     },
//     editable: true, 
//     eventMouseEnter: function(info) {
//       // Create and show the tooltip
//       var tooltip = document.createElement('div');
//       tooltip.className = 'fc-event-tooltip';
//       tooltip.innerHTML = info.event.title;
//       document.body.appendChild(tooltip);

//       // Position the tooltip
//       var rect = info.el.getBoundingClientRect();
//       tooltip.style.top = (rect.top + window.scrollY - tooltip.offsetHeight - 5) + 'px';
//       tooltip.style.left = (rect.left + window.scrollX + rect.width / 2 - tooltip.offsetWidth / 2) + 'px';
//     },
//     eventMouseLeave: function(info) {
//       // Remove the tooltip when leaving the event
//       var tooltip = document.querySelector('.fc-event-tooltip');
//       if (tooltip) {
//         document.body.removeChild(tooltip);
//       }
//     }
//   });

//   calendar.render();
// });

// amchart
var options1 = {
  chart: {
    height: 180,
    type: "radialBar",
  },
  series: [50, 81, 91],
  plotOptions: {
    radialBar: {
      dataLabels: {
        total: {
          show: true,
          fontSize: '14px',
          label: 'Leads'
        }
      }
    }
  },
  stroke: {
    lineCap: "round",
  },
  labels: ['Leads', 'Actioned', 'Unactioned']
};

new ApexCharts(document.querySelector("#chart1"), options1).render();


// data Table code 
$(document).ready(function () {
  const table = $('#myTable').DataTable({
    paging: true,
    ordering: true,
    dom: 'Bfrtip',
    buttons: [
      'copy', 'csv', 'print', 'colvis', "pageLength"
    ],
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
    }  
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
  
});
