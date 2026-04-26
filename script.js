const barcodeInput = document.getElementById('barcodeInput');
document.addEventListener('click', () => barcodeInput.focus());

barcodeInput.addEventListener('keydown', (e) => {
    if (e.key === 'Enter') {
        processScan(barcodeInput.value);
        barcodeInput.value = '';
    }
});

function processScan(id) {
    fetch('process_attendance.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'academic_id=' + id
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            document.getElementById('studentName').innerText = data.name;
            document.getElementById('studentId').innerText = data.id;
            document.getElementById('scanTime').innerText = data.time;
            document.getElementById('studentImg').src = data.photo;
            document.getElementById('statusMsg').style.display = 'block';
            updateStats(data.stats);
        } else { alert(data.message); }
    });
}

function updateStats(stats) {
    document.getElementById('statTotal').innerText = stats.total;
    document.getElementById('statPresent').innerText = stats.present;
    document.getElementById('statAbsent').innerText = stats.absent;
    updateChart(stats.present, stats.absent);
}

let myChart;
function updateChart(p, a) {
    const ctx = document.getElementById('attendanceChart').getContext('2d');
    if (myChart) myChart.destroy();
    myChart = new Chart(ctx, {
        type: 'doughnut',
        data: { labels: ['حاضر', 'غائب'], datasets: [{ data: [p, a], backgroundColor: ['#2e7d32', '#c62828'] }] }
    });
}
