<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BinTrack - Citizen Waste Portal</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Leaflet CSS for Location Picker -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

    <style>
        :root {
            --teal-1: #0B757B;
            --teal-2: #0A858C;
            --teal-3: #36B8B7;
            --teal-4: #77DAD7;
            --bg-body: #F0F9F9;
            --text-dark: #103437;
        }

        body {
            background-color: var(--bg-body);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-dark);
            padding-bottom: 60px;
        }

        /* Mobile App Container Style */
        .app-container {
            max-width: 500px;
            margin: 0 auto;
            background: #FFFFFF;
            min-height: 100vh;
            box-shadow: 0 0 25px rgba(11, 117, 123, 0.1);
        }

        /* Top Mobile App Header */
        .app-header {
            background: linear-gradient(135deg, var(--teal-1), var(--teal-2));
            color: #FFFFFF;
            padding: 24px 20px 20px;
            border-bottom-left-radius: 24px;
            border-bottom-right-radius: 24px;
        }

        .schedule-card {
            background: #F8FDFD;
            border: 1.5px solid rgba(119, 218, 215, 0.4);
            border-radius: 16px;
            padding: 16px;
        }

        .complaint-card {
            background: #FFFFFF;
            border: 1px solid rgba(119, 218, 215, 0.3);
            border-radius: 18px;
            padding: 20px;
            box-shadow: 0 6px 18px rgba(10, 133, 140, 0.05);
        }

        .btn-teal {
            background: linear-gradient(135deg, var(--teal-1), var(--teal-3));
            color: white;
            font-weight: 600;
            border: none;
            border-radius: 12px;
            padding: 12px;
        }

        .btn-teal:hover {
            color: white;
            opacity: 0.95;
        }
    </style>
</head>
<body>

<div class="app-container">
    
    <!-- Top Header -->
    <div class="app-header">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="d-flex align-items-center gap-2">
                <div style="background: white; color: var(--teal-1); width: 36px; height: 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                    <i class="fa-solid fa-recycle"></i>
                </div>
                <h5 class="fw-bold mb-0">BinTrack Citizen</h5>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-light text-dark fw-bold" style="font-size: 11px;">
                Admin <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
        <p class="small mb-0 opacity-90">Galle Municipal Council - Waste Management Portal</p>
    </div>

    <div class="p-3">

        <!-- Success Alert Message -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 small" role="alert">
                <i class="fa-solid fa-circle-check me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Feature 1: Area Waste Collection Schedules -->
        <div class="schedule-card mb-4">
            <h6 class="fw-bold mb-2" style="color: var(--teal-1);">
                <i class="fa-solid fa-calendar-check me-1 text-info"></i> Today's Waste Collection Timetable
            </h6>
            <p class="text-muted small mb-3">Check scheduled pickup times across Kadawath Sathara</p>

            <div class="mb-3">
                <label class="form-label small fw-bold text-muted">SELECT YOUR AREA</label>
                <select class="form-select form-select-sm" id="areaFilter" onchange="filterSchedule()">
                    <option value="all">All Sectors</option>
                    @foreach($areas as $a)
                        <option value="{{ $a->a_id }}">{{ $a->area_name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Schedules Display List -->
            <div id="scheduleContainer">
                @forelse($schedules as $s)
                <div class="p-2 mb-2 rounded-3 border bg-white schedule-item" data-area="{{ $s->a_id }}">
                    <div class="d-flex justify-content-between align-items-center">
                        <strong class="small text-dark">Galle Kadawath Sathara</strong>
                        <span class="badge bg-success-subtle text-success small">Active</span>
                    </div>
                    <div class="text-muted small mt-1">
                        <i class="fa-regular fa-clock me-1 text-primary"></i> {{ $s->start_time }} - {{ $s->end_time }}
                    </div>
                </div>
                @empty
                <div class="text-muted small text-center py-2">No active rounds scheduled for today.</div>
                @endforelse
            </div>
        </div>


        <!-- Feature 2: Lodge Public Waste Complaint -->
        <div class="complaint-card">
            <h6 class="fw-bold mb-2" style="color: var(--teal-1);">
                <i class="fa-solid fa-camera me-1 text-danger"></i> Report Waste Issue or Dumping
            </h6>
            <p class="text-muted small mb-3">Submit illegal dumps or missed bins with GPS location and photo</p>

            <form action="{{ route('citizen.complaints.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Issue Category -->
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">ISSUE CATEGORY</label>
                    <select name="cat_id" class="form-select form-select-sm" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->cat_id }}">{{ $cat->cat_name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Municipal Area -->
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">AREA (SECTOR)</label>
                    <select name="a_id" class="form-select form-select-sm" required>
                        @foreach($areas as $a)
                            <option value="{{ $a->a_id }}">{{ $a->area_name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Complaint Description -->
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">DESCRIPTION OF ISSUE</label>
                    <textarea name="co_description" class="form-control form-control-sm" rows="3" placeholder="Describe the waste issue (e.g., Overflowing bin near main road)" required></textarea>
                </div>

                <!-- Photo Upload -->
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">ATTACH PHOTO (OPTIONAL)</label>
                    <input type="file" name="co_image" class="form-control form-control-sm" accept="image/*">
                </div>

                <!-- GPS Location Capture -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label small fw-bold text-muted mb-0">LOCATION COORDINATES</label>
                        <button type="button" class="btn btn-sm btn-outline-info" style="font-size: 11px;" onclick="getLocation()">
                            <i class="fa-solid fa-crosshairs me-1"></i> Auto-Detect GPS
                        </button>
                    </div>
                    
                    <div class="row g-2">
                        <div class="col-6">
                            <input type="text" name="co_latitude" id="lat" class="form-control form-control-sm" placeholder="Latitude" value="6.0390" required readonly>
                        </div>
                        <div class="col-6">
                            <input type="text" name="co_longitude" id="lng" class="form-control form-control-sm" placeholder="Longitude" value="80.2190" required readonly>
                        </div>
                    </div>
                    <small class="text-muted" style="font-size: 11px;">Default location set to Galle Central. Click button to detect device GPS.</small>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-teal w-100 mt-2">
                    <i class="fa-solid fa-paper-plane me-1"></i> Lodge Complaint to Municipal Council
                </button>
            </form>
        </div>

    </div>

</div>

<script>
    // 1. Filter Schedules by Area Selection
    function filterSchedule() {
        const selectedArea = document.getElementById('areaFilter').value;
        const items = document.querySelectorAll('.schedule-item');

        items.forEach(item => {
            if (selectedArea === 'all' || item.getAttribute('data-area') === selectedArea) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }

    // 2. Auto-Detect User's Current GPS Coordinates
    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(position => {
                document.getElementById('lat').value = position.coords.latitude.toFixed(6);
                document.getElementById('lng').value = position.coords.longitude.toFixed(6);
                alert("GPS Location successfully detected!");
            }, error => {
                alert("Could not detect GPS. Using default Galle city coordinates.");
            });
        } else {
            alert("Geolocation is not supported by your browser.");
        }
    }
</script>

</body>
</html>