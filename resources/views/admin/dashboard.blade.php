<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BinTrack Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; margin: 0; }
        .sidebar {
            width: 240px; height: 100vh; position: fixed; left: 0; top: 0;
            background: #0f4c35; color: white; display: flex; flex-direction: column; overflow-y: auto;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.75); padding: 10px 16px; border-radius: 8px;
            margin: 2px 10px; cursor: pointer; display: flex; align-items: center; gap: 10px;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: rgba(255,255,255,0.15); color: white; font-weight: 600;
        }
        .main-content { margin-left: 240px; padding: 25px; }
        .tab-panel { display: none; }
        .tab-panel.active { display: block; }
        .card-box {
            background: white; border-radius: 12px; padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05); margin-bottom: 20px;
        }
        #gisMap { height: 450px; border-radius: 10px; }
        .complaint-img { width: 60px; height: 60px; object-fit: cover; border-radius: 6px; cursor: pointer; }
        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-content { margin-left: 0; padding: 15px; }
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="p-3 border-bottom border-secondary">
        <h5 class="fw-bold mb-1"><i class="bi bi-trash3-fill me-2"></i>BinTrack</h5>
        <small class="text-white-50">{{ session('admin_council_name', 'Galle Municipal Council') }}</small>
    </div>

    <div class="py-2 flex-grow-1">
        <a class="nav-link active" onclick="switchTab('dashboard', this)"><i class="bi bi-grid-1x2"></i> Dashboard</a>
        <a class="nav-link" onclick="switchTab('map', this)"><i class="bi bi-map"></i> GIS Map</a>
        <a class="nav-link" onclick="switchTab('vehicles', this)"><i class="bi bi-truck"></i> Vehicles</a>
        <a class="nav-link" onclick="switchTab('schedules', this)"><i class="bi bi-calendar3"></i> Schedules</a>
        <a class="nav-link" onclick="switchTab('complaints', this)">
            <i class="bi bi-chat-left-text"></i> Complaints
            @if(($stats['pending_complaints'] ?? 0) > 0)
                <span class="badge bg-danger ms-auto">{{ $stats['pending_complaints'] }}</span>
            @endif
        </a>
        <a class="nav-link" onclick="switchTab('areas', this)"><i class="bi bi-geo-alt"></i> Areas</a>
        <a class="nav-link" onclick="switchTab('councils', this)"><i class="bi bi-buildings"></i> Councils</a>
        <a class="nav-link" onclick="switchTab('categories', this)"><i class="bi bi-tags"></i> Categories</a>
        <a class="nav-link" onclick="switchTab('reports', this)"><i class="bi bi-bar-chart-line"></i> Reports</a>
        <a class="nav-link" onclick="switchTab('account', this)"><i class="bi bi-person-gear"></i> My Account</a>
    </div>

    <div class="p-3 border-top border-secondary">
        <div class="small fw-bold">{{ session('admin_name', 'Admin') }}</div>
        <div class="small text-white-50 mb-2">{{ session('admin_email', '') }}</div>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-light w-100">
                <i class="bi bi-box-arrow-left me-1"></i> Logout
            </button>
        </form>
    </div>
</div>

<!-- Main Content -->
<div class="main-content">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- TAB 1: DASHBOARD -->
    <div id="tab-dashboard" class="tab-panel active">
        <h3 class="fw-bold mb-1">Welcome, {{ session('admin_name', 'Admin') }}</h3>
        <p class="text-muted mb-4">{{ now()->format('l, F j, Y') }} &bull; {{ session('admin_council_name', 'Galle Municipal Council') }}</p>

        <div class="row g-3 mb-4">
            <div class="col-md-3 col-6">
                <div class="card-box text-center">
                    <i class="bi bi-chat-left-text fs-2 text-warning"></i>
                    <h2 class="fw-bold text-warning mt-1">{{ $stats['total_complaints'] ?? 0 }}</h2>
                    <div class="text-muted small">Total Complaints</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card-box text-center">
                    <i class="bi bi-clock-history fs-2 text-danger"></i>
                    <h2 class="fw-bold text-danger mt-1">{{ $stats['pending_complaints'] ?? 0 }}</h2>
                    <div class="text-muted small">Pending</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card-box text-center">
                    <i class="bi bi-truck fs-2 text-success"></i>
                    <h2 class="fw-bold text-success mt-1">{{ $stats['total_vehicles'] ?? 0 }}</h2>
                    <div class="text-muted small">Vehicles</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card-box text-center">
                    <i class="bi bi-geo-alt fs-2 text-primary"></i>
                    <h2 class="fw-bold text-primary mt-1">{{ $stats['total_areas'] ?? 0 }}</h2>
                    <div class="text-muted small">Areas</div>
                </div>
            </div>
        </div>

        <!-- Recent Complaints -->
        <div class="card-box">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Recent Complaints</h6>
                <button class="btn btn-sm btn-outline-success" onclick="switchTab('complaints', null)">View All</button>
            </div>
            <table class="table table-hover table-sm">
                <thead><tr><th>ID</th><th>Description</th><th>Image</th><th>Status</th></tr></thead>
                <tbody>
                @forelse($complaints->take(5) as $c)
                    <tr>
                        <td><strong>#CO-{{ $c->co_id }}</strong></td>
                        <td>{{ Str::limit($c->co_description, 50) }}</td>
                        <td>
                            @if($c->co_image)
                                <img src="{{ asset($c->co_image) }}" class="complaint-img"
                                     onclick="showImg('{{ asset($c->co_image) }}')">
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td><span class="badge bg-{{ $c->status == 'Resolved' ? 'success' : ($c->status == 'In Progress' ? 'primary' : 'warning text-dark') }}">{{ $c->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">No complaints yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 2: GIS MAP -->
    <div id="tab-map" class="tab-panel">
        <h3 class="fw-bold mb-3">GIS Live Map</h3>
        <div class="card-box">
            <div class="mb-2 d-flex gap-2">
                <button class="btn btn-sm btn-outline-success" onclick="startDrawBoundary()">✏️ Draw Council Boundary</button>
                <button class="btn btn-sm btn-success" id="saveBoundaryBtn" style="display:none;" onclick="saveBoundary()">💾 Save Boundary</button>
            </div>
            <div id="gisMap"></div>
        </div>
        <div class="card-box">
            <h6 class="fw-bold mb-3">Vehicle Route Simulation</h6>
            <div class="row g-2 align-items-center">
                <div class="col-md-4">
                    <select id="simVehicle" class="form-select">
                        <option value="">-- Select Vehicle --</option>
                        @foreach($vehicles as $v)
                            <option value="{{ $v->v_id }}">{{ $v->v_number }} ({{ $v->v_type }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-success w-100" onclick="startSimulation()">▶ Start</button>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-secondary w-100" onclick="stopSimulation()">■ Stop</button>
                </div>
                <div class="col-md-4">
                    <div id="simStatus" class="small text-success"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 3: VEHICLES -->
    <div id="tab-vehicles" class="tab-panel">
        <h3 class="fw-bold mb-3">Vehicle Management</h3>
        <div class="card-box">
            <h6 class="fw-bold mb-3">Add New Vehicle</h6>
            <form method="POST" action="{{ route('admin.vehicles.store') }}" class="row g-3">
                @csrf
                <div class="col-md-4">
                    <input type="text" name="v_number" class="form-control" placeholder="Vehicle Number (e.g. SP-GA-4592)" required>
                </div>
                <div class="col-md-3">
                    <select name="v_type" class="form-select" required>
                        <option value="Truck">Truck</option>
                        <option value="Mini Truck">Mini Truck</option>
                        <option value="Compactor">Compactor</option>
                        <option value="Tipper">Tipper</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="text" name="v_model" class="form-control" placeholder="Model (e.g. Isuzu NPR)" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-success w-100">Add</button>
                </div>
            </form>
        </div>
        <div class="card-box">
            <h6 class="fw-bold mb-3">All Vehicles</h6>
            <table class="table table-hover">
                <thead><tr><th>ID</th><th>Number</th><th>Type</th><th>Model</th><th>Action</th></tr></thead>
                <tbody>
                @forelse($vehicles as $v)
                    <tr>
                        <td>{{ $v->v_id }}</td>
                        <td><strong>{{ $v->v_number }}</strong></td>
                        <td>{{ $v->v_type }}</td>
                        <td>{{ $v->v_model }}</td>
                        <td>
                            <button class="btn btn-sm btn-outline-success" onclick="openEdit('{{ route('admin.vehicles.update', $v->v_id) }}', 'Edit Vehicle', [
                                {name:'v_number', label:'Number', val:'{{ $v->v_number }}'},
                                {name:'v_type',   label:'Type',   val:'{{ $v->v_type }}'},
                                {name:'v_model',  label:'Model',  val:'{{ $v->v_model }}'}
                            ])">Update</button>
                            <form method="POST" action="{{ route('admin.vehicles.delete', $v->v_id) }}" class="d-inline" onsubmit="return confirm('Delete this vehicle?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">No vehicles added yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 4: SCHEDULES -->
    <div id="tab-schedules" class="tab-panel">
        <h3 class="fw-bold mb-3">Schedule Management</h3>
        <div class="card-box">
            <h6 class="fw-bold mb-3">Create New Schedule</h6>
            <form method="POST" action="{{ route('admin.schedules.store') }}" class="row g-3">
                @csrf
                <div class="col-md-3">
                    <select name="v_id" class="form-select" required>
                        <option value="">-- Select Vehicle --</option>
                        @foreach($vehicles as $v)
                            <option value="{{ $v->v_id }}">{{ $v->v_number }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="a_id" class="form-select" required>
                        <option value="">-- Select Area --</option>
                        @foreach($areas as $a)
                            <option value="{{ $a->a_id }}">{{ $a->area_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="she_date" class="form-control" value="{{ now()->toDateString() }}" required>
                </div>
                <div class="col-md-2">
                    <input type="time" name="start_time" class="form-control" value="07:00" required>
                </div>
                <div class="col-md-1">
                    <input type="time" name="end_time" class="form-control" value="12:00" required>
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-success w-100">Add</button>
                </div>
            </form>
        </div>
        <div class="card-box">
            <h6 class="fw-bold mb-3">All Schedules</h6>
            <table class="table table-hover">
                <thead><tr><th>ID</th><th>Date</th><th>Start</th><th>End</th><th>Vehicle</th><th>Area</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                @forelse($schedules as $s)
                    @php
                        $sv = $vehicles->firstWhere('v_id', $s->v_id);
                        $sa = $areas->firstWhere('a_id', $s->a_id);
                    @endphp
                    <tr>
                        <td>{{ $s->she_id }}</td>
                        <td>{{ $s->she_date }}</td>
                        <td>{{ $s->start_time }}</td>
                        <td>{{ $s->end_time }}</td>
                        <td>{{ $sv->v_number ?? '-' }}</td>
                        <td>{{ $sa->area_name ?? '-' }}</td>
                        <td><span class="badge bg-info text-dark">{{ $s->Status ?? 'Scheduled' }}</span></td>
                        <td>
                            <form method="POST" action="{{ route('admin.schedules.update', $s->she_id) }}" class="d-inline">
                                @csrf @method('PATCH')
                                <input type="hidden" name="v_id" value="{{ $s->v_id }}">
                                <input type="hidden" name="a_id" value="{{ $s->a_id }}">
                                <input type="hidden" name="she_date" value="{{ $s->she_date }}">
                                <input type="hidden" name="start_time" value="{{ $s->start_time }}">
                                <input type="hidden" name="end_time" value="{{ $s->end_time }}">
                                <select name="status" class="form-select form-select-sm d-inline-block" style="width:120px;" onchange="this.form.submit()">
                                    <option value="Scheduled" {{ ($s->Status ?? '')=='Scheduled' ? 'selected' : '' }}>Scheduled</option>
                                    <option value="In Progress" {{ ($s->Status ?? '')=='In Progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="Completed" {{ ($s->Status ?? '')=='Completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                            </form>
                            <form method="POST" action="{{ route('admin.schedules.delete', $s->she_id) }}" class="d-inline" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted">No schedules yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 5: COMPLAINTS -->
    <div id="tab-complaints" class="tab-panel">
        <h3 class="fw-bold mb-3">Complaint Management</h3>
        <div class="mb-3 d-flex flex-wrap gap-2">
            <button class="btn btn-sm btn-success cat-btn" onclick="filterComplaints('all', this)">
                All ({{ $complaints->count() }})
            </button>
            @foreach($categories as $cat)
                <button class="btn btn-sm btn-outline-success cat-btn" onclick="filterComplaints('{{ $cat->cat_id }}', this)">
                    {{ $cat->cat_name }} ({{ $complaints->where('cat_id', $cat->cat_id)->count() }})
                </button>
            @endforeach
        </div>
        <div class="card-box">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Description</th>
                        <th>Image</th>
                        <th>Status</th>
                        <th>Update</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($complaints as $c)
                    <tr class="complaint-row" data-cat="{{ $c->cat_id }}">
                        <td><strong>#CO-{{ $c->co_id }}</strong></td>
                        <td>{{ Str::limit($c->co_description, 60) }}</td>
                        <td>
                            @if($c->co_image)
                                <img src="{{ asset($c->co_image) }}" class="complaint-img"
                                     onclick="showImg('{{ asset($c->co_image) }}')">
                            @else
                                <span class="text-muted small">No image</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $c->status == 'Resolved' ? 'success' : ($c->status == 'In Progress' ? 'primary' : 'warning text-dark') }}">
                                {{ $c->status }}
                            </span>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.complaints.update', $c->co_id) }}" class="d-flex gap-1">
                                @csrf @method('PATCH')
                                <select name="status" class="form-select form-select-sm" style="width:130px;">
                                    <option value="Pending"     {{ $c->status=='Pending'     ? 'selected' : '' }}>Pending</option>
                                    <option value="In Progress" {{ $c->status=='In Progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="Resolved"    {{ $c->status=='Resolved'    ? 'selected' : '' }}>Resolved</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-success">✔</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">No complaints yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 6: AREAS -->
    <div id="tab-areas" class="tab-panel">
        <h3 class="fw-bold mb-3">Area Management</h3>
        <div class="card-box">
            <form method="POST" action="{{ route('admin.areas.store') }}" class="row g-3">
                @csrf
                <div class="col-md-5">
                    <input type="text" name="area_name" class="form-control" placeholder="Area Name" required>
                </div>
                <div class="col-md-5">
                    <select name="m_id" class="form-select" required>
                        <option value="">-- Select Council --</option>
                        @foreach($councils as $c)
                            <option value="{{ $c->m_id }}">{{ $c->council_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-success w-100">Add</button>
                </div>
            </form>
        </div>
        <div class="card-box">
            <table class="table table-hover">
                <thead><tr><th>ID</th><th>Area Name</th><th>Action</th></tr></thead>
                <tbody>
                @forelse($areas as $a)
                    <tr>
                        <td>{{ $a->a_id }}</td>
                        <td>{{ $a->area_name }}</td>
                        <td>
                            <button class="btn btn-sm btn-outline-success" onclick="openEdit('{{ route('admin.areas.update', $a->a_id) }}', 'Edit Area', [
                                {name:'area_name', label:'Area Name', val:'{{ $a->area_name }}'},
                                {name:'m_id', type:'hidden', val:'{{ $a->m_id ?? ($councils->first()->m_id ?? 1) }}'}
                            ])">Update</button>
                            <form method="POST" action="{{ route('admin.areas.delete', $a->a_id) }}" class="d-inline" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted">No areas yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

        <!-- TAB 7: COUNCILS -->
    <div id="tab-councils" class="tab-panel">
        <h3 class="fw-bold mb-3">Municipal Councils</h3>
        <div class="card-box">
            <form method="POST" action="{{ route('admin.councils.store') }}" class="row g-3">
                @csrf
                <div class="col-md-5">
                    <input type="text" name="council_name" class="form-control" placeholder="Name (e.g. Galle / Akmeemana)" required>
                </div>
                <div class="col-md-4">
                    <select name="council_type" class="form-select" required>
                        <option value="Municipal Council">Municipal Council</option>
                        <option value="Pradeshiya Sabha">Pradeshiya Sabha</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-success w-100">Add Council</button>
                </div>
            </form>
        </div>
        <div class="card-box">
            <table class="table table-hover">
                <thead><tr><th>ID</th><th>Council Name</th><th>Action</th></tr></thead>
                <tbody>
                @forelse($councils as $c)
                    <tr>
                        <td>{{ $c->m_id }}</td>
                        <td>{{ $c->council_name }}</td>
                        <td>
                            @if($c->m_id == session('admin_m_id'))
                                <button class="btn btn-sm btn-outline-success" onclick="openEdit('{{ route('admin.councils.update', $c->m_id) }}', 'Edit Council', [
                                    {name:'council_name', label:'Council Name', val:'{{ $c->council_name }}'}
                                ])">Update</button>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted">No councils yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 8: CATEGORIES -->
    <div id="tab-categories" class="tab-panel">
        <h3 class="fw-bold mb-3">Complaint Categories</h3>
        <div class="card-box">
            <form method="POST" action="{{ route('admin.categories.store') }}" class="row g-3">
                @csrf
                <div class="col-md-9">
                    <input type="text" name="cat_name" class="form-control" placeholder="Category Name (e.g. Illegal Dumping)" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-success w-100">Add Category</button>
                </div>
            </form>
        </div>
        <div class="card-box">
            <table class="table table-hover">
                <thead><tr><th>ID</th><th>Category Name</th><th>Action</th></tr></thead>
                <tbody>
                @forelse($categories as $cat)
                    <tr>
                        <td>{{ $cat->cat_id }}</td>
                        <td>{{ $cat->cat_name }}</td>
                        <td>
                            <button class="btn btn-sm btn-outline-success" onclick="openEdit('{{ route('admin.categories.update', $cat->cat_id) }}', 'Edit Category', [
                                {name:'cat_name', label:'Category Name', val:'{{ $cat->cat_name }}'}
                            ])">Update</button>
                            <form method="POST" action="{{ route('admin.categories.delete', $cat->cat_id) }}" class="d-inline" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted">No categories yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 9: REPORTS -->
    <div id="tab-reports" class="tab-panel">
        <h3 class="fw-bold mb-3">Reports</h3>
        <div class="row g-3">
            <div class="col-md-4"><div class="card-box text-center"><h2 class="text-success">{{ $stats['total_complaints'] ?? 0 }}</h2><small class="text-muted">Total Complaints</small></div></div>
            <div class="col-md-4"><div class="card-box text-center"><h2 class="text-warning">{{ $stats['pending_complaints'] ?? 0 }}</h2><small class="text-muted">Pending Complaints</small></div></div>
            <div class="col-md-4"><div class="card-box text-center"><h2 class="text-primary">{{ ($stats['total_complaints'] ?? 0) - ($stats['pending_complaints'] ?? 0) }}</h2><small class="text-muted">Resolved / In Progress</small></div></div>
            <div class="col-md-4"><div class="card-box text-center"><h2 class="text-success">{{ $stats['total_vehicles'] ?? 0 }}</h2><small class="text-muted">Total Vehicles</small></div></div>
            <div class="col-md-4"><div class="card-box text-center"><h2 class="text-primary">{{ $stats['total_areas'] ?? 0 }}</h2><small class="text-muted">Service Areas</small></div></div>
            <div class="col-md-4"><div class="card-box text-center"><h2 class="text-info">{{ $stats['total_schedules'] ?? 0 }}</h2><small class="text-muted">Total Schedules</small></div></div>
        </div>
    </div>

    <!-- TAB 10: MY ACCOUNT -->
    <div id="tab-account" class="tab-panel">
        <h3 class="fw-bold mb-3">My Account</h3>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="card-box">
                    <h6 class="fw-bold mb-3">Update Profile</h6>
                    <form method="POST" action="{{ route('admin.account.update') }}" class="row g-3">
                        @csrf
                        <div class="col-12"><input type="text" name="name" class="form-control" placeholder="Name" value="{{ $admin->u_name ?? '' }}" required></div>
                        <div class="col-12"><input type="email" name="email" class="form-control" placeholder="Email" value="{{ $admin->u_email ?? '' }}" required></div>
                        <div class="col-12"><input type="text" name="tele" class="form-control" placeholder="Telephone" value="{{ $admin->u_tele ?? '' }}"></div>
                        <div class="col-12">
                            <div class="input-group">
                                <input type="password" name="password" class="form-control" placeholder="New Password (leave blank to keep current)">
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePwd(this)"><i class="bi bi-eye"></i></button>
                            </div>
                        </div>
                        <div class="col-12"><button type="submit" class="btn btn-success">Update Account</button></div>
                    </form>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card-box">
                    <h6 class="fw-bold mb-3">Add New Admin</h6>
                    <form method="POST" action="{{ route('admin.admins.store') }}" class="row g-3">
                        @csrf
                        <div class="col-md-6"><input type="text" name="name" class="form-control" placeholder="Name" required></div>
                        <div class="col-md-6"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
                        <div class="col-md-6">
                            <div class="input-group">
                                <input type="password" name="password" class="form-control" placeholder="Password" required>
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePwd(this)"><i class="bi bi-eye"></i></button>
                            </div>
                        </div>
                        <div class="col-md-6"><input type="text" name="nic" class="form-control" placeholder="NIC"></div>
                        <div class="col-md-6"><input type="text" name="tele" class="form-control" placeholder="Telephone"></div>
                        <div class="col-md-6">
                            <select name="mid" class="form-select" required>
                                <option value="">-- Council --</option>
                                @foreach($councils as $c)
                                    <option value="{{ $c->m_id }}">{{ $c->council_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12"><button type="submit" class="btn btn-success">Add Admin</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div><!-- /main-content -->

<!-- Image Modal -->
<div class="modal fade" id="imgModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">Complaint Image</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img src="" style="max-width:100%; border-radius:8px;">
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="editForm" class="modal-content">
            @csrf @method('PATCH')
            <div class="modal-header">
                <h6 class="modal-title fw-bold" id="editTitle">Update</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="editFields"></div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    function togglePwd(btn) {
        const inp = btn.previousElementSibling;
        const icon = btn.querySelector('i');
        if (inp.type === 'password') {
            inp.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            inp.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }

    function showImg(src) {
        document.getElementById('imgModal').querySelector('img').src = src;
        new bootstrap.Modal(document.getElementById('imgModal')).show();
    }

    function openEdit(url, title, fields) {
        document.getElementById('editForm').action = url;
        document.getElementById('editTitle').innerText = title;
        document.getElementById('editFields').innerHTML = fields.map(f =>
            f.type === 'hidden'
            ? `<input type="hidden" name="${f.name}" value="${f.val}">`
            : `<div class="mb-2"><label class="form-label small fw-bold">${f.label}</label>
               <input type="text" name="${f.name}" value="${f.val}" class="form-control" required></div>`
        ).join('');
        new bootstrap.Modal(document.getElementById('editModal')).show();
    }

    function filterComplaints(catId, btn) {
        document.querySelectorAll('.cat-btn').forEach(b => {
            b.classList.remove('btn-success');
            b.classList.add('btn-outline-success');
        });
        btn.classList.remove('btn-outline-success');
        btn.classList.add('btn-success');

        document.querySelectorAll('.complaint-row').forEach(row => {
            row.style.display = (catId === 'all' || row.dataset.cat === catId) ? '' : 'none';
        });
    }

    function switchTab(tabName, el) {
        document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
        document.querySelectorAll('.nav-link').forEach(n => n.classList.remove('active'));
        document.getElementById('tab-' + tabName).classList.add('active');
        if (el) el.classList.add('active');

        if (tabName === 'map' && !window.mapInitialized) {
            setTimeout(initMap, 100);
            window.mapInitialized = true;
        }
    }

    let gisMap = null, truckMarker = null, simInterval = null, simStep = 0;
    let drawPoints = [], drawing = false, councilPoly = null;

    function initMap() {
        gisMap = L.map('gisMap').setView([6.0535, 80.2210], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(gisMap);

        const savedBoundary = @json($boundary ?? []);
        const defaultGalle = [
            [6.0220, 80.2140], [6.0280, 80.2090], [6.0420, 80.2050],
            [6.0580, 80.2080], [6.0730, 80.2220], [6.0750, 80.2420],
            [6.0620, 80.2550], [6.0430, 80.2520], [6.0300, 80.2400],
            [6.0220, 80.2250], [6.0220, 80.2140]
        ];
        const boundary = (savedBoundary && savedBoundary.length) ? savedBoundary : defaultGalle;
        councilPoly = L.polygon(boundary, {
            color: '#0f4c35', fillColor: '#1a7a52', fillOpacity: 0.12, weight: 3
        }).addTo(gisMap).bindPopup('<b>{{ session("admin_council_name", "Municipal Council") }}</b>');
        gisMap.fitBounds(councilPoly.getBounds());

        const activeComplaints = @json($complaints->filter(fn($c) => $c->status !== 'Resolved')->values());
        activeComplaints.forEach(c => {
            const lat = parseFloat(c.co_latitude);
            const lng = parseFloat(c.co_longitude);
            if (lat && lng) {
                const imgHtml = c.co_image
                    ? `<br><img src="{{ asset('') }}${c.co_image}" style="width:100px;border-radius:4px;margin-top:6px;">`
                    : '';
                L.circleMarker([lat, lng], {
                    radius: 9, fillColor: '#dc3545', color: 'white', weight: 2, fillOpacity: 0.9
                }).addTo(gisMap)
                  .bindTooltip('#CO-' + c.co_id, { permanent: true, direction: 'top', offset: [0, -6] })
                  .bindPopup('<b>#CO-' + c.co_id + '</b><br>' + (c.co_description || '') +
                             '<br><span class="badge bg-warning text-dark">' + c.status + '</span>' + imgHtml);
            }
        });
    }

    function startDrawBoundary() {
        drawPoints = []; drawing = true;
        document.getElementById('saveBoundaryBtn').style.display = 'inline-block';
        alert('Click around the Council boundary on the map to mark it, then click Save Boundary.');
        gisMap.on('click', e => {
            if (!drawing) return;
            drawPoints.push([e.latlng.lat, e.latlng.lng]);
            L.circleMarker(e.latlng, { radius: 4, color: '#0f4c35' }).addTo(gisMap);
        });
    }

    function saveBoundary() {
        drawing = false;
        if (drawPoints.length < 3) {
            alert('Please click at least 3 points on the map!');
            return;
        }
        fetch('{{ route("admin.boundary.save") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ points: drawPoints })
        }).then(() => location.reload());
    }

    const simRoute = [
        [6.0535, 80.2210], [6.0556, 80.2234], [6.0578, 80.2267],
        [6.0601, 80.2289], [6.0623, 80.2312], [6.0578, 80.2423], [6.0535, 80.2210]
    ];

    function sendTruck(active, lat = 0, lng = 0) {
        fetch('{{ route("admin.truck.save") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ active, lat, lng })
        });
    }

    function startSimulation() {
        const vid = document.getElementById('simVehicle').value;
        if (!vid || !gisMap) { alert('Select a vehicle first!'); return; }
        stopSimulation();
        simStep = 0;
        document.getElementById('simStatus').innerText = 'Vehicle is moving...';
        const icon = L.divIcon({ html: '<div style="font-size:22px;">🚛</div>', iconSize: [28, 28] });
        truckMarker = L.marker(simRoute[0], { icon: icon }).addTo(gisMap);
        sendTruck(true, simRoute[0][0], simRoute[0][1]);
        simInterval = setInterval(() => {
            simStep++;
            if (simStep >= simRoute.length) {
                clearInterval(simInterval);
                document.getElementById('simStatus').innerText = 'Route completed!';
                sendTruck(false);
                return;
            }
            truckMarker.setLatLng(simRoute[simStep]);
            sendTruck(true, simRoute[simStep][0], simRoute[simStep][1]);
        }, 800);
    }

    function stopSimulation() {
        if (simInterval) clearInterval(simInterval);
        if (truckMarker && gisMap) gisMap.removeLayer(truckMarker);
        document.getElementById('simStatus').innerText = '';
        truckMarker = null;
        sendTruck(false);
    }
</script>
</body>
</html>