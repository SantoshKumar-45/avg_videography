<!DOCTYPE html>
<html>

<head>
    <title>Videography Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #0b1020;
            color: #fff;
            font-family: 'Poppins', sans-serif;
        }

        .sidebar {
            position: fixed;
            width: 280px;
            height: 100vh;
            background: rgba(255, 255, 255, .05);
            backdrop-filter: blur(20px);
            padding: 30px;
        }

        .logo {
            font-size: 30px;
            font-weight: 700;
            color: #00e5ff;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
            margin-top: 40px;
        }

        .sidebar ul li {
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 12px;
            transition: .4s;
        }

        .sidebar ul li:hover {
            background: #00e5ff;
            color: #000;
        }

        .main {
            margin-left: 300px;
            padding: 30px;
        }

        .dashboard-title {
            font-size: 40px;
            font-weight: 700;
        }

        .glass-card {
            background: rgba(255, 255, 255, .05);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 25px;
            border: 1px solid rgba(255, 255, 255, .1);
        }

        .stat-card {
            background: linear-gradient(135deg, #00e5ff, #6f00ff);
            border-radius: 20px;
            padding: 30px;
            color: white;
        }

        .stat-card h2 {
            font-size: 42px;
            font-weight: 700;
        }

        .project-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 15px;
        }

        .timeline {
            border-left: 3px solid #00e5ff;
            padding-left: 20px;
        }

        .timeline-item {
            margin-bottom: 25px;
        }

        table {
            color: white !important;
        }
    </style>
</head>

<body>

    <div class="sidebar">

        <div class="logo">VIDEOMAX</div>

        <ul>
            <li>Dashboard</li>
            <li>Projects</li>
            <li>Clients</li>
            <li>Analytics</li>
            <li>Revenue</li>
            <li>Equipment</li>
            <li>Team</li>
            <li>Settings</li>
        </ul>

    </div>

    <div class="main">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="dashboard-title">
                    Videography Dashboard
                </h1>
                <p>
                    Manage Projects, Shoots & Revenue
                </p>
            </div>

            <button class="btn btn-info">
                + New Project
            </button>
        </div>

        <div class="row g-4">

            <div class="col-md-3">
                <div class="stat-card">
                    <h2>125</h2>
                    <p>Total Projects</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card">
                    <h2>84</h2>
                    <p>Clients</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card">
                    <h2>₹25L</h2>
                    <p>Total Revenue</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card">
                    <h2>18</h2>
                    <p>Upcoming Shoots</p>
                </div>
            </div>

        </div>

        <div class="row mt-4">

            <div class="col-lg-8">

                <div class="glass-card">

                    <h4>Recent Projects</h4>

                    <table class="table">
                        <tr>
                            <th>Project</th>
                            <th>Client</th>
                            <th>Status</th>
                        </tr>

                        <tr>
                            <td>Wedding Film</td>
                            <td>Rahul Kumar</td>
                            <td>Editing</td>
                        </tr>

                        <tr>
                            <td>Corporate Shoot</td>
                            <td>ABC Pvt Ltd</td>
                            <td>Completed</td>
                        </tr>

                        <tr>
                            <td>Music Video</td>
                            <td>Artist Studio</td>
                            <td>Production</td>
                        </tr>

                    </table>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="glass-card">

                    <h4>Upcoming Schedule</h4>

                    <div class="timeline">

                        <div class="timeline-item">
                            Wedding Shoot - 12 June
                        </div>

                        <div class="timeline-item">
                            Drone Shoot - 15 June
                        </div>

                        <div class="timeline-item">
                            Corporate Event - 20 June
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="row mt-4">

            <div class="col-md-6">

                <div class="glass-card">

                    <img src="https://images.unsplash.com/photo-1492691527719-9d1e07e534b4?w=1200"
                        class="project-img">

                    <h4 class="mt-3">
                        Latest Wedding Film
                    </h4>

                </div>

            </div>

            <div class="col-md-6">

                <div class="glass-card">

                    <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=1200"
                        class="project-img">

                    <h4 class="mt-3">
                        Commercial Advertisement
                    </h4>

                </div>

            </div>

        </div>

    </div>

</body>

</html>