
if (typeof window.toggleSidebar !== 'function') {
    window.toggleSidebar = function() {
        const sidebar = document.getElementById("sidebar");
        if (sidebar) sidebar.classList.toggle("closed");
    };
}

const chartEl = document.getElementById('chart');
if (chartEl && typeof Chart !== 'undefined') {
    new Chart(chartEl, {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [45, 35, 50, 30, 55, 50],
                backgroundColor: [
                    '#4ade80',
                    '#f59e0b',
                    '#60a5fa',
                    '#22d3ee',
                    '#e879f9',
                    '#fde047'
                ],
                borderWidth: 5,
                borderRadius: 6,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: { display: false }
            }
        }
    });
}

const monthYear = document.getElementById("monthYear");
const calendarDays = document.getElementById("calendarDays");
const prevMonth = document.getElementById("prevMonth");
const nextMonth = document.getElementById("nextMonth");

if (monthYear && calendarDays && prevMonth && nextMonth) {
    let currentDate = new Date();

    function renderCalendar(date) {
        const year = date.getFullYear();
        const month = date.getMonth();

        const firstDay = new Date(year, month, 1).getDay();
        const lastDate = new Date(year, month + 1, 0).getDate();

        monthYear.textContent = date.toLocaleString("default", {
            month: "long",
            year: "numeric"
        });

        calendarDays.innerHTML = "";

        // Empty cells before first day
        for (let i = 0; i < firstDay; i++) {
            const emptyDiv = document.createElement("div");
            emptyDiv.classList.add("other-month");
            calendarDays.appendChild(emptyDiv);
        }

        // Actual days
        for (let day = 1; day <= lastDate; day++) {
            const dayDiv = document.createElement("div");
            dayDiv.textContent = day;

            const today = new Date();
            if (
                day === today.getDate() &&
                month === today.getMonth() &&
                year === today.getFullYear()
            ) {
                dayDiv.classList.add("today");
            }

            calendarDays.appendChild(dayDiv);
        }
    }

    prevMonth.addEventListener("click", () => {
        currentDate.setMonth(currentDate.getMonth() - 1);
        renderCalendar(currentDate);
    });

    nextMonth.addEventListener("click", () => {
        currentDate.setMonth(currentDate.getMonth() + 1);
        renderCalendar(currentDate);
    });

    renderCalendar(currentDate);
}

// DONUT
const donutEl = document.getElementById("donutChart");
if (donutEl && typeof Chart !== 'undefined') {
    new Chart(donutEl, {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [100, 60, 40],
                backgroundColor: ['#7c3aed','#f97316','#facc15'],
                borderWidth:5,
                borderColor:'#fff'
            }]
        },
        options:{cutout:'70%',plugins:{legend:{display:false}}}
    });
}

// BAR
const barEl = document.getElementById("barChart");
if (barEl && typeof Chart !== 'undefined') {
    new Chart(barEl, {
        type:'bar',
        data:{
            labels:['Sep','Oct','Nov','Dec','Jan'],
            datasets:[
                {label:'Net salary',data:[400,450,420,480,460],backgroundColor:'#7c3aed'},
                {label:'Tax',data:[100,120,90,130,110],backgroundColor:'#f97316'},
                {label:'Loan',data:[80,70,60,90,85],backgroundColor:'#facc15'}
            ]
        },
        options:{responsive:true,plugins:{legend:{position:'bottom'}}}
    });
}

// AREA
const areaEl = document.getElementById("areaChart");
if (areaEl && typeof Chart !== 'undefined') {
    new Chart(areaEl, {
        type:'line',
        data:{
            labels:['Sep','Oct','Nov','Dec','Jan'],
            datasets:[{
                data:[2000000,3000000,4500000,7000000,11800000],
                fill:true,
                backgroundColor:'rgba(124,58,237,0.2)',
                borderColor:'#7c3aed',
                tension:0.4
            }]
        },
        options:{plugins:{legend:{display:false}}}
    });
}
document.querySelectorAll(".dropdown-toggle").forEach(function(menu){
    
    menu.addEventListener("click", function(){
        
        this.parentElement.classList.toggle("active");

    });

});

