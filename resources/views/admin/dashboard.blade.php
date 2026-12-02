<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BinTrack - Citizen App</title>
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#0f4c35">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f2; margin: 0; padding-bottom: 70px; }
        .app-header { position: relative; background: linear-gradient(135deg, #0f4c35, #1a7a52); color: #fff; padding: 18px 20px; text-align: center; border-radius: 0 0 20px 20px; }
        .logo-circle { width: 75px; height: 75px; background: #fff; color: #0f4c35; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 36px; margin: 0 auto 12px; box-shadow: 0 4px 12px rgba(0,0,0,.2); }
        .card-box { background: #fff; border-radius: 14px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,.06); margin-bottom: 16px; }
        .section { display: none; padding: 16px; max-width: 600px; margin: 0 auto; }
        .section.active { display: block; }
        .bottom-nav { position: fixed; bottom: 0; left: 0; right: 0; background: #fff; display: flex; justify-content: space-around; padding: 8px 0; box-shadow: 0 -2px 10px rgba(0,0,0,.08); z-index: 1000; }
        .bottom-nav a { text-decoration: none; color: #6c757d; font-size: 11px; display: flex; flex-direction: column; align-items: center; cursor: pointer; }
        .bottom-nav a i { font-size: 20px; margin-bottom: 2px; }
        .bottom-nav a.active { color: #0f4c35; font-weight: 700; }
        #citizenMap, #pickMap { height: 260px; border-radius: 12px; }
        .complaint-img { width: 65px; height: 65px; object-fit: cover; border-radius: 8px; }
    </style>
</head>
<body>

<div class="app-header">
    <div style="position:absolute; top:12px; right:14px;" class="btn-group btn-group-sm">
        <button type="button" id="btn-si" class="btn btn-outline-light" onclick="applyLang('si')">සිංහල</button>
        <button type="button" id="btn-en" class="btn btn-light text-success fw-bold" onclick="applyLang('en')">English</button>
    </div>
    <div class="logo-circle"><i class="bi bi-trash3-fill"></i></div>
    <h4 class="fw-bold mb-0">BinTrack</h4>
    <small class="opacity-75" data-i18n="council">Galle Municipal Council</small>
    @if(session('citizen_id'))
        <div class="mt-1 small"><span data-i18n="welcome">Welcome,</span> <strong>{{ session('citizen_name') }}</strong></div>
    @endif
</div>

<div class="container" style="max-width: 600px;">
    @if(session('success')) <div class="alert alert-success mt-3">{{ session('success') }}</div> @endif
    @if(session('error'))   <div class="alert alert-danger mt-3">{{ session('error') }}</div>   @endif
    @if($errors->any())     <div class="alert alert-danger mt-3">{{ $errors->first() }}</div>   @endif
</div>

@if(!session('citizen_id'))
    <!-- LOGIN -->
    <div id="sec-login" class="section active">
        <div class="card-box">
            <h5 class="fw-bold text-center mb-3 text-success" data-i18n="citizen_login">Citizen Login</h5>
            <form method="POST" action="{{ route('citizen.login') }}" class="row g-3">
                @csrf
                <div class="col-12"><input type="email" name="c_email" class="form-control" placeholder="Email" required></div>
                <div class="col-12">
                    <div class="input-group">
                        <input type="password" name="c_passward" class="form-control" placeholder="Password" required>
                        <button type="button" class="btn btn-outline-secondary" onclick="togglePwd(this)"><i class="bi bi-eye"></i></button>
                    </div>
                </div>
                <div class="col-12"><button class="btn btn-success w-100 fw-bold" data-i18n="login_btn">Login</button></div>
                <div class="col-12 text-center"><small><span data-i18n="no_account">No account?</span> <a href="#" onclick="showAuth('register')" data-i18n="register_link">Register</a></small></div>
            </form>
        </div>
    </div>

    <!-- REGISTER -->
    <div id="sec-register" class="section">
        <div class="card-box">
            <h5 class="fw-bold text-center mb-3 text-success" data-i18n="create_account">Create Account</h5>
            <form method="POST" action="{{ route('citizen.register') }}" class="row g-2">
                @csrf
                <div class="col-12"><input type="text" name="c_name" class="form-control" placeholder="Full Name" required></div>
                <div class="col-12"><input type="email" name="c_email" class="form-control" placeholder="Email" required></div>
                <div class="col-6"><input type="text" name="c_nic" class="form-control" placeholder="NIC" required></div>
                <div class="col-6"><input type="text" name="c_tele" class="form-control" placeholder="Phone" required></div>
                <div class="col-12"><input type="text" name="c_address" class="form-control" placeholder="Address" required></div>
                <div class="col-12">
                    <select name="a_id" class="form-select" required>
                        <option value="" data-i18n="select_area">-- Select Area --</option>
                        @foreach($areas as $a) <option value="{{ $a->a_id }}">{{ $a->area_name }}</option> @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <div class="input-group">
                        <input type="password" name="c_passward" class="form-control" placeholder="Password (min 6)" required>
                        <button type="button" class="btn btn-outline-secondary" onclick="togglePwd(this)"><i class="bi bi-eye"></i></button>
                    </div>
                </div>
                <div class="col-12 mt-2"><button class="btn btn-success w-100 fw-bold" data-i18n="register_btn">Register</button></div>
                <div class="col-12 text-center"><small><span data-i18n="have_account">Have account?</span> <a href="#" onclick="showAuth('login')" data-i18n="login_link">Login</a></small></div>
            </form>
        </div>
    </div>
@else
    <!-- HOME -->
    <div id="sec-home" class="section active">
        <div class="row g-3">
            <div class="col-6"><div class="card-box text-center" onclick="showTab('schedule')"><i class="bi bi-calendar3 fs-1 text-success"></i><div class="fw-bold mt-2" data-i18n="schedule">Schedule</div></div></div>
            <div class="col-6"><div class="card-box text-center" onclick="showTab('track')"><i class="bi bi-geo-alt fs-1 text-primary"></i><div class="fw-bold mt-2" data-i18n="track_truck">Track Truck</div></div></div>
            <div class="col-6"><div class="card-box text-center" onclick="showTab('complaint')"><i class="bi bi-camera fs-1 text-warning"></i><div class="fw-bold mt-2" data-i18n="report_issue">Report Issue</div></div></div>
            <div class="col-6"><div class="card-box text-center" onclick="showTab('status')"><i class="bi bi-clipboard-check fs-1 text-info"></i><div class="fw-bold mt-2" data-i18n="my_reports">My Reports</div></div></div>
        </div>
    </div>

    <!-- SCHEDULE -->
    <div id="sec-schedule" class="section">
        <div class="card-box">
            <h6 class="fw-bold mb-3" data-i18n="collection_schedule">Collection Schedule</h6>
            @forelse($schedules as $s)
                <div class="border-bottom py-2 d-flex justify-content-between">
                    <div><b>{{ $s->she_date }}</b><br><small>{{ $s->start_time }} - {{ $s->end_time }}</small></div>
                    <span class="badge bg-info text-dark align-self-center">{{ $s->Status ?? 'Scheduled' }}</span>
                </div>
            @empty <p class="text-muted text-center mb-0" data-i18n="no_schedules">No schedules.</p> @endforelse
        </div>
    </div>

    <!-- TRACK -->
    <div id="sec-track" class="section">
        <div class="card-box">
            <h6 class="fw-bold mb-3" data-i18n="live_tracking">Live Vehicle Tracking</h6>
            <div id="citizenMap"></div>
        </div>
    </div>

    <!-- REPORT -->
    <div id="sec-complaint" class="section">
        <div class="card-box">
            <h6 class="fw-bold mb-3" data-i18n="report_waste_issue">Report Waste Issue</h6>
            <form method="POST" action="{{ route('citizen.complaints.store') }}" enctype="multipart/form-data" class="row g-2">
                @csrf
                <div class="col-12">
                    <select name="cat_id" class="form-select" required>
                        <option value="" data-i18n="select_category">-- Category --</option>
                        @foreach($categories as $cat) <option value="{{ $cat->cat_id }}">{{ $cat->cat_name }}</option> @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <select name="a_id" class="form-select" required>
                        @foreach($areas as $a) <option value="{{ $a->a_id }}" {{ ($citizen->a_id ?? '') == $a->a_id ? 'selected' : '' }}>{{ $a->area_name }}</option> @endforeach
                    </select>
                </div>
                <div class="col-12"><textarea name="co_description" class="form-control" rows="2" placeholder="Description..." required></textarea></div>
                <div class="col-12"><input type="file" name="co_image" class="form-control" accept="image/*"></div>
                <div class="col-12 input-group">
                    <input type="number" name="co_latitude" id="lat" class="form-control" placeholder="Lat" step="any" required>
                    <input type="number" name="co_longitude" id="lng" class="form-control" placeholder="Lng" step="any" required>
                    <button type="button" class="btn btn-outline-success" onclick="getGPS()" data-i18n="gps_btn">GPS</button>
                </div>
                <div class="col-12"><div id="pickMap"></div></div>
                <div class="col-12"><button class="btn btn-warning w-100 fw-bold" data-i18n="submit_btn">Submit</button></div>
            </form>
        </div>
    </div>

    <!-- MY REPORTS -->
    <div id="sec-status" class="section">
        <div class="card-box">
            <h6 class="fw-bold mb-3" data-i18n="my_complaints">My Complaints</h6>
            @forelse($complaints as $c)
                <div class="border-bottom py-2 d-flex justify-content-between align-items-center">
                    <div><b>#CO-{{ $c->co_id }}</b><br><small>{{ Str::limit($c->co_description, 35) }}</small></div>
                    <div class="d-flex align-items-center gap-2">
                        @if($c->co_image) <img src="{{ asset($c->co_image) }}" class="complaint-img"> @endif
                        <span class="badge bg-warning text-dark">{{ $c->status }}</span>
                    </div>
                </div>
            @empty <p class="text-muted text-center mb-0" data-i18n="no_complaints">No complaints yet.</p> @endforelse
        </div>
    </div>

    <!-- ACCOUNT -->
    <div id="sec-account" class="section">
        <div class="card-box">
            <h6 class="fw-bold mb-3" data-i18n="my_account">My Account</h6>
            <form method="POST" action="{{ route('citizen.account.update') }}" class="row g-2">
                @csrf
                <div class="col-12"><input type="text" name="c_name" class="form-control" value="{{ $citizen->c_name ?? '' }}" required></div>
                <div class="col-12"><input type="email" name="c_email" class="form-control" value="{{ $citizen->c_email ?? '' }}" required></div>
                <div class="col-12"><input type="text" name="c_tele" class="form-control" value="{{ $citizen->c_tele ?? '' }}" required></div>
                <div class="col-12"><input type="text" name="c_address" class="form-control" value="{{ $citizen->c_address ?? '' }}"></div>
                <div class="col-12">
                    <div class="input-group">
                        <input type="password" name="c_passward" class="form-control" placeholder="New Password (optional)">
                        <button type="button" class="btn btn-outline-secondary" onclick="togglePwd(this)"><i class="bi bi-eye"></i></button>
                    </div>
                </div>
                <div class="col-12"><button class="btn btn-success w-100" data-i18n="update_btn">Update</button></div>
            </form>
            <form method="POST" action="{{ route('citizen.logout') }}" class="mt-2">@csrf<button class="btn btn-outline-danger w-100" data-i18n="logout_btn">Logout</button></form>
        </div>
    </div>

    <div class="bottom-nav">
        <a class="active" onclick="showTab('home', this)"><i class="bi bi-house"></i><span data-i18n="nav_home">Home</span></a>
        <a onclick="showTab('schedule', this)"><i class="bi bi-calendar3"></i><span data-i18n="nav_schedule">Schedule</span></a>
        <a onclick="showTab('track', this)"><i class="bi bi-map"></i><span data-i18n="nav_track">Track</span></a>
        <a onclick="showTab('complaint', this)"><i class="bi bi-plus-circle"></i><span data-i18n="nav_report">Report</span></a>
        <a onclick="showTab('account', this)"><i class="bi bi-person"></i><span data-i18n="nav_account">Account</span></a>
    </div>
@endif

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

    const translations = {
        en: {
            council: "Galle Municipal Council",
            welcome: "Welcome,",
            citizen_login: "Citizen Login",
            login_btn: "Login",
            no_account: "No account?",
            register_link: "Register",
            create_account: "Create Account",
            select_area: "-- Select Area --",
            register_btn: "Register",
            have_account: "Have account?",
            login_link: "Login",
            schedule: "Schedule",
            track_truck: "Track Truck",
            report_issue: "Report Issue",
            my_reports: "My Reports",
            collection_schedule: "Collection Schedule",
            no_schedules: "No schedules.",
            live_tracking: "Live Vehicle Tracking",
            report_waste_issue: "Report Waste Issue",
            select_category: "-- Category --",
            gps_btn: "GPS",
            submit_btn: "Submit",
            my_complaints: "My Complaints",
            no_complaints: "No complaints yet.",
            my_account: "My Account",
            update_btn: "Update",
            logout_btn: "Logout",
            nav_home: "Home",
            nav_schedule: "Schedule",
            nav_track: "Track",
            nav_report: "Report",
            nav_account: "Account"
        },
        si: {
            council: "ගාල්ල මහ නගර සභාව",
            welcome: "සාදරයෙන් පිළිගනිමු,",
            citizen_login: "පුරවැසි පිවිසුම",
            login_btn: "ඇතුළු වන්න",
            no_account: "ගිණුමක් නැද්ද?",
            register_link: "ලියාපදිංචි වන්න",
            create_account: "නව ගිණුමක් සාදන්න",
            select_area: "-- ප්‍රදේශය තෝරන්න --",
            register_btn: "ලියාපදිංචි වන්න",
            have_account: "ගිණුමක් තිබේද?",
            login_link: "ඇතුළු වන්න",
            schedule: "කාලසටහන",
            track_truck: "රථය සොයන්න",
            report_issue: "පැමිණිලි කරන්න",
            my_reports: "මගේ පැමිණිලි",
            collection_schedule: "කසළ එකතු කිරීමේ කාලසටහන",
            no_schedules: "කාලසටහන් නොමැත.",
            live_tracking: "සජීවී රථ නිරීක්ෂණය",
            report_waste_issue: "කසළ ගැටලුවක් වාර්තා කරන්න",
            select_category: "-- වර්ගය තෝරන්න --",
            gps_btn: "GPS",
            submit_btn: "ඉදිරිපත් කරන්න",
            my_complaints: "මගේ පැමිණිලි",
            no_complaints: "තවම පැමිණිලි නොමැත.",
            my_account: "මගේ ගිණුම",
            update_btn: "යාවත්කාලීන කරන්න",
            logout_btn: "පිටවන්න",
            nav_home: "මුල් පිටුව",
            nav_schedule: "කාලසටහන",
            nav_track: "රථය",
            nav_report: "පැමිණිලි",
            nav_account: "ගිණුම"
        }
    };

    function applyLang(lang) {
        localStorage.setItem('bintrack_lang', lang);
        document.getElementById('btn-si').className = lang === 'si' ? 'btn btn-light text-success fw-bold' : 'btn btn-outline-light';
        document.getElementById('btn-en').className = lang === 'en' ? 'btn btn-light text-success fw-bold' : 'btn btn-outline-light';
        document.querySelectorAll('[data-i18n]').forEach(el => {
            const key = el.getAttribute('data-i18n');
            if (translations[lang][key]) el.innerText = translations[lang][key];
        });
    }

    applyLang(localStorage.getItem('bintrack_lang') || 'en');

    function showAuth(t) {
        document.getElementById('sec-login').classList.toggle('active', t === 'login');
        document.getElementById('sec-register').classList.toggle('active', t === 'register');
    }
    function showTab(name, el) {
        document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
        document.querySelectorAll('.bottom-nav a').forEach(a => a.classList.remove('active'));
        document.getElementById('sec-' + name).classList.add('active');
        if (el) el.classList.add('active');
        if (name === 'track' && !window.tInit) { setTimeout(initTrackMap, 100); window.tInit = true; }
        if (name === 'complaint' && !window.pInit) { setTimeout(initPickMap, 100); window.pInit = true; }
    }

    let pickMapObj = null, pickPin = null;

    function getGPS() {
        if (!navigator.geolocation) {
            alert('GPS is not supported by your browser.');
            return;
        }
        navigator.geolocation.getCurrentPosition(
            p => {
                const lat = p.coords.latitude.toFixed(6);
                const lng = p.coords.longitude.toFixed(6);
                document.getElementById('lat').value = lat;
                document.getElementById('lng').value = lng;
                if (pickMapObj) {
                    pickMapObj.setView([lat, lng], 16);
                    if (pickPin) pickMapObj.removeLayer(pickPin);
                    pickPin = L.marker([lat, lng]).addTo(pickMapObj).bindPopup('📍 Your Live Location').openPopup();
                }
            },
            () => alert('Location permission denied! Please allow location access or tap on the map.')
        );
    }

    function initPickMap() {
        pickMapObj = L.map('pickMap').setView([6.0535, 80.2210], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(pickMapObj);
        pickMapObj.on('click', e => {
            document.getElementById('lat').value = e.latlng.lat.toFixed(6);
            document.getElementById('lng').value = e.latlng.lng.toFixed(6);
            if (pickPin) pickMapObj.removeLayer(pickPin);
            pickPin = L.marker(e.latlng).addTo(pickMapObj);
        });
    }

    function initTrackMap() {
        const m = L.map('citizenMap').setView([6.0535, 80.2210], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(m);
        const icon = L.divIcon({ html: '<div style="font-size:24px;">🚛</div>', iconSize: [28, 28] });
        const route = [[6.0535,80.2210],[6.0556,80.2234],[6.0578,80.2267],[6.0601,80.2289],[6.0535,80.2210]];
        const truck = L.marker(route[0], { icon }).addTo(m);
        let i = 0;
        setInterval(() => { i = (i + 1) % route.length; truck.setLatLng(route[i]); }, 1500);
    }
</script>
</body>
</html>