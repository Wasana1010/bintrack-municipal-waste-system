<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BinTrack - Operations Dashboard</title>

    <!-- Leaflet GIS Map Library -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Theme Custom Styles -->
    <style>
        :root {
            --teal-1: #0B757B;   /* Deep Ocean Teal */
            --teal-2: #0A858C;   /* Rich Coastal Teal */
            --teal-3: #36B8B7;   /* Vibrant Wave Teal */
            --teal-4: #77DAD7;   /* Soft Mint Aqua */
            --teal-5: #A5E6E2;   /* Frosted Light Aqua */
            --bg-body: #EEF8F8;  /* Light background tint */
            --text-dark: #103437; /* Dark slate text */
        }

        body { 
            background-color: var(--bg-body); 
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-dark);
            min-height: 100vh;
        }

        /* Sidebar Styling */
        .sidebar { 
            background: linear-gradient(180deg, #07494D 0%, #0A5A5F 50%, #0B757B 100%);
            min-height: 100vh; 
            padding: 24px 18px;
            box-shadow: 4px 0 20px rgba(11, 117, 123, 0.15);
        }

        .brand-badge {
            background: linear-gradient(135deg, var(--teal-3), var(--teal-4));
            color: #07494D;
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            box-shadow: 0 4px 12px rgba(54, 184, 183, 0.35);
        }

        .council-pill {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(165, 230, 226, 0.2);
            color: var(--teal-5);
            padding: 8px 12px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 500;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.7);
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 6px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            transition: all 0.25s ease;
        }

        .sidebar .nav-link:hover {
            color: #FFFFFF;
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(4px);
        }

        .sidebar .nav-link.active {
            color: #07494D;
            background: linear-gradient(90deg, #A5E6E2 0%, #77DAD7 100%);
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(119, 218, 215, 0.3);
        }

        .admin-profile-box {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(165, 230, 226, 0.15);
            border-radius: 14px;
            padding: 10px 14px;
        }

        .welcome-banner {
            background: linear-gradient(135deg, #0A858C 0%, #36B8B7 60%, #77DAD7 100%);
            border-radius: 20px;
            padding: 28px 32px;
            color: #FFFFFF;
            box-shadow: 0 10px 30px rgba(10, 133, 140, 0.15);
        }

        .content-card {
            background: #FFFFFF;
            border-radius: 18px;
            padding: 24px;
            border: 1px solid rgba(119, 218, 215, 0.25);
            box-shadow: 0 8px 24px rgba(10, 133, 140, 0.04);
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        
        <!-- Sidebar Navigation -->
        <div class="col-md-2 sidebar d-flex flex-column">
            
            <!-- Brand Logo -->
            <div class="d-flex align-items-center gap-3 mb-4 px-1">
                <div class="brand-badge">
                    <i class="fa-solid fa-recycle"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-white">BinTrack</h5>
                    <span style="color: var(--teal-4); font-size: 11px;">Municipal Operations</span>
                </div>
            </div>

            <!-- Municipal Council Tag -->
            <div class="council-pill mb-4">
                <i class="fa-solid fa-building-columns text-info me-1"></i>
                {{ $council->council_name ?? 'Galle Municipal Council (Kadawath Sathara)' }}
            </div>

            <!-- Navigation Links -->
            <nav class="nav flex-column mb-auto">
                <a class="nav-link active" href="#" id="tabLinkDashboard" onclick="switchTab('dashboard')">
                    <i class="fa-solid fa-chart-pie"></i> Dashboard
                </a>
                <a class="nav-link" href="#" id="tabLinkSchedules" onclick="switchTab('schedules')">
                    <i class="fa-solid fa-calendar-check"></i> Schedules
                </a>
                <a class="nav-link" href="#" id="tabLinkComplaints" onclick="switchTab('complaints')">
                    <i class="fa-solid fa-circle-exclamation"></i> Complaints
                </a>
            </nav>

            <!-- Admin Profile Box -->
            <div class="admin-profile-box mt-auto d-flex align-items-center gap-2">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($admin->u_name ?? 'Wasana') }}&background=36B8B7&color=07494D" class="rounded-circle" width="38" height="38" alt="Admin">
                <div class="overflow-hidden">
                    <div class="fw-bold text-white small text-truncate">{{ $admin->u_name ?? 'Wasana' }}</div>
                    <div style="color: var(--teal-5); font-size: 11px;">Admin Officer</div>
                </div>
            </div>

        </div>

        <!-- Main Content Area -->
        <div class="col-md-10 p-4">
            
            <!-- View 1: Main Dashboard -->
            <div id="viewDashboard">
                
                <!-- Welcome Banner -->
                <div class="welcome-banner mb-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="fw-bold m-0">Good day, {{ $admin->u_name ?? 'Wasana' }} 👋</h3>
                        <p class="m-0 mt-1 opacity-90 small">Municipal Waste Monitoring System - Galle Kadawath Sathara Council Authority Area.</p>
                    </div>
                    
                    <span class="badge rounded-pill px-3 py-2 bg-white" style="color: var(--teal-1); font-size: 12px; font-weight: 700; box-shadow: 0 4px 12px rgba(0,0,0,0.08);">
                        <i class="fa-solid fa-circle text-success me-1" style="font-size: 8px;"></i> Council GIS Active
                    </span>
                </div>

                <!-- Quick Stats Cards Row -->
                <div class="row g-3 mb-4">
                    
                    <!-- Card 1: Registered Waste Vehicles -->
                    <div class="col-md-3">
                        <div class="content-card">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted small fw-semibold">Active Fleet</span>
                                <div class="badge rounded-circle p-2" style="background: rgba(119, 218, 215, 0.2); color: var(--teal-1);">
                                    <i class="fa-solid fa-truck"></i>
                                </div>
                            </div>
                            <h3 class="fw-bold mb-1" style="color: var(--teal-1);">{{ count($vehicles) }}</h3>
                            <span class="small" style="color: var(--teal-2); font-weight: 500;">
                                <i class="fa-solid fa-circle-check text-success"></i> Registered Fleet
                            </span>
                        </div>
                    </div>

                    <!-- Card 2: Citizen Complaints -->
                    <div class="col-md-3">
                        <div class="content-card">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted small fw-semibold">Public Complaints</span>
                                <div class="badge rounded-circle p-2 bg-danger-subtle text-danger">
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                </div>
                            </div>
                            <h3 class="fw-bold mb-1 text-danger">{{ count($complaints) }}</h3>
                            <span class="text-danger small" style="font-weight: 500;">
                                <i class="fa-solid fa-clock"></i> Requires Action
                            </span>
                        </div>
                    </div>

                    <!-- Card 3: Today's Collection Pickups -->
                    <div class="col-md-3">
                        <div class="content-card">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted small fw-semibold">Today's Pickups</span>
                                <div class="badge rounded-circle p-2" style="background: rgba(119, 218, 215, 0.2); color: var(--teal-1);">
                                    <i class="fa-solid fa-calendar-check"></i>
                                </div>
                            </div>
                            <h3 class="fw-bold mb-1" style="color: var(--teal-1);">{{ count($schedules) }}</h3>
                            <span class="text-muted small" style="font-weight: 500;">
                                <i class="fa-solid fa-location-dot text-info"></i> Kadawath Sathara Central
                            </span>
                        </div>
                    </div>

                    <!-- Card 4: Municipal Health Coverage -->
                    <div class="col-md-3">
                        <div class="content-card">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted small fw-semibold">Municipal Health</span>
                                <div class="badge rounded-circle p-2 bg-success-subtle text-success">
                                    <i class="fa-solid fa-shield-halved"></i>
                                </div>
                            </div>
                            <h3 class="fw-bold mb-1 text-success">98.5%</h3>
                            <span class="text-success small" style="font-weight: 500;">
                                <i class="fa-solid fa-arrow-trend-up"></i> Full Area Covered
                            </span>
                        </div>
                    </div>

                </div>

                <!-- GIS Map: Galle Municipal Council Jurisdiction & Complaints -->
                <div class="row g-3 mb-4">
                    <div class="col-md-12">
                        <div class="content-card">
                            
                            <!-- Map Header with Authority details -->
                            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                <div>
                                    <h5 class="fw-bold mb-0" style="color: var(--teal-1);">
                                        <i class="fa-solid fa-map-location-dot me-2 text-info"></i> Galle Municipal Council - Jurisdiction & Issue Map
                                    </h5>
                                    <span class="text-muted small">Four Gravets (Kadawath Sathara) Waste Management Boundary with Geo-Tagged Inquiries</span>
                                </div>

                                <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
                                    <span class="badge rounded-pill px-3 py-2 text-white" style="background: var(--teal-1); font-weight: 600;">
                                        <i class="fa-solid fa-draw-polygon me-1"></i> Area: ~16.8 km²
                                    </span>
                                    <span class="badge rounded-pill px-3 py-2" style="background: rgba(119, 218, 215, 0.3); color: var(--teal-1); font-weight: 600;">
                                        Kadawath Sathara Division
                                    </span>
                                </div>
                            </div>

                            <!-- Leaflet GIS Map Container -->
                            <div id="adminMap" style="height: 480px; width: 100%; border-radius: 14px; border: 1px solid rgba(119, 218, 215, 0.4);"></div>

                        </div>
                    </div>
                </div>

                <!-- Complaints Table & Today's Schedule Row -->
                <div class="row g-3 mb-4">
                    
                    <!-- Left: Recent Complaints Table -->
                    <div class="col-md-8">
                        <div class="content-card">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h5 class="fw-bold mb-0" style="color: var(--teal-1);">
                                        <i class="fa-solid fa-inbox me-1 text-warning"></i> Recent Public Inquiries
                                    </h5>
                                    <span class="text-muted small">Geo-tagged waste issues submitted by citizens</span>
                                </div>
                                <span class="badge rounded-pill px-3 py-2" style="background: rgba(119, 218, 215, 0.2); color: var(--teal-1); font-weight: 600;">
                                    Total: {{ count($complaints) }}
                                </span>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle small">
                                    <thead style="background: var(--bg-body); color: var(--teal-1);">
                                        <tr>
                                            <th>Ref ID</th>
                                            <th>Citizen Issue</th>
                                            <th>Coordinates</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($complaints as $c)
                                        <tr>
                                            <td><strong>#CO-00{{ $c->co_id }}</strong></td>
                                            <td>
                                                <div class="fw-bold text-dark">{{ $c->co_description }}</div>
                                                <span class="text-muted" style="font-size: 11px;">Galle Kadawath Sathara</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark border">
                                                    <i class="fa-solid fa-location-dot text-danger me-1"></i>
                                                    {{ $c->co_latitude }}, {{ $c->co_longitude }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($c->status == 'Resolved')
                                                    <span class="badge bg-success-subtle text-success px-2 py-1">Resolved</span>
                                                @elseif($c->status == 'In Progress')
                                                    <span class="badge bg-primary-subtle text-primary px-2 py-1">In Progress</span>
                                                @else
                                                    <span class="badge bg-warning-subtle text-dark px-2 py-1">Pending</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-3">No complaints filed yet.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Today's Collection Schedule Card -->
                    <div class="col-md-4">
                        <div class="content-card">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fw-bold mb-0" style="color: var(--teal-1);">
                                    <i class="fa-solid fa-calendar-days me-1 text-info"></i> Today's Schedule
                                </h5>
                                <span class="badge bg-success text-white small">Active</span>
                            </div>

                            @forelse($schedules as $s)
                            <div class="p-3 mb-2 rounded-3 border" style="background: #FAFCFC;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-dark">Kadawath Sathara Central</span>
                                    <span class="badge" style="background: rgba(119, 218, 215, 0.2); color: var(--teal-1);">Daily Round</span>
                                </div>
                                <div class="text-muted small mt-2">
                                    <i class="fa-regular fa-clock me-1 text-primary"></i>
                                    {{ $s->start_time }} - {{ $s->end_time }}
                                </div>
                                <div class="text-muted small mt-1">
                                    <i class="fa-solid fa-truck-moving me-1 text-success"></i>
                                    Assigned: <strong>SP-GA-4592</strong>
                                </div>
                            </div>
                            @empty
                            <div class="text-muted small text-center py-3">No active schedule for today.</div>
                            @endforelse
                        </div>
                    </div>

                </div>

            </div>
            <!-- End of Dashboard View -->


            <!-- View 2: Schedules Management -->
            <div id="viewSchedules" style="display: none;">
                
                <!-- Create Schedule Form Card -->
                <div class="content-card mb-4" style="background: #F8FDFD; border: 1.5px solid rgba(119, 218, 215, 0.4);">
                    <h5 class="fw-bold mb-3" style="color: var(--teal-1);">
                        <i class="fa-solid fa-calendar-plus me-2 text-info"></i> Create New Collection Schedule
                    </h5>

                    <!-- Store Schedule Form -->
                    <form action="{{ route('admin.schedules.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            
                            <!-- Area Selection -->
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-muted">MUNICIPAL AREA</label>
                                <select name="a_id" class="form-select form-select-sm" required>
                                    <option value="1">Galle Central</option>
                                    <option value="2">Karapitiya Sector</option>
                                    <option value="3">Dadalla Sector</option>
                                    <option value="4">Magalle Sector</option>
                                </select>
                            </div>

                            <!-- Vehicle Selection with Fallback Check -->
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-muted">ASSIGNED VEHICLE</label>
                                <select name="v_id" class="form-select form-select-sm" required>
                                    @foreach($vehicles as $v)
                                        <option value="{{ $v->v_id }}">{{ $v->v_number ?? $v->vehicle_number ?? 'SP-GA-4592' }} ({{ $v->type ?? 'Compactor' }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Date Selection -->
                            <div class="col-md-2">
                                <label class="form-label small fw-bold text-muted">DATE</label>
                                <input type="date" name="date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                            </div>

                            <!-- Start Time -->
                            <div class="col-md-2">
                                <label class="form-label small fw-bold text-muted">START TIME</label>
                                <input type="time" name="start_time" class="form-control form-control-sm" value="08:00" required>
                            </div>

                            <!-- End Time -->
                            <div class="col-md-2">
                                <label class="form-label small fw-bold text-muted">END TIME</label>
                                <input type="time" name="end_time" class="form-control form-control-sm" value="11:30" required>
                            </div>

                        </div>

                        <!-- Form Submit Button -->
                        <div class="mt-3 text-end">
                            <button type="submit" class="btn btn-sm text-white px-4 py-2 fw-bold" style="background: linear-gradient(135deg, var(--teal-1), var(--teal-3));">
                                <i class="fa-solid fa-plus me-1"></i> Save & Assign Schedule
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Schedules Table Card -->
                <div class="content-card mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <div>
                            <h4 class="fw-bold mb-0" style="color: var(--teal-1);">
                                <i class="fa-solid fa-calendar-check me-2 text-info"></i> All Waste Collection Schedules
                            </h4>
                            <span class="text-muted small">Assigned garbage collection rounds for Galle Kadawath Sathara</span>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead style="background: var(--bg-body); color: var(--teal-1);">
                                <tr>
                                    <th>ID</th>
                                    <th>Sector / Area</th>
                                    <th>Assigned Vehicle</th>
                                    <th>Date</th>
                                    <th>Time Window</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($schedules as $s)
                                <tr>
                                    <td><strong>#SCH-00{{ $s->she_id }}</strong></td>
                                    <td><span class="badge bg-light text-dark border">Galle Kadawath Sathara</span></td>
                                    <td><i class="fa-solid fa-truck text-info me-1"></i> SP-GA-4592</td>
                                    <td>{{ $s->date ?? $s->she_date ?? 'Today' }}</td>
                                    <td>{{ $s->start_time }} - {{ $s->end_time }}</td>
                                    <td><span class="badge bg-success text-white">Scheduled</span></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-3">No schedules available.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
            <!-- End of Schedules View -->


            <!-- View 3: Complaints Management -->
            <div id="viewComplaints" style="display: none;">
                <div class="content-card mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <div>
                            <h4 class="fw-bold mb-0" style="color: var(--teal-1);">
                                <i class="fa-solid fa-triangle-exclamation me-2 text-danger"></i> All Public Waste Inquiries
                            </h4>
                            <span class="text-muted small">Manage and resolve reported illegal dumpings and missed collections</span>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead style="background: var(--bg-body); color: var(--teal-1);">
                                <tr>
                                    <th>Ref ID</th>
                                    <th>Description</th>
                                    <th>Location Coordinates</th>
                                    <th>Current Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($complaints as $c)
                                <tr>
                                    <td><strong>#CO-00{{ $c->co_id }}</strong></td>
                                    <td>{{ $c->co_description }}</td>
                                    <td>{{ $c->co_latitude }}, {{ $c->co_longitude }}</td>
                                    <td>
                                        @if($c->status == 'Resolved')
                                            <span class="badge bg-success-subtle text-success">Resolved</span>
                                        @else
                                            <span class="badge bg-warning-subtle text-dark">Pending</span>
                                        @endif
                                    </td>
                                            <td >
                                                @if($c->status != 'Resolved')
                                             <!--resolve action form-->
                                             <form action="{{ route('admin.complaints.resolve' , $c->co_id)
                                             }}" method="POST" style="display:inline;" > 
                                             @csrf
                                             @method('PATCH')
                                             <button type="submit" class="btn bnt-sm btn-success fw-semibold">
                                                <i class=fa-solid fa-checke me-1></i> Resolve
                                                </button>
                                            </form>
                                        @else
                                            <!-- Already Resolved Badge -->
                                            <span class="badge bg-success-subtle text-success px-2 py-1">
                                                <i class="fa-solid fa-circle-check me-1"></i> Completed
                                            </span>
                                        @endif
                                    </td>



                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">No complaints recorded yet.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- End of Complaints View -->

        </div>
    </div>
</div>

<!-- Leaflet Map JS Library -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    // Tab Switching Function
    function switchTab(tabName) {
        document.getElementById('viewDashboard').style.display = 'none';
        document.getElementById('viewSchedules').style.display = 'none';
        document.getElementById('viewComplaints').style.display = 'none';

        document.getElementById('tabLinkDashboard').classList.remove('active');
        document.getElementById('tabLinkSchedules').classList.remove('active');
        document.getElementById('tabLinkComplaints').classList.remove('active');

        if (tabName === 'dashboard') {
            document.getElementById('viewDashboard').style.display = 'block';
            document.getElementById('tabLinkDashboard').classList.add('active');
            setTimeout(() => { map.invalidateSize(); }, 200);
        } else if (tabName === 'schedules') {
            document.getElementById('viewSchedules').style.display = 'block';
            document.getElementById('tabLinkSchedules').classList.add('active');
        } else if (tabName === 'complaints') {
            document.getElementById('viewComplaints').style.display = 'block';
            document.getElementById('tabLinkComplaints').classList.add('active');
        }
    }

    // Leaflet Map Initialization Centered on Galle Kadawath Sathara
    const map = L.map('adminMap').setView([6.0530, 80.2180], 13);

    // OpenStreetMap Base Layer
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '© OpenStreetMap contributors | Galle Municipal Council GIS'
    }).addTo(map);

    // Official Galle Municipal Council (Kadawath Sathara) Boundary Polygon
    const galleMCBoundary = [
        [6.0665, 80.1870],
        [6.0710, 80.2050],
        [6.0745, 80.2220],
        [6.0720, 80.2380],
        [6.0580, 80.2460],
        [6.0420, 80.2440],
        [6.0315, 80.2380],
        [6.0350, 80.2220],
        [6.0320, 80.2150],
        [6.0420, 80.2020],
        [6.0550, 80.1920],
        [6.0665, 80.1870]
    ];

    const boundaryPolygon = L.polygon(galleMCBoundary, {
        color: '#0B757B',
        weight: 3,
        opacity: 0.9,
        fillColor: '#36B8B7',
        fillOpacity: 0.15,
        dashArray: '6, 6'
    }).addTo(map);

    boundaryPolygon.bindPopup(`
        <div style="font-family: 'Plus Jakarta Sans', sans-serif;">
            <h6 style="color: #0B757B; font-weight: bold; margin-bottom: 4px;">Galle Municipal Council</h6>
            <p style="margin: 0; font-size: 12px; color: #555;">Administrative Division: <b>Four Gravets (Kadawath Sathara)</b></p>
            <p style="margin: 0; font-size: 12px; color: #555;">Waste Management Authority Jurisdiction</p>
        </div>
    `);

    // Auto-fit camera to cover full boundary
    map.fitBounds(boundaryPolygon.getBounds());

    // Municipal Council Key Sector Markers
    const municipalWards = [
        { name: "Dadalla Sector", lat: 6.0610, lng: 80.1940, type: "Coastal Ward" },
        { name: "Karapitiya Sector", lat: 6.0680, lng: 80.2290, type: "Hospital & Commercial Zone" },
        { name: "Galle City Central", lat: 6.0395, lng: 80.2195, type: "Urban Business Core" },
        { name: "Magalle Sector", lat: 6.0335, lng: 80.2355, type: "Southern Harbour Ward" }
    ];

    municipalWards.forEach(ward => {
        L.circleMarker([ward.lat, ward.lng], {
            radius: 8,
            fillColor: "#0A858C",
            color: "#ffffff",
            weight: 2,
            opacity: 1,
            fillOpacity: 0.9
        }).addTo(map).bindPopup(`
            <b>${ward.name}</b><br>
            <span style="font-size: 11px; color: #666;">${ward.type}</span><br>
            <span style="font-size: 11px; color: #0A858C;">Galle Municipal Council Area</span>
        `);
    });

    // Plot Geo-Tagged Citizen Complaints on Map with Ref IDs
    const dbComplaints = @json($complaints);

    dbComplaints.forEach(c => {
        const isResolved = (c.status === 'Resolved');
        const pinColor = isResolved ? '#10B981' : '#EF4444';

        // Custom Pin Displaying Complaint Reference ID
        const complaintIcon = L.divIcon({
            html: `
                <div style="background: ${pinColor}; color: white; border-radius: 8px; padding: 2px 6px; font-size: 11px; font-weight: bold; border: 2px solid white; box-shadow: 0 3px 8px rgba(0,0,0,0.3); display: flex; align-items: center; gap: 3px; white-space: nowrap;">
                    <i class="fa-solid fa-triangle-exclamation" style="font-size: 9px;"></i>
                    #CO-00${c.co_id}
                </div>
            `,
            className: 'complaint-pin',
            iconAnchor: [24, 12]
        });

        // Place Pin at exact location coordinates
        L.marker([c.co_latitude, c.co_longitude], { icon: complaintIcon })
            .addTo(map)
            .bindPopup(`
                <div style="font-family: 'Plus Jakarta Sans', sans-serif;">
                    <div style="font-size: 12px; font-weight: bold; color: ${pinColor};">
                        Complaint #CO-00${c.co_id}
                    </div>
                    <div style="font-size: 12px; color: #103437; margin-top: 4px;">
                        ${c.co_description}
                    </div>
                    <div style="font-size: 11px; color: #64748B; margin-top: 2px;">
                        Coordinates: ${c.co_latitude}, ${c.co_longitude}
                    </div>
                    <div style="margin-top: 6px;">
                        <span class="badge ${isResolved ? 'bg-success' : 'bg-warning text-dark'}">
                            ${c.status}
                        </span>
                    </div>
                </div>
            `);
    });
</script>

</body>
</html>