<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chowang - Premium Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#fdfaf3', 100: '#f6eedc', 200: '#eddcc1', 300: '#e1c39c',
                            400: '#d5a878', 500: '#c09c69', 600: '#af7b4b', 700: '#8a6a57',
                            800: '#755848', 900: '#634737',
                        }
                    },
                    fontFamily: { sans: ['Prompt', 'sans-serif'], serif: ['Playfair Display', 'serif'] }
                }
            }
        }
    </script>
    <style>
        body { background-color: #f8f6f2; }
        .glass-panel {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 10px 30px rgba(99, 71, 55, 0.05);
        }
        .fade-in { animation: fadeIn 0.4s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .table-wrap::-webkit-scrollbar { height: 6px; width: 6px; }
        .table-wrap::-webkit-scrollbar-thumb { background: #d5a878; border-radius: 4px; }
    </style>
</head>
<body class="text-gray-800 antialiased h-screen flex overflow-hidden">

    <!-- LOGIN SCREEN -->
    <div id="login-screen" class="absolute inset-0 z-50 bg-brand-900 flex items-center justify-center p-4 transition-opacity duration-500 bg-[url('https://images.unsplash.com/photo-1544161515-4ab6ce6db874?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80')] bg-cover bg-center">
        <div class="absolute inset-0 bg-brand-900/80 backdrop-blur-sm"></div>
        <div class="glass-panel p-10 rounded-3xl max-w-md w-full text-center relative overflow-hidden shadow-2xl z-10 scale-95 transition-transform duration-500 ease-out" id="login-box">
            <div class="w-16 h-16 mx-auto bg-brand-100 rounded-full flex items-center justify-center mb-6 text-brand-700 text-2xl border border-brand-200">
                <i class="fas fa-lock"></i>
            </div>
            <h1 class="font-serif text-3xl tracking-widest text-brand-900 mb-1">CHOWANG</h1>
            <p class="text-xs tracking-[0.2em] font-light text-brand-700 mb-8 uppercase">Secure Admin Access</p>
            
            <form id="admin-login-form" autocomplete="off">
                <input type="password" id="admin-pass" placeholder="Enter Admin Password (admin123)" class="w-full px-5 py-4 rounded-xl bg-white/80 border border-brand-200 text-brand-900 text-center focus:outline-none focus:ring-2 focus:ring-brand-400 mb-2 transition" required>
                <div id="login-error" class="text-red-500 text-xs mb-4 h-4 opacity-0 transition-opacity">Invalid password. Try 'admin123'.</div>
                <button type="submit" class="w-full py-4 bg-brand-800 text-white rounded-xl font-medium tracking-wide hover:bg-brand-900 transition shadow-lg flex justify-center items-center gap-2">
                    <i class="fas fa-key"></i> AUTHENTICATE
                </button>
            </form>
        </div>
    </div>

    <!-- MAIN APP SCREEN -->
    <div id="app-screen" class="flex w-full h-full opacity-0 pointer-events-none transition-opacity duration-500 absolute inset-0 bg-[#f8f6f2]">
        
        <!-- Sidebar -->
        <aside class="w-72 bg-brand-900 text-white flex flex-col shadow-2xl z-20 shrink-0">
            <div class="p-8 flex flex-col items-center border-b border-brand-800">
                <h1 class="font-serif text-2xl tracking-widest text-brand-300">CHOWANG</h1>
                <p class="text-xs tracking-[0.3em] font-light text-brand-200 mt-2 opacity-70">ADMINISTRATOR</p>
            </div>
            <nav class="flex-1 px-4 py-6 space-y-2">
                <button onclick="switchTab('bookings')" id="tab-bookings" class="w-full flex items-center gap-4 px-6 py-4 bg-brand-800 rounded-xl text-brand-100 font-medium transition group border border-brand-700">
                    <i class="fas fa-calendar-check text-brand-400 group-hover:scale-110 transition-transform"></i> 
                    <span data-en="All Bookings" data-th="รายการจองทั้งหมด">All Bookings</span>
                </button>
                <button onclick="switchTab('customers')" id="tab-customers" class="w-full flex items-center gap-4 px-6 py-4 hover:bg-white/5 rounded-xl text-brand-200/70 hover:text-white transition group border border-transparent">
                    <i class="fas fa-users text-brand-400 group-hover:scale-110 transition-transform"></i> 
                    <span data-en="Customer CRM" data-th="จัดการข้อมูลลูกค้า">Customer CRM</span>
                </button>
                <button onclick="switchTab('daily')" id="tab-daily" class="w-full flex items-center gap-4 px-6 py-4 hover:bg-white/5 rounded-xl text-brand-200/70 hover:text-white transition group border border-transparent">
                    <i class="fas fa-chart-line text-brand-400 group-hover:scale-110 transition-transform"></i> 
                    <span data-en="Daily Report" data-th="รายงานประจำวัน">Daily Report</span>
                </button>
                <a href="index.html" class="flex items-center gap-4 px-6 py-4 mt-8 hover:bg-white/5 rounded-xl text-brand-200/70 hover:text-white transition group border border-transparent">
                    <i class="fas fa-globe text-brand-200/50 group-hover:text-brand-400 group-hover:scale-110 transition-all"></i> 
                    <span data-en="Visit Live Site" data-th="ไปที่หน้าเว็บไซต์">Visit Live Site</span>
                </a>
            </nav>
            <div class="p-6 text-center">
                <button onclick="logout()" class="text-xs text-brand-200/50 hover:text-white transition uppercase tracking-wider"><i class="fas fa-sign-out-alt mr-1"></i> <span data-en="Lock System" data-th="ล็อกระบบ">Lock System</span></button>
                <div class="text-[10px] text-brand-200/30 uppercase tracking-widest mt-6">Created by Nathan Bilhroheem</div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col h-screen overflow-hidden relative">
            <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-brand-200/30 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3 pointer-events-none"></div>

            <header class="h-24 px-10 flex items-center justify-between z-10 shrink-0">
                <div>
                    <h2 id="header-title" class="font-serif text-3xl font-medium text-brand-900" data-en="Dashboard Overview" data-th="ภาพรวมระบบ">Dashboard Overview</h2>
                    <p id="header-desc" class="text-sm text-brand-700 mt-1" data-en="Manage and track your customer appointments beautifully." data-th="จัดการและติดตามการจองอย่างสวยงาม">Manage and track your customer appointments beautifully.</p>
                </div>
                <div class="flex gap-4">
                    <button id="lang-toggle-admin" onclick="toggleAdminLang()" class="px-5 py-2.5 bg-brand-50 text-brand-800 rounded-full shadow-sm hover:shadow-md border border-brand-200 font-medium transition-all flex items-center gap-2">
                        <i class="fas fa-globe text-brand-400"></i> <span id="lang-label">TH</span>
                    </button>
                    <button onclick="fetchAllData()" class="px-6 py-2.5 bg-white text-brand-800 rounded-full shadow-sm hover:shadow-md border border-brand-100 font-medium transition-all hover:-translate-y-0.5 flex items-center gap-2">
                        <i class="fas fa-sync-alt text-brand-500"></i> <span data-en="Refresh" data-th="รีเฟรช">Refresh</span>
                    </button>
                </div>
            </header>

            <!-- VIEW: BOOKINGS -->
            <div id="view-bookings" class="flex-1 flex flex-col overflow-hidden">
                <!-- Stats -->
                <div class="px-10 pb-6 grid grid-cols-1 md:grid-cols-3 gap-6 z-10 shrink-0">
                    <div class="glass-panel p-6 rounded-2xl flex items-center gap-5">
                        <div class="w-14 h-14 rounded-full bg-brand-50 flex items-center justify-center text-brand-600 text-xl border border-brand-100"><i class="fas fa-ticket-alt"></i></div>
                        <div><p class="text-xs text-brand-700 font-medium uppercase tracking-wider" data-en="Total Bookings" data-th="จำนวนการจอง">Total Bookings</p><h3 class="text-3xl font-serif text-brand-900 mt-1" id="stat-total">0</h3></div>
                    </div>
                    <div class="glass-panel p-6 rounded-2xl flex items-center gap-5">
                        <div class="w-14 h-14 rounded-full bg-amber-50 flex items-center justify-center text-amber-600 text-xl border border-amber-100"><i class="fas fa-clock"></i></div>
                        <div><p class="text-xs text-amber-700 font-medium uppercase tracking-wider" data-en="Pending" data-th="รอชำระเงิน">Pending</p><h3 class="text-3xl font-serif text-brand-900 mt-1" id="stat-pending">0</h3></div>
                    </div>
                    <div class="glass-panel p-6 rounded-2xl flex items-center gap-5">
                        <div class="w-14 h-14 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-600 text-xl border border-emerald-100"><i class="fas fa-check-double"></i></div>
                        <div><p class="text-xs text-emerald-700 font-medium uppercase tracking-wider" data-en="Confirmed & Paid" data-th="ชำระเงินแล้ว">Confirmed & Paid</p><h3 class="text-3xl font-serif text-brand-900 mt-1" id="stat-paid">0</h3></div>
                    </div>
                </div>

                <!-- Table -->
                <div class="px-10 pb-10 flex-1 overflow-hidden z-10">
                    <div class="glass-panel rounded-2xl h-full flex flex-col border border-brand-100/50 shadow-xl overflow-hidden">
                        <div class="px-8 py-5 border-b border-brand-100 bg-white/50 flex justify-between items-center"><h3 class="font-serif text-xl text-brand-900" data-en="Recent Appointments" data-th="การจองล่าสุด">Recent Appointments</h3></div>
                        <div class="flex-1 overflow-auto table-wrap p-0">
                            <table class="w-full text-left border-collapse">
                                <thead class="sticky top-0 bg-brand-50/95 backdrop-blur shadow-sm z-10">
                                    <tr>
                                        <th class="px-8 py-4 text-xs font-semibold text-brand-800 uppercase tracking-widest" data-en="Schedule" data-th="ตารางเวลา">Schedule</th>
                                        <th class="px-8 py-4 text-xs font-semibold text-brand-800 uppercase tracking-widest" data-en="Customer Info" data-th="ข้อมูลลูกค้า">Customer Info</th>
                                        <th class="px-8 py-4 text-xs font-semibold text-brand-800 uppercase tracking-widest" data-en="Service" data-th="บริการ">Service</th>
                                        <th class="px-8 py-4 text-xs font-semibold text-brand-800 uppercase tracking-widest" data-en="Status" data-th="สถานะ">Status</th>
                                        <th class="px-8 py-4 text-xs font-semibold text-brand-800 uppercase tracking-widest whitespace-nowrap text-right" data-en="Actions" data-th="จัดการ">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="table-bookings" class="divide-y divide-brand-100/50"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- VIEW: CUSTOMERS -->
            <div id="view-customers" class="hidden flex-1 flex flex-col overflow-hidden px-10 pb-10 z-10">
                <div class="glass-panel rounded-2xl h-full flex flex-col border border-brand-100/50 shadow-xl overflow-hidden">
                    <div class="px-8 py-5 border-b border-brand-100 bg-white/50 flex justify-between items-center">
                        <h3 class="font-serif text-xl text-brand-900">Customer Database</h3>
                        <div class="text-sm font-medium text-brand-600 bg-brand-50 px-3 py-1 rounded-full"><i class="fas fa-users mr-1"></i> <span id="stat-users">0</span> Registered</div>
                    </div>
                    <div class="flex-1 overflow-auto table-wrap p-0">
                        <table class="w-full text-left border-collapse">
                            <thead class="sticky top-0 bg-brand-50/95 backdrop-blur shadow-sm z-10">
                                <tr>
                                    <th class="px-8 py-4 text-xs font-semibold text-brand-800 uppercase tracking-widest">Customer Name</th>
                                    <th class="px-8 py-4 text-xs font-semibold text-brand-800 uppercase tracking-widest">Contact Email</th>
                                    <th class="px-8 py-4 text-xs font-semibold text-brand-800 uppercase tracking-widest text-center">Total Visits</th>
                                    <th class="px-8 py-4 text-xs font-semibold text-brand-800 uppercase tracking-widest text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="table-customers" class="divide-y divide-brand-100/50"></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- VIEW: DAILY REPORT -->
            <div id="view-daily" class="hidden flex-1 flex flex-col overflow-hidden px-10 pb-10 z-10">
                <div class="mb-6 flex justify-between items-end shrink-0">
                    <div class="flex gap-4">
                        <div class="glass-panel px-6 py-4 rounded-2xl">
                            <p class="text-xs text-brand-600 font-medium uppercase">Total Customers</p>
                            <h3 class="text-2xl font-serif text-brand-900 mt-1" id="daily-customers">0</h3>
                        </div>
                        <div class="glass-panel px-6 py-4 rounded-2xl">
                            <p class="text-xs text-brand-600 font-medium uppercase">Total Revenue</p>
                            <h3 class="text-2xl font-serif text-brand-900 mt-1" id="daily-revenue">฿0</h3>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <button onclick="openWalkinModal()" class="glass-panel px-6 py-2.5 rounded-xl text-brand-800 font-medium hover:bg-white transition flex items-center gap-2 shadow-sm">
                            <i class="fas fa-plus"></i> Add Walk-in
                        </button>
                        <div class="glass-panel px-4 py-2 rounded-xl flex items-center gap-3 shadow-sm">
                            <label class="text-sm font-medium text-brand-700"><i class="far fa-calendar-alt mr-1"></i> Select Date:</label>
                            <input type="date" id="daily-date-picker" class="bg-transparent border-none text-brand-900 focus:outline-none font-medium text-lg" onchange="renderDailyReport()">
                        </div>
                    </div>
                </div>
                <!-- Therapist Revenue Section -->
                <div class="mb-6 fade-in" id="therapist-revenue-container"></div>
                <div class="glass-panel rounded-2xl flex-1 flex flex-col border border-brand-100/50 shadow-xl overflow-hidden">
                    <div class="px-8 py-5 border-b border-brand-100 bg-white/50 flex justify-between items-center">
                        <h3 class="font-serif text-xl text-brand-900">Daily Service Log</h3>
                    </div>
                    <div class="flex-1 overflow-auto table-wrap p-0">
                        <table class="w-full text-left border-collapse">
                            <thead class="sticky top-0 bg-brand-50/95 backdrop-blur shadow-sm z-10">
                                <tr>
                                    <th class="px-6 py-4 text-xs font-semibold text-brand-800 uppercase tracking-widest" data-en="Customer" data-th="ลูกค้า">Customer</th>
                                    <th class="px-6 py-4 text-xs font-semibold text-brand-800 uppercase tracking-widest" data-en="Therapist" data-th="หมอนวด">Therapist</th>
                                    <th class="px-6 py-4 text-xs font-semibold text-brand-800 uppercase tracking-widest" data-en="Time" data-th="เวลา">Time</th>
                                    <th class="px-6 py-4 text-xs font-semibold text-brand-800 uppercase tracking-widest" data-en="Service" data-th="บริการ">Service</th>
                                    <th class="px-6 py-4 text-xs font-semibold text-brand-800 uppercase tracking-widest" data-en="Price" data-th="ราคา">Price</th>
                                    <th class="px-6 py-4 text-xs font-semibold text-brand-800 uppercase tracking-widest text-right" data-en="Actions" data-th="จัดการ">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="table-daily" class="divide-y divide-brand-100/50"></tbody>
                        </table>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <!-- WALK-IN BOOKING MODAL -->
    <div id="walkin-modal" class="fixed inset-0 z-[100] bg-brand-900/60 backdrop-blur-sm hidden flex items-center justify-center p-4 transition-opacity opacity-0 duration-300">
        <div class="glass-panel w-full max-w-lg rounded-3xl shadow-2xl overflow-hidden flex flex-col transform scale-95 transition-transform duration-300" id="walkin-modal-content">
            <div class="px-8 py-6 border-b border-brand-100 bg-white flex justify-between items-center">
                <div>
                    <h2 class="font-serif text-2xl text-brand-900">Add Walk-in</h2>
                    <p class="text-sm text-brand-600 mt-1">Record a new walk-in customer</p>
                </div>
                <button onclick="closeWalkinModal()" class="w-10 h-10 rounded-full bg-brand-50 text-brand-600 hover:bg-brand-100 transition-colors flex items-center justify-center">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-8 bg-[#f8f6f2] space-y-4 max-h-[70vh] overflow-y-auto w-full">
                <div>
                    <label class="block text-xs font-semibold text-brand-700 uppercase tracking-wider mb-2">Customer Name</label>
                    <input type="text" id="walkin-user" class="w-full px-4 py-3 rounded-xl bg-white border border-brand-200 text-brand-900 focus:outline-none focus:ring-2 focus:ring-brand-400 transition" placeholder="e.g. John Doe">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-brand-700 uppercase tracking-wider mb-2">Service Type</label>
                    <select id="walkin-service" class="w-full px-4 py-3 rounded-xl bg-white border border-brand-200 text-brand-900 focus:outline-none focus:ring-2 focus:ring-brand-400 transition">
                        <optgroup label="Relaxation Massage / นวดผ่อนคลาย">
                            <option value="Royal Thai Massage">Royal Thai Massage</option>
                            <option value="Relaxing Oil Massage">Relaxing Oil Massage</option>
                            <option value="Aromatherapy Oil Massage">Aromatherapy Oil Massage</option>
                            <option value="Golden Silk Oil Massage">Golden Silk Oil Massage</option>
                            <option value="Foot Reflexology">Foot Reflexology</option>
                        </optgroup>
                        <optgroup label="Target Relief Massage / นวดบรรเทาเฉพาะจุด">
                            <option value="Neck & Shoulder Relief">Neck & Shoulder Relief</option>
                            <option value="Foot, Neck & Shoulder Relaxation">Foot, Neck & Shoulder Relaxation</option>
                        </optgroup>
                        <optgroup label="Therapeutic Massage / นวดแก้อาการ">
                            <option value="Office Stress Relief Massage">Office Stress Relief Massage</option>
                            <option value="Sports Recovery Massage">Sports Recovery Massage</option>
                            <option value="Thai Balm Therapy">Thai Balm Therapy</option>
                            <option value="Thai Herbal Compress Therapy">Thai Herbal Compress Therapy</option>
                        </optgroup>
                        <optgroup label="Body Scrub / สครับผิว (45min)">
                            <option value="Body Scrub">Body Scrub</option>
                            <option value="Pearl Protein Radiance Scrub">Pearl Protein Radiance Scrub</option>
                            <option value="24K Gold Luxury Body Scrub">24K Gold Luxury Body Scrub</option>
                        </optgroup>
                        <option value="Other">Other / Custom</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-brand-700 uppercase tracking-wider mb-2">Therapist Name</label>
                    <input type="text" id="walkin-therapist" class="w-full px-4 py-3 rounded-xl bg-white border border-brand-200 text-brand-900 focus:outline-none focus:ring-2 focus:ring-brand-400 transition" placeholder="Name of Therapist">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-brand-700 uppercase tracking-wider mb-2">Date</label>
                    <input type="date" id="walkin-date" class="w-full px-4 py-3 rounded-xl bg-white border border-brand-200 text-brand-900 focus:outline-none focus:ring-2 focus:ring-brand-400 transition">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-brand-700 uppercase tracking-wider mb-2" data-en="Start Time" data-th="เวลาเริ่ม">Start Time</label>
                        <input type="time" id="walkin-start" class="w-full px-4 py-3 rounded-xl bg-white border border-brand-200 text-brand-900 focus:outline-none focus:ring-2 focus:ring-brand-400 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-brand-700 uppercase tracking-wider mb-2" data-en="Duration" data-th="ระยะเวลา">Duration</label>
                        <select id="walkin-duration" class="w-full px-4 py-3 rounded-xl bg-white border border-brand-200 text-brand-900 focus:outline-none focus:ring-2 focus:ring-brand-400 transition">
                            <option value="60">60 mins (1 hr)</option>
                            <option value="90">90 mins (1.5 hrs)</option>
                            <option value="120">120 mins (2 hrs)</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-brand-700 uppercase tracking-wider mb-2">Price (THB)</label>
                        <input type="number" id="walkin-price" class="w-full px-4 py-3 rounded-xl bg-white border border-brand-200 text-brand-900 focus:outline-none focus:ring-2 focus:ring-brand-400 transition" placeholder="e.g. 500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-brand-700 uppercase tracking-wider mb-2">Status</label>
                        <select id="walkin-status" class="w-full px-4 py-3 rounded-xl bg-white border border-brand-200 text-brand-900 focus:outline-none focus:ring-2 focus:ring-brand-400 transition">
                            <option value="Paid">Paid</option>
                            <option value="Pending">Pending</option>
                        </select>
                    </div>
                </div>
                
                <button onclick="saveWalkinBooking()" class="w-full py-4 mt-2 bg-brand-800 text-white rounded-xl font-medium tracking-wide hover:bg-brand-900 transition shadow-lg flex justify-center items-center gap-2">
                    <i class="fas fa-plus-circle"></i> Add Walk-in Booking
                </button>
            </div>
        </div>
    </div>

    <!-- EDIT BOOKING MODAL -->
    <div id="edit-modal" class="fixed inset-0 z-[100] bg-brand-900/60 backdrop-blur-sm hidden flex items-center justify-center p-4 transition-opacity opacity-0 duration-300">
        <div class="glass-panel w-full max-w-md rounded-3xl shadow-2xl overflow-hidden flex flex-col transform scale-95 transition-transform duration-300" id="edit-modal-content">
            <div class="px-8 py-6 border-b border-brand-100 bg-white flex justify-between items-center">
                <div>
                    <h2 class="font-serif text-2xl text-brand-900">Edit Details</h2>
                    <p class="text-sm text-brand-600 mt-1" id="edit-booking-name">Customer</p>
                </div>
                <button onclick="closeEditModal()" class="w-10 h-10 rounded-full bg-brand-50 text-brand-600 hover:bg-brand-100 transition-colors flex items-center justify-center">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-8 bg-[#f8f6f2] space-y-4">
                <input type="hidden" id="edit-booking-id">
                <div>
                    <label class="block text-xs font-semibold text-brand-700 uppercase tracking-wider mb-2">Service Type</label>
                    <select id="edit-service" class="w-full px-4 py-3 rounded-xl bg-white border border-brand-200 text-brand-900 focus:outline-none focus:ring-2 focus:ring-brand-400 transition">
                        <option value="">(Keep current or select new)</option>
                        <optgroup label="Relaxation Massage / นวดผ่อนคลาย">
                            <option value="Royal Thai Massage">Royal Thai Massage</option>
                            <option value="Relaxing Oil Massage">Relaxing Oil Massage</option>
                            <option value="Aromatherapy Oil Massage">Aromatherapy Oil Massage</option>
                            <option value="Golden Silk Oil Massage">Golden Silk Oil Massage</option>
                            <option value="Foot Reflexology">Foot Reflexology</option>
                        </optgroup>
                        <optgroup label="Target Relief Massage / นวดบรรเทาเฉพาะจุด">
                            <option value="Neck & Shoulder Relief">Neck & Shoulder Relief</option>
                            <option value="Foot, Neck & Shoulder Relaxation">Foot, Neck & Shoulder Relaxation</option>
                        </optgroup>
                        <optgroup label="Therapeutic Massage / นวดแก้อาการ">
                            <option value="Office Stress Relief Massage">Office Stress Relief Massage</option>
                            <option value="Sports Recovery Massage">Sports Recovery Massage</option>
                            <option value="Thai Balm Therapy">Thai Balm Therapy</option>
                            <option value="Thai Herbal Compress Therapy">Thai Herbal Compress Therapy</option>
                        </optgroup>
                        <optgroup label="Body Scrub / สครับผิว (45min)">
                            <option value="Body Scrub">Body Scrub</option>
                            <option value="Pearl Protein Radiance Scrub">Pearl Protein Radiance Scrub</option>
                            <option value="24K Gold Luxury Body Scrub">24K Gold Luxury Body Scrub</option>
                        </optgroup>
                        <option value="Other">Other / Custom</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-brand-700 uppercase tracking-wider mb-2">Therapist Name</label>
                    <input type="text" id="edit-therapist" class="w-full px-4 py-3 rounded-xl bg-white border border-brand-200 text-brand-900 focus:outline-none focus:ring-2 focus:ring-brand-400 transition" placeholder="Name of Therapist">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-brand-700 uppercase tracking-wider mb-2" data-en="Start Time" data-th="เวลาเริ่ม">Start Time</label>
                        <input type="time" id="edit-start" class="w-full px-4 py-3 rounded-xl bg-white/50 border border-brand-100 text-brand-900 focus:outline-none transition" disabled>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-brand-700 uppercase tracking-wider mb-2" data-en="Duration" data-th="ระยะเวลา">Duration</label>
                        <select id="edit-duration" class="w-full px-4 py-3 rounded-xl bg-white border border-brand-200 text-brand-900 focus:outline-none focus:ring-2 focus:ring-brand-400 transition">
                            <option value="60">60 mins (1 hr)</option>
                            <option value="90">90 mins (1.5 hrs)</option>
                            <option value="120">120 mins (2 hrs)</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-brand-700 uppercase tracking-wider mb-2">Price (THB)</label>
                    <input type="number" id="edit-price" class="w-full px-4 py-3 rounded-xl bg-white border border-brand-200 text-brand-900 focus:outline-none focus:ring-2 focus:ring-brand-400 transition" placeholder="e.g. 500">
                </div>
                <button onclick="saveEditBooking()" class="w-full py-4 mt-2 bg-brand-800 text-white rounded-xl font-medium tracking-wide hover:bg-brand-900 transition shadow-lg flex justify-center items-center gap-2">
                    <i class="fas fa-save"></i> Save Details
                </button>
            </div>
        </div>
    </div>

    <!-- CUSTOMER HISTORY MODAL -->
    <div id="history-modal" class="fixed inset-0 z-[100] bg-brand-900/60 backdrop-blur-sm hidden flex items-center justify-center p-4 transition-opacity opacity-0 duration-300">
        <div class="glass-panel w-full max-w-2xl rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[85vh] transform scale-95 transition-transform duration-300" id="history-modal-content">
            <div class="px-8 py-6 border-b border-brand-100 bg-white flex justify-between items-center">
                <div>
                    <h2 class="font-serif text-2xl text-brand-900" id="hist-name">Customer Name</h2>
                    <p class="text-sm text-brand-600 mt-1">Booking History Overview</p>
                </div>
                <button onclick="closeHistoryModal()" class="w-10 h-10 rounded-full bg-brand-50 text-brand-600 hover:bg-brand-100 transition-colors flex items-center justify-center">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="flex-1 overflow-auto p-0 bg-[#f8f6f2]/50">
                <table class="w-full text-left border-collapse">
                    <thead class="sticky top-0 bg-brand-100/90 backdrop-blur shadow-sm z-10">
                        <tr>
                            <th class="px-8 py-3 text-xs font-semibold text-brand-800 uppercase tracking-widest">Date & Time</th>
                            <th class="px-8 py-3 text-xs font-semibold text-brand-800 uppercase tracking-widest">Service/Package</th>
                            <th class="px-8 py-3 text-xs font-semibold text-brand-800 uppercase tracking-widest text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody id="table-history" class="divide-y divide-brand-100/50 bg-white/40"></tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // === AUTHENTICATION LOGIC ===
        const loginScreen = document.getElementById('login-screen');
        const appScreen = document.getElementById('app-screen');
        const loginBox = document.getElementById('login-box');
        
        function checkAuth() {
            if(sessionStorage.getItem('chowang_admin') === 'true') {
                loginScreen.style.opacity = '0';
                loginScreen.style.pointerEvents = 'none';
                appScreen.style.opacity = '1';
                appScreen.style.pointerEvents = 'auto';
                fetchAllData();
            } else {
                loginBox.style.transform = 'scale(1)';
            }
        }

        document.getElementById('admin-login-form').addEventListener('submit', (e) => {
            e.preventDefault();
            const pass = document.getElementById('admin-pass').value;
            if(pass === 'admin123') {
                sessionStorage.setItem('chowang_admin', 'true');
                document.getElementById('login-error').style.opacity = '0';
                checkAuth();
            } else {
                const err = document.getElementById('login-error');
                err.style.opacity = '1';
                loginBox.classList.add('animate-pulse');
                setTimeout(() => loginBox.classList.remove('animate-pulse'), 500);
            }
        });

        function logout() {
            sessionStorage.removeItem('chowang_admin');
            window.location.reload();
        }

        // === TAB LOGIC ===
        const langDict = {
            'bookings': { title: { en: 'Dashboard Overview', th: 'ภาพรวมระบบ' }, desc: { en: 'Manage and track your customer appointments beautifully.', th: 'จัดการและติดตามการจองอย่างสวยงาม' } },
            'customers': { title: { en: 'Customer CRM', th: 'ข้อมูลลูกค้า' }, desc: { en: 'Track loyalty and accumulated visits of registered members.', th: 'ติดตามสมาชิกและการใช้บริการ' } },
            'daily': {  title: { en: 'Daily Report', th: 'รายงานประจำวัน' }, desc: { en: 'Monitor daily revenue, customers, and therapist assignments.', th: 'ตรวจสอบรายได้และหมอนวดประจำวัน' } }
        };

        function switchTab(tab) {
            document.getElementById('view-bookings').classList.add('hidden');
            document.getElementById('view-customers').classList.add('hidden');
            document.getElementById('view-daily')?.classList.add('hidden');
            
            // Reset styles
            document.getElementById('tab-bookings').className = "w-full flex items-center gap-4 px-6 py-4 hover:bg-white/5 rounded-xl text-brand-200/70 hover:text-white transition group border border-transparent";
            document.getElementById('tab-customers').className = "w-full flex items-center gap-4 px-6 py-4 hover:bg-white/5 rounded-xl text-brand-200/70 hover:text-white transition group border border-transparent";
            if(document.getElementById('tab-daily')) document.getElementById('tab-daily').className = "w-full flex items-center gap-4 px-6 py-4 hover:bg-white/5 rounded-xl text-brand-200/70 hover:text-white transition group border border-transparent";
            
            // Activate target
            document.getElementById(`view-${tab}`).classList.remove('hidden');
            document.getElementById(`tab-${tab}`).className = "w-full flex items-center gap-4 px-6 py-4 bg-brand-800 rounded-xl text-brand-100 font-medium transition group border border-brand-700";
            
            if(langDict[tab]) {
                const titleEl = document.getElementById('header-title');
                const descEl = document.getElementById('header-desc');
                titleEl.setAttribute('data-en', langDict[tab].title.en);
                titleEl.setAttribute('data-th', langDict[tab].title.th);
                descEl.setAttribute('data-en', langDict[tab].desc.en);
                descEl.setAttribute('data-th', langDict[tab].desc.th);
                applyAdminLang(); // Re-apply to set strings correctly
            }

            if (tab === 'daily') {
                if(!document.getElementById('daily-date-picker').value) {
                    const today = new Date();
                    document.getElementById('daily-date-picker').value = `${today.getFullYear()}-${String(today.getMonth()+1).padStart(2,'0')}-${String(today.getDate()).padStart(2,'0')}`;
                }
                renderDailyReport();
            }
        }
        
        // === TRANSLATION LOGIC ===
        function toggleAdminLang() {
            const currentLang = localStorage.getItem('chowang_admin_lang') === 'th' ? 'en' : 'th';
            localStorage.setItem('chowang_admin_lang', currentLang);
            applyAdminLang();
        }

        function applyAdminLang() {
            const lang = localStorage.getItem('chowang_admin_lang') || 'en';
            const label = document.getElementById('lang-label');
            if(label) label.innerText = lang.toUpperCase() === 'EN' ? 'TH' : 'EN';
            
            document.querySelectorAll('[data-en][data-th]').forEach(el => {
                const tr = el.getAttribute(`data-${lang}`);
                if(tr) {
                    if(el.tagName === 'OPTGROUP') el.label = tr;
                    else el.innerText = tr;
                }
            });
        }

        // === DATA LOGIC ===
        let globalBookings = [];
        let globalUsers = [];

        async function fetchAllData() {
            document.getElementById('table-bookings').innerHTML = '<tr><td colspan="5" class="px-8 py-10 text-center text-brand-500 italic"><i class="fas fa-spinner fa-spin mr-2"></i> Loading data...</td></tr>';
            document.getElementById('table-customers').innerHTML = '<tr><td colspan="4" class="px-8 py-10 text-center text-brand-500 italic"><i class="fas fa-spinner fa-spin mr-2"></i> Loading users...</td></tr>';
            
            // 1. Fetch Bookings
            let apiBookings = [];
            try {
                const controller = new AbortController();
                const timeoutId = setTimeout(() => controller.abort(), 2000);
                const res = await fetch('api.php', { signal: controller.signal });
                clearTimeout(timeoutId);
                const parsed = await res.json();
                if(Array.isArray(parsed)) apiBookings = parsed;
            } catch(e) {}

            let localBookings = [];
            try {
                const stored = localStorage.getItem('chowang_bookings');
                if(stored) localBookings = JSON.parse(stored);
                if(!Array.isArray(localBookings)) localBookings = [];
            } catch(e) {}
            
            const mergedB = new Map();
            localBookings.forEach(d => mergedB.set(d.id, d));
            apiBookings.forEach(d => mergedB.set(d.id, d));
            globalBookings = Array.from(mergedB.values());
            globalBookings.sort((a,b) => new Date(b.date+' '+b.time) - new Date(a.date+' '+a.time));

            // 2. Fetch Users
            let apiUsers = [];
            try {
                const controller = new AbortController();
                const timeoutId = setTimeout(() => controller.abort(), 2000);
                const res = await fetch('api.php', { 
                    method: 'POST', 
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({action: 'get_users'}),
                    signal: controller.signal 
                });
                clearTimeout(timeoutId);
                const parsed = await res.json();
                if(parsed.success && Array.isArray(parsed.users)) apiUsers = parsed.users;
            } catch(e) {}

            let localUsers = [];
            try {
                const stored = localStorage.getItem('chowang_users');
                if(stored) localUsers = JSON.parse(stored);
                if(!Array.isArray(localUsers)) localUsers = [];
            } catch(e) {}

            const mergedU = new Map();
            localUsers.forEach(d => mergedU.set(d.email, d));
            apiUsers.forEach(d => mergedU.set(d.email, d));
            globalUsers = Array.from(mergedU.values());
            globalUsers.sort((a,b) => new Date(b.created_at) - new Date(a.created_at));

            renderBookings();
            renderCustomers();
        }

        function renderBookings() {
            document.getElementById('stat-total').innerText = globalBookings.length;
            document.getElementById('stat-pending').innerText = globalBookings.filter(d => d.status === 'Pending').length;
            document.getElementById('stat-paid').innerText = globalBookings.filter(d => d.status === 'Paid').length;

            const tbody = document.getElementById('table-bookings');
            tbody.innerHTML = '';
            
            if (globalBookings.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="px-8 py-16 text-center text-brand-400 font-medium">No bookings arrived yet.</td></tr>';
                return;
            }

            globalBookings.forEach((row, i) => {
                const isPaid = row.status === 'Paid';
                const statusBadge = isPaid 
                    ? `<span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">Paid</span>`
                    : `<span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200">Pending</span>`;

                const tr = document.createElement('tr');
                tr.className = `hover:bg-brand-50/50 transition-colors fade-in`;
                tr.style.animationDelay = `${i * 0.05}s`;
                
                const d = new Date(row.date);
                const dateStr = d.toLocaleDateString('en-US', { day: 'numeric', month: 'short', year: 'numeric' });

                tr.innerHTML = `
                    <td class="px-8 py-4 whitespace-nowrap">
                        <div class="font-serif text-brand-900 text-lg">${dateStr}</div>
                        <div class="text-sm font-medium text-brand-600 mt-0.5"><i class="far fa-clock mr-1"></i> ${row.time}</div>
                    </td>
                    <td class="px-8 py-4">
                        <div class="font-medium text-brand-900">${row.user || 'Unknown'}</div>
                        <div class="text-sm text-brand-500 mt-0.5"><i class="fas fa-phone-alt text-xs opacity-70 mr-1"></i> ${row.phone || '-'}</div>
                    </td>
                    <td class="px-8 py-4">
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-brand-50 border border-brand-100 rounded-lg text-sm text-brand-800">
                            <i class="fas fa-spa text-brand-400"></i> ${row.service || 'Default Session'}
                        </div>
                    </td>
                    <td class="px-8 py-4 whitespace-nowrap">${statusBadge}</td>
                    <td class="px-8 py-4 whitespace-nowrap text-right">
                        ${!isPaid ? 
                            `<button onclick="updateStatus('${row.id}', 'Paid')" class="w-8 h-8 rounded-full bg-emerald-50 text-emerald-600 hover:bg-emerald-100 hover:scale-110 transition-all shadow-sm mx-1" title="Mark as Paid"><i class="fas fa-check"></i></button>` 
                            : `<button onclick="updateStatus('${row.id}', 'Pending')" class="w-8 h-8 rounded-full bg-amber-50 text-amber-600 hover:bg-amber-100 hover:scale-110 transition-all shadow-sm mx-1" title="Revert to Pending"><i class="fas fa-undo"></i></button>`
                        }
                        <button onclick="openEditModal('${row.id}')" class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 hover:bg-blue-100 hover:scale-110 transition-all shadow-sm mx-1" title="Edit Details"><i class="fas fa-pen"></i></button>
                        <button onclick="deleteBooking('${row.id}')" class="w-8 h-8 rounded-full bg-red-50 text-red-600 hover:bg-red-100 hover:scale-110 transition-all shadow-sm mx-1" title="Cancel & Delete"><i class="fas fa-times"></i></button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }

        function renderCustomers() {
            document.getElementById('stat-users').innerText = globalUsers.length;
            const tbody = document.getElementById('table-customers');
            tbody.innerHTML = '';

            if (globalUsers.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" class="px-8 py-16 text-center text-brand-400 font-medium">No members registered yet.</td></tr>';
                return;
            }

            globalUsers.forEach((user, i) => {
                // Calculate total visits matching this user
                // Matches either exact username or exact email if we mapped it, but bookings only store 'user' (name) right now in the basic flow
                const matchingBookings = globalBookings.filter(b => b.user.toLowerCase() === user.name.toLowerCase());
                const totalVisits = matchingBookings.length;

                const tr = document.createElement('tr');
                tr.className = `hover:bg-brand-50/50 transition-colors fade-in`;
                tr.style.animationDelay = `${i * 0.05}s`;
                
                const d = new Date(user.created_at);
                const dateStr = d.toLocaleDateString('en-US', { day: 'numeric', month: 'long', year: 'numeric' });

                tr.innerHTML = `
                    <td class="px-8 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-brand-100 text-brand-700 flex items-center justify-center font-serif text-lg">${user.name.charAt(0).toUpperCase()}</div>
                            <div class="font-medium text-brand-900 text-lg">${user.name}</div>
                        </div>
                    </td>
                    <td class="px-8 py-4 text-brand-600">${user.email || '-'}</td>
                    <td class="px-8 py-4 text-center">
                        <div class="inline-flex items-center justify-center min-w-[3rem] px-3 py-1.5 bg-brand-50 border border-brand-200 text-brand-800 rounded-lg text-sm font-semibold shadow-sm">
                            ${totalVisits}
                        </div>
                    </td>
                    <td class="px-8 py-4 text-sm text-brand-500 whitespace-nowrap text-right">
                        <button onclick="openHistoryModal('${user.name.replace(/'/g, "\\'")}')" class="px-4 py-2 bg-brand-800 text-brand-50 rounded-xl hover:bg-brand-900 transition-colors shadow-sm text-xs font-medium tracking-wide">
                            <i class="fas fa-list-ul mr-1"></i> View History
                        </button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }

        async function updateStatus(id, newStatus) {
            try {
                await fetch('api.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ action: 'update_status', id, status: newStatus }) });
            } catch(e) {}
            
            let localData = [];
            try { localData = JSON.parse(localStorage.getItem('chowang_bookings') || '[]'); if (!Array.isArray(localData)) localData = []; } catch(e) {}
            localData = localData.map(d => { if(d.id === id) d.status = newStatus; return d; });
            localStorage.setItem('chowang_bookings', JSON.stringify(localData));
            fetchAllData();
        }

        async function deleteBooking(id) {
            if(!confirm('Delete this reservation permanently?')) return;
            try {
                await fetch('api.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ action: 'delete', id }) });
            } catch(e) {}
            
            let localData = [];
            try { localData = JSON.parse(localStorage.getItem('chowang_bookings') || '[]'); if (!Array.isArray(localData)) localData = []; } catch(e) {}
            localData = localData.filter(d => d.id !== id);
            localStorage.setItem('chowang_bookings', JSON.stringify(localData));
            fetchAllData();
        }

        function renderDailyReport() {
            const dateStr = document.getElementById('daily-date-picker').value;
            if(!dateStr) return;
            
            const dailyBookings = globalBookings.filter(b => b.date === dateStr);
            let revenue = 0;
            const therapistMap = {};
            
            const tbody = document.getElementById('table-daily');
            tbody.innerHTML = '';
            
            if(dailyBookings.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-10 text-center text-brand-400 font-medium" data-en="No services recorded for this date." data-th="ไม่มีรายการจองในวันนี้">No services recorded for this date.</td></tr>';
            } else {
                dailyBookings.forEach((row, i) => {
                    const price = parseFloat(row.price) || 0;
                    if(row.status === 'Paid') {
                        revenue += price;
                        const tName = row.therapist || 'Unassigned';
                        therapistMap[tName] = (therapistMap[tName] || 0) + price;
                    }
                    
                    const timeRange = row.end_time ? `${row.time} - ${row.end_time}` : row.time;
                    const therapist = row.therapist || '<span class="italic text-brand-300">Unassigned</span>';
                    const priceDisplay = row.price ? `฿${row.price}` : '-';
                    
                    const tr = document.createElement('tr');
                    tr.className = `hover:bg-brand-50/50 transition-colors fade-in`;
                    tr.style.animationDelay = `${i * 0.05}s`;
                    tr.innerHTML = `
                        <td class="px-6 py-4 font-medium text-brand-900">${row.user || 'Unknown'}</td>
                        <td class="px-6 py-4 text-brand-800">${therapist}</td>
                        <td class="px-6 py-4 text-brand-600"><i class="far fa-clock text-xs mr-1 opacity-70"></i> ${timeRange}</td>
                        <td class="px-6 py-4 text-brand-700">${row.service || '-'}</td>
                        <td class="px-6 py-4 font-semibold ${row.status === 'Paid' ? 'text-emerald-600' : 'text-amber-600'}">
                            ${priceDisplay} ${row.status !== 'Paid' ? '<span class="text-[10px] font-normal opacity-70 ml-1">(Pending)</span>' : ''}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            ${row.status !== 'Paid' ? 
                                `<button onclick="updateStatus('${row.id}', 'Paid')" class="w-8 h-8 rounded-full bg-emerald-50 text-emerald-600 hover:bg-emerald-100 hover:scale-110 transition-all shadow-sm mx-1" title="Mark as Paid"><i class="fas fa-check"></i></button>` : 
                                `<button onclick="updateStatus('${row.id}', 'Pending')" class="w-8 h-8 rounded-full bg-amber-50 text-amber-600 hover:bg-amber-100 hover:scale-110 transition-all shadow-sm mx-1" title="Revert to Pending"><i class="fas fa-undo"></i></button>`
                            }
                            <button onclick="openEditModal('${row.id}')" class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 hover:bg-blue-100 hover:scale-110 transition-all shadow-sm mx-1" title="Edit Details"><i class="fas fa-pen"></i></button>
                            <button onclick="deleteBooking('${row.id}')" class="w-8 h-8 rounded-full bg-red-50 text-red-600 hover:bg-red-100 hover:scale-110 transition-all shadow-sm mx-1" title="Cancel & Delete"><i class="fas fa-times"></i></button>
                        </td>
                    `;
                    tbody.appendChild(tr);
                });
            }
            
            document.getElementById('daily-customers').innerText = dailyBookings.length;
            document.getElementById('daily-revenue').innerText = `฿${revenue.toLocaleString()}`;
            
            // Render Therapist Earnings
            const revContainer = document.getElementById('therapist-revenue-container');
            if(Object.keys(therapistMap).length > 0) {
                let html = '<div class="glass-panel px-6 py-5 rounded-2xl flex gap-6 overflow-x-auto shadow-sm items-center"><div class="text-sm font-semibold text-brand-800 shrink-0 whitespace-nowrap self-center" data-en="Therapist Revenue:" data-th="รายได้แบ่งตามหมอนวด:"><i class="fas fa-hand-holding-usd text-brand-500 mr-2"></i>Therapist Revenue:</div>';
                for(let t in therapistMap) {
                    html += `<div class="shrink-0 flex items-center gap-3 bg-white/70 px-4 py-2 rounded-xl border border-brand-100 shadow-sm"><div class="w-8 h-8 rounded-full bg-brand-50 text-brand-600 flex items-center justify-center font-serif">${t.charAt(0)}</div><div><p class="text-[10px] font-bold uppercase text-brand-500 tracking-wider">${t}</p><p class="text-sm font-semibold text-brand-900">฿${therapistMap[t].toLocaleString()}</p></div></div>`;
                }
                html += '</div>';
                revContainer.innerHTML = html;
            } else {
                revContainer.innerHTML = '';
            }
        }

        function openEditModal(id) {
            const booking = globalBookings.find(b => b.id === id);
            if(!booking) return;
            
            document.getElementById('edit-booking-id').value = booking.id;
            document.getElementById('edit-booking-name').innerText = `${booking.user} - ${booking.date}`;
            document.getElementById('edit-service').value = booking.service || '';
            document.getElementById('edit-therapist').value = booking.therapist || '';
            document.getElementById('edit-start').value = booking.time || '';
            
            let dur = '60';
            if(booking.time && booking.end_time) {
                try {
                    const [h1, m1] = booking.time.split(':').map(Number);
                    const [h2, m2] = booking.end_time.split(':').map(Number);
                    let diff = (h2*60 + m2) - (h1*60 + m1);
                    if(diff < 0) diff += 24*60;
                    if([60, 90, 120].includes(diff)) dur = String(diff);
                } catch(e) {}
            }
            document.getElementById('edit-duration').value = dur;
            
            document.getElementById('edit-price').value = booking.price || '';
            
            const modal = document.getElementById('edit-modal');
            const content = document.getElementById('edit-modal-content');
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                content.classList.remove('scale-95');
                content.classList.add('scale-100');
            }, 10);
        }

        function closeEditModal() {
            const modal = document.getElementById('edit-modal');
            const content = document.getElementById('edit-modal-content');
            modal.classList.add('opacity-0');
            content.classList.remove('scale-100');
            content.classList.add('scale-95');
            setTimeout(() => modal.classList.add('hidden'), 300);
        }

        async function saveEditBooking() {
            const id = document.getElementById('edit-booking-id').value;
            const start = document.getElementById('edit-start').value || '00:00';
            const dur = parseInt(document.getElementById('edit-duration').value || '60');
            const [h, m] = start.split(':').map(Number);
            const endDate = new Date(0,0,0, h, (m || 0) + dur);
            const endTime = `${String(endDate.getHours()).padStart(2,'0')}:${String(endDate.getMinutes()).padStart(2,'0')}`;
            
            const updates = {
                action: 'update_details',
                id: id,
                service: document.getElementById('edit-service').value,
                therapist: document.getElementById('edit-therapist').value,
                end_time: endTime,
                price: document.getElementById('edit-price').value
            };
            
            try {
                await fetch('api.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(updates) });
            } catch(e) {}
            
            let localData = [];
            try { localData = JSON.parse(localStorage.getItem('chowang_bookings') || '[]'); if (!Array.isArray(localData)) localData = []; } catch(e) {}
            localData = localData.map(d => { 
                if(d.id === id) {
                    d.service = updates.service;
                    d.therapist = updates.therapist;
                    d.end_time = updates.end_time;
                    d.price = updates.price;
                }
                return d; 
            });
            localStorage.setItem('chowang_bookings', JSON.stringify(localData));
            
            closeEditModal();
            await fetchAllData();
            if(!document.getElementById('view-daily').classList.contains('hidden')) {
                renderDailyReport();
            }
        }

        function openHistoryModal(customerName) {
            document.getElementById('hist-name').innerText = customerName;
            const tbody = document.getElementById('table-history');
            tbody.innerHTML = '';
            
            const matchingBookings = globalBookings.filter(b => b.user.toLowerCase() === customerName.toLowerCase());
            
            if (matchingBookings.length === 0) {
                tbody.innerHTML = '<tr><td colspan="3" class="px-8 py-10 text-center text-brand-400 font-medium">No booking records found.</td></tr>';
            } else {
                matchingBookings.forEach((row, i) => {
                    const isPaid = row.status === 'Paid';
                    const statusBadge = isPaid 
                        ? `<span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">Paid</span>`
                        : `<span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200">Pending</span>`;
                        
                    const d = new Date(row.date);
                    const dateStr = d.toLocaleDateString('en-US', { day: 'numeric', month: 'short', year: 'numeric' });
                    
                    const tr = document.createElement('tr');
                    tr.className = `hover:bg-brand-50/50 transition-colors fade-in`;
                    tr.style.animationDelay = `${i * 0.05}s`;
                    tr.innerHTML = `
                        <td class="px-8 py-4 whitespace-nowrap">
                            <div class="font-medium text-brand-900">${dateStr}</div>
                            <div class="text-xs text-brand-500 mt-0.5"><i class="far fa-clock mr-1"></i> ${row.time}</div>
                        </td>
                        <td class="px-8 py-4">
                            <div class="text-sm text-brand-800"><i class="fas fa-spa text-brand-400 mr-2"></i>${row.service || 'Default Session'}</div>
                        </td>
                        <td class="px-8 py-4 whitespace-nowrap text-right">${statusBadge}</td>
                    `;
                    tbody.appendChild(tr);
                });
            }
            
            const modal = document.getElementById('history-modal');
            const content = document.getElementById('history-modal-content');
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                content.classList.remove('scale-95');
                content.classList.add('scale-100');
            }, 10);
        }

        function closeHistoryModal() {
            const modal = document.getElementById('history-modal');
            const content = document.getElementById('history-modal-content');
            modal.classList.add('opacity-0');
            content.classList.remove('scale-100');
            content.classList.add('scale-95');
            setTimeout(() => modal.classList.add('hidden'), 300);
        }

        function openWalkinModal() {
            // Set defaults
            const d = new Date();
            document.getElementById('walkin-date').value = `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`;
            document.getElementById('walkin-start').value = `${String(d.getHours()).padStart(2,'0')}:${String(d.getMinutes()).padStart(2,'0')}`;
            
            document.getElementById('walkin-user').value = '';
            document.getElementById('walkin-therapist').value = '';
            document.getElementById('walkin-end').value = '';
            document.getElementById('walkin-price').value = '';
            
            const modal = document.getElementById('walkin-modal');
            const content = document.getElementById('walkin-modal-content');
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                content.classList.remove('scale-95');
                content.classList.add('scale-100');
            }, 10);
        }

        function closeWalkinModal() {
            const modal = document.getElementById('walkin-modal');
            const content = document.getElementById('walkin-modal-content');
            modal.classList.add('opacity-0');
            content.classList.remove('scale-100');
            content.classList.add('scale-95');
            setTimeout(() => modal.classList.add('hidden'), 300);
        }

        async function saveWalkinBooking() {
            const user = document.getElementById('walkin-user').value || 'Walk-in Customer';
            const service = document.getElementById('walkin-service').value;
            const therapist = document.getElementById('walkin-therapist').value;
            const date = document.getElementById('walkin-date').value;
            const time = document.getElementById('walkin-start').value || '00:00';
            const duration = parseInt(document.getElementById('walkin-duration').value || '60');
            const price = document.getElementById('walkin-price').value;
            const status = document.getElementById('walkin-status').value;
            
            if(!date) return alert("Please specify a date.");
            
            const [h, m] = time.split(':').map(Number);
            const endDate = new Date(0,0,0, h, (m || 0) + duration);
            const endTime = `${String(endDate.getHours()).padStart(2,'0')}:${String(endDate.getMinutes()).padStart(2,'0')}`;
            
            const payload = {
                action: 'book',
                user: user,
                phone: '-', // Default empty phone
                service: service,
                date: date,
                time: time,
                therapist: therapist,
                end_time: endTime,
                price: price,
                status: status
            };
            
            try {
                await fetch('api.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) });
            } catch(e) {}
            
            // Generate a local fallback ID
            payload.id = 'walkin_' + Date.now();
            payload.created_at = new Date().toISOString();
            
            let localData = [];
            try { localData = JSON.parse(localStorage.getItem('chowang_bookings') || '[]'); if (!Array.isArray(localData)) localData = []; } catch(e) {}
            localData.push(payload);
            localStorage.setItem('chowang_bookings', JSON.stringify(localData));
            
            closeWalkinModal();
            await fetchAllData();
            if(!document.getElementById('view-daily').classList.contains('hidden')) {
                document.getElementById('daily-date-picker').value = date;
                renderDailyReport();
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            applyAdminLang();
            checkAuth();
        });
    </script>
</body>
</html>
