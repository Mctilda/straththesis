@include('layouts.chartcss') 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrator Dashboard</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://d3js.org/d3.v5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/d3-cloud/1.2.5/d3.layout.cloud.min.js"></script>
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }
        .navbar {
            background-color: #014a7f; /* Strathmore Blue */
        }
        .navbar a {
            color: white;
        }
        .content-section {
            padding: 20px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            background-color: white;
            margin-top: 10px;
        }
        .metrics {
            list-style: none;
            padding: 0;
            margin-top: 20px;
            background-color: #e9ecef;
            border-radius: 5px;
            padding: 15px;
        }
        .metrics li {
            padding: 10px;
            border-bottom: 1px solid #dee2e6;
        }
        .metrics li:last-child {
            border-bottom: none;
        }
        canvas {
            margin: 20px 0;
        }
        .nav-link.active {
            background-color: #cc0000; /* Strathmore Red */
            color: white;
        }
        #sidebar {
            background-color: #014a7f;
            min-height: 100vh;
            padding-top: 20px;
        }
        #sidebar .nav-link {
            color: white;
        }
        #sidebar .nav-link:hover {
            background-color: #cc0000;
        }
        .kpi-card {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-bottom: 20px;
            transition: transform 0.3s ease-in-out;
        }
        .kpi-card:hover {
            transform: translateY(-5px);
        }
        .kpi-title {
            font-size: 1rem;
            color: #6c757d;
            margin-bottom: 10px;
        }
        .kpi-value {
            font-size: 2rem;
            font-weight: bold;
            color: #014a7f;
        }
    </style>
    <script type="text/javascript">
        function showDiv1() {
            document.getElementById('div1').style.display = 'block';
            document.getElementById('div2').style.display = 'none';
        }
                function showDiv2() {
            document.getElementById('div2').style.display = 'block';
            document.getElementById('div1').style.display = 'none';
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/anychart/dist/js/anychart-bundle.min.js"></script>
  <script src='https://cdn.plot.ly/plotly-2.35.2.min.js'></script>
      <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="#" onclick="showContent('landing')">
                                Landing Page
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" onclick="showContent('programs')">
                                Program/Course Info
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" onclick="showContent('students')">
                                Student Info
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" onclick="showContent('examiners')">
                                Examiner Info
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('dashboard') }}" >
                                Go Home
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Administrator Dashboard</h1>
                </div>

                <div id="landing" class="content-section">
                    <h3>Overall Analytics</h3>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="kpi-card" onclick="showDiv1();">
                                <div class="kpi-title">Total Enrolled</div>
                                <div class="kpi-value">1,200</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="kpi-card">
                                <div class="kpi-title">Total Courses</div>
                                <div class="kpi-value">150</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="kpi-card">
                                <div class="kpi-title">Total Professors</div>
                                <div class="kpi-value">200</div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="kpi-card" onclick="showDiv2();">
                                <div class="kpi-title">Total Thesis</div>
                                <div class="kpi-value">1,000</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="kpi-card">
                                <div class="kpi-title">Total Approved</div>
                                <div class="kpi-value">800</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="kpi-card">
                                <div class="kpi-title">Total Rejected</div>
                                <div class="kpi-value">200</div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12" style="display: none;" id="div1">
                            <canvas id="enrolledStudents"></canvas>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12" style="display: none;" id="div2">
                            <canvas id="thesisTopics"></canvas>
                        </div>
                    </div>
                </div>

                <div id="programs" class="content-section" style="display:none;">
                    <h3>Program/Course Information</h3>
                    <div class="row">
                        <div class="col-md-6">
                            <canvas id="studentsPerProgram2"></canvas>
                        </div>
                        <div class="col-md-6">
                            <canvas id="thesisPerProgram"></canvas>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <canvas id="programStatus"></canvas>
                        </div>
                        <div class="col-md-6">
                            <canvas id="approvedDisapprovedThesis"></canvas>
                        </div>
                    </div>
                </div>

                <div id="students" class="content-section" style="display:none;">
                    <h3>Student Information</h3>
                    <div class="row">
                        <div class="col-md-6">
                            <canvas id="progressTracking"></canvas>
                        </div>
                                                <div class="col-md-6">
                            <canvas id="passedFailed"></canvas>
                        </div>
                    </div>
                    <div class="row">
                        <h4>Word Cloud (2023-2024)</h4>
                        <br>
                        <div class="col-md-12">
                            <div id="wordCloud"></div>
                        </div>
                    </div>
                </div>

                <div id="examiners" class="content-section" style="display:none;">
                    <h3>Examiner/Professor Information</h3>
<div class="row" style="display: flex; justify-content: center;">
  <div class="col-md-12" style="display: flex; justify-content: center;">
    <div id="myDiv" style="width: 80%;"></div>
  </div>
</div>

                    <div class="row">
                                                <div class="col-md-6">
                            <canvas id="examinerDuration"></canvas>
                        </div>
                        <div class="col-md-6">
                            <canvas id="responseTime"></canvas>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
   <script>
    function showContent(section) {
    document.querySelectorAll('.nav-link').forEach(function(link) {
        link.classList.remove('active');
    });

    document.querySelector(`.nav-link[onclick="showContent('${section}')"]`).classList.add('active');

    document.querySelectorAll('.content-section').forEach(function(content) {
        content.style.display = 'none';
    });

    document.getElementById(section).style.display = 'block';
}

    // Treemap data and plot
    var treemapLabels = [
        "Thesis Allocation", "2023", "2024",
        "Dr. Jane Anderson", "Prof. Michael Roberts", "Dr. Sarah Patel", "Prof. David Chen", "Dr. Emily Smith",
        "Dr. John O'Reilly", "Prof. Linda Garza", "Dr. James Thompson", "Prof. Aisha Mahmoud", "Dr. Rajesh Kapoor",
        "EProf. Sandra Lee", "Dr. William Brown", "Prof. Hannah Wilson", "Dr. Carlos Martinez", "Prof. Laura Turner",
        "Dr. Alexander Nguyen", "Prof. Deborah Clark", "Dr. Olivia Perez", "Prof. Samuel Edwards", "Dr. Fatima Khan"
    ];
    var treemapParents = [
        "", "Thesis Allocation", "Thesis Allocation",
        "2023", "2023", "2023", "2023", "2023",
        "2024", "2024", "2024", "2024", "2024",
        "2023", "2023", "2023", "2023", "2023",
        "2024", "2024", "2024", "2024", "2024"
    ];
    var treemapValues = [
        300, 150, 150,
        30, 25, 20, 25, 20,
        35, 30, 25, 20, 20,
        15, 18, 20, 22, 20,
        25, 18, 15, 22, 20
    ];

    Plotly.newPlot('myDiv', [{
        type: "treemap",
        labels: treemapLabels,
        parents: treemapParents,
        values: treemapValues,
        textinfo: "value Allocated",
        outsidetextfont: {"size": 20, "color": "#377eb8"},
        marker: {"line": {"width": 2}},
        pathbar: {"visible": false}
    }], {
        title: "Thesis Allocation by Year and Examiner (2023-2024)",
        //annotations: [{ showarrow: false, x: 0.5, xanchor: "center", y: 0.95, yanchor: "bottom" }],
        width: 1200,
        height: 600
    });

    // Word cloud data
    const wordCloudData = [
        {word: 'Thesis', value: 100}, {word: 'Program', value: 80}, {word: 'Student', value: 60}, {word: 'Examiners', value: 50},
        {word: 'Academic', value: 40}, {word: 'Research', value: 90}, {word: 'Dissertation', value: 75}, {word: 'Graduation', value: 85},
        {word: 'Professor', value: 70}, {word: 'University', value: 95}, {word: 'Scholarship', value: 65}, {word: 'Lecture', value: 55},
        {word: 'Curriculum', value: 60}, {word: 'Seminar', value: 50}, {word: 'Publication', value: 45}, {word: 'Mentorship', value: 40},
        {word: 'Academic Integrity', value: 35}, {word: 'Peer Review', value: 50}, {word: 'Assessment', value: 60}, {word: 'Examination', value: 55}
    ];

    const width = 900;
    const height = 600;

    const svg = d3.select('#wordCloud')
        .append('svg')
        .attr('width', width)
        .attr('height', height);

    const layout = d3.layout.cloud()
        .size([width, height])
        .words(wordCloudData.map(d => ({text: d.word, size: d.value})))
        .padding(5)
        .rotate(() => ~~(Math.random() * 2) * 90)
        .fontSize(d => d.size)
        .on('end', draw);

    layout.start();

    function draw(words) {
        svg.append('g')
            .attr('transform', `translate(${width / 2},${height / 2})`)
            .selectAll('text')
            .data(words)
            .enter().append('text')
            .style('font-size', d => d.size + 'px')
            .style('font-family', 'Impact')
            .style('fill', () => {
                const colors = ['#007bff', '#0056b3', '#cc0000', '#dc3545'];
                return colors[Math.floor(Math.random() * colors.length)];
            })
            .attr('text-anchor', 'middle')
            .attr('transform', d => `translate(${d.x},${d.y})rotate(${d.rotate})`)
            .text(d => d.text);
    }

// Utility function to generate random colors
function generateRandomColors(count) {
    return Array.from({length: count}, () => 'hsl(' + (Math.random() * 360) + ', 70%, 50%)');
}

        // Utility function to generate random data
        function generateRandomData(count, min, max) {
            return Array.from({length: count}, () => Math.floor(Math.random() * (max - min + 1)) + min);
        }

        // List of all programs
        const programs = ['MSc MFRA', 'MSc Biomathematics', 'MAPE', 'MEM', 'LLM', 'MSc ISS', 'MMA', 'MPPM', 'MDF', 'MBA-HCM', 'MBA Executives', 'MHBM', 'MSc DSA', 'MSc SET', 'MDIS', 'MSc Spectrum Management', 'MCOM', 'MAIR', 'MSc Computing', 'MSc IT', 'MSc SS'];

        // Generate random colors for use in charts
        const colors = generateRandomColors(programs.length);

        // Data for all charts
        const chartData = {
            studentsPerProgram: {
                labels: programs,
                datasets: [{
                    data: generateRandomData(programs.length, 20, 120),
                    backgroundColor: colors,
                }]
            },
            enrolledStudents: {
                labels: programs,
                datasets: [{
                    label: 'Enrolled Students',
                    data: generateRandomData(programs.length, 20, 120),
                    backgroundColor: 'rgba(0, 51, 102, 0.7)',
                }]
            },
            thesisTopics: {
                labels: programs,
                datasets: [{
                    label: 'Thesis Topics',
                    data: generateRandomData(programs.length, 10, 60),
                    backgroundColor: 'rgba(204, 0, 0, 0.7)',
                }]
            },
            programStatus: {
                labels: ['Active', 'Inactive'],
                datasets: [{
                    data: [15, 6],
                    backgroundColor: ['#4CAF50', '#F44336'],
                }]
            },
            approvedDisapprovedThesis: {
                labels: programs,
                datasets: [
                    {
                        label: 'Approved',
                        data: generateRandomData(programs.length, 5, 30),
                        backgroundColor: 'rgba(76, 175, 80, 0.7)',
                    },
                    {
                        label: 'Disapproved',
                        data: generateRandomData(programs.length, 1, 10),
                        backgroundColor: 'rgba(244, 67, 54, 0.7)',
                    }
                ]
            },
            examinerDuration: {
                labels: ['0-2 years', '2-5 years', '5-10 years', '10+ years'],
                datasets: [{
                    label: 'Number of Examiners',
                    data: generateRandomData(4, 5, 30),
                    backgroundColor: colors.slice(0, 4),
                }]
            },
            responseTime: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Average Response Time (hours)',
                    data: generateRandomData(12, 24, 72),
                    borderColor: 'rgba(204, 0, 0, 0.7)',
                    fill: false,
                }]
            }
        };

        // Function to create charts
        function createChart(id, type, data, options = {}) {
            const ctx = document.getElementById(id).getContext('2d');
            return new Chart(ctx, {
                type: type,
                data: data,
                options: {
                    responsive: true,
                    plugins: {
                        title: {
                            display: true,
                            text: options.title || '',
                            font: {
                                size: 16
                            }
                        }
                    },
                    ...options
                }
            });
        }

        // Create all charts
        document.addEventListener('DOMContentLoaded', function() {
            createChart('enrolledStudents', 'bar', chartData.enrolledStudents, {title: 'Enrolled Students per Program (2023-2024)'});
            createChart('thesisTopics', 'bar', chartData.thesisTopics, {title: 'Thesis Topics per Program (2023-2024)'});
            createChart('programStatus', 'pie', chartData.programStatus, {title: 'Program Status (2023-2024)'});
            createChart('approvedDisapprovedThesis', 'bar', chartData.approvedDisapprovedThesis, {
                title: 'Approved and Disapproved Thesis per Program (2023-2024)',
                scales: {
                    x: {stacked: true},
                    y: {stacked: true}
                }
            });
            createChart('examinerDuration', 'pie', chartData.examinerDuration, {title: 'Examiner Duration (2023-2024)'});
            createChart('responseTime', 'line', chartData.responseTime, {title: 'Professor Response Time (2023-2024)'});

            // Additional charts (reusing some data for demonstration)
            createChart('studentsPerProgram2', 'bar', chartData.studentsPerProgram, {title: 'Students per Program (2023-2024)'});
            createChart('thesisPerProgram', 'bar', chartData.thesisTopics, {title: 'Thesis per Program (2023-2024)'});
            createChart('progressTracking', 'bar', chartData.enrolledStudents, {title: 'Enrolled Students Per Program (2023-2024)'});
        });


        // Passed/Failed chart
        const ctx4 = document.getElementById('passedFailed').getContext('2d');
        const passedFailed = new Chart(ctx4, {
            type: 'bar',
            data: {
                labels: ['Passed', 'Failed'],
                datasets: [{
                    label: 'Students',
                    data: [900, 300],
                    backgroundColor: '#28a745',
                    borderColor: '#218838',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    title: {
                        display: true,
                        text: 'Students Passed vs Failed (2023-2024)'
                    }
                }
            }
        });

    </script>
</body>
</html>