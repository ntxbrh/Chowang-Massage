document.addEventListener('DOMContentLoaded', () => {

    // Global State
    let selectedDate = null;
    let selectedTime = null;
    let currentUser = localStorage.getItem('chowang_user');

    // DOM Elements - Language
    const btnEn = document.getElementById('lang-en');
    const btnTh = document.getElementById('lang-th');
    const langTextElements = document.querySelectorAll('.lang-text');
    const langPlaceholders = document.querySelectorAll('.lang-placeholder');

    // DOM Elements - Auth
    const authBtn = document.getElementById('auth-btn');
    const authModal = document.getElementById('auth-modal');
    const closeModalBtn = document.getElementById('close-modal');
    const toggleLoginBtn = document.getElementById('toggle-login');
    const toggleSignupBtn = document.getElementById('toggle-signup');
    const loginForm = document.getElementById('login-form');
    const signupForm = document.getElementById('signup-form');

    // DOM Elements - Booking
    const dateSlider = document.getElementById('date-slider');
    const currentDateDisplay = document.getElementById('current-date-display');
    const timeGrid = document.getElementById('time-grid');
    const bookingAction = document.getElementById('booking-action');
    const selectedDatetimeLabel = document.getElementById('selected-datetime-label');
    const confirmBtn = document.getElementById('confirm-booking-btn');

    /* =========================================
       Language System
       ========================================= */
    function applyLanguage(lang) {
        if(lang === 'th') {
            if(btnTh) btnTh.classList.add('active');
            if(btnEn) btnEn.classList.remove('active');
        } else {
            if(btnEn) btnEn.classList.add('active');
            if(btnTh) btnTh.classList.remove('active');
        }

        langTextElements.forEach(el => {
            const newText = el.getAttribute(`data-${lang}`);
            if(newText) {
                if(el.tagName === 'OPTGROUP') {
                    el.label = newText;
                } else {
                    el.textContent = newText;
                }
            }
        });

        langPlaceholders.forEach(el => {
            const newPh = el.getAttribute(`data-ph-${lang}`);
            if(newPh) el.placeholder = newPh;
        });

        localStorage.setItem('chowang_lang', lang);

        if(selectedDate) {
            renderCalendar(currentYear, currentMonth);
            renderTimeSlots(selectedDate);
            updateBookingActionLabel();
        }
        updateAuthBtnState();
    }

    if(btnEn && btnTh) {
        btnEn.addEventListener('click', () => applyLanguage('en'));
        btnTh.addEventListener('click', () => applyLanguage('th'));
    }

    /* =========================================
       Auth System
       ========================================= */
    function updateAuthBtnState() {
        if(!authBtn) return;
        const lang = localStorage.getItem('chowang_lang') || 'en';
        if(currentUser) {
            const text = lang === 'en' ? `Hi, ${currentUser}` : `สวัสดี, ${currentUser}`;
            authBtn.textContent = text;
            authBtn.setAttribute('data-en', `Hi, ${currentUser}`);
            authBtn.setAttribute('data-th', `สวัสดี, ${currentUser}`);
            authBtn.style.background = 'var(--color-primary)';
            authBtn.style.color = '#fff';
        } else {
            const text = lang === 'en' ? "Sign In" : "เข้าสู่ระบบ";
            authBtn.textContent = text;
            authBtn.setAttribute('data-en', 'Sign In');
            authBtn.setAttribute('data-th', 'เข้าสู่ระบบ');
            authBtn.style.background = 'transparent';
            authBtn.style.color = 'var(--color-primary)';
        }
    }

    if(authBtn && authModal) {
        authBtn.addEventListener('click', () => {
            if(currentUser) {
                const isTh = localStorage.getItem('chowang_lang') === 'th';
                const msg = isTh ? "คุณต้องการออกจากระบบหรือไม่?" : "Do you want to log out?";
                if(confirm(msg)) {
                    localStorage.removeItem('chowang_user');
                    currentUser = null;
                    updateAuthBtnState();
                }
            } else {
                authModal.classList.add('show');
            }
        });
        
        closeModalBtn.addEventListener('click', () => {
            authModal.classList.remove('show');
        });

        authModal.addEventListener('click', (e) => {
            if(e.target === authModal) {
                authModal.classList.remove('show');
            }
        });
    }

    if(toggleLoginBtn && toggleSignupBtn) {
        toggleLoginBtn.addEventListener('click', () => {
            toggleLoginBtn.classList.add('active');
            toggleSignupBtn.classList.remove('active');
            loginForm.classList.add('active');
            signupForm.classList.remove('active');
        });
        
        toggleSignupBtn.addEventListener('click', () => {
            toggleSignupBtn.classList.add('active');
            toggleLoginBtn.classList.remove('active');
            signupForm.classList.add('active');
            loginForm.classList.remove('active');
        });

        loginForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const emailInput = loginForm.querySelector('input[type="email"]').value;
            const name = emailInput.split('@')[0];
            currentUser = name.charAt(0).toUpperCase() + name.slice(1);
            localStorage.setItem('chowang_user', currentUser);
            
            const isTh = localStorage.getItem('chowang_lang') === 'th';
            alert(isTh ? 'เข้าสู่ระบบสำเร็จ!' : 'Login Successful!');
            
            authModal.classList.remove('show');
            updateAuthBtnState();
            
            // clear form
            e.target.reset();
        });

        signupForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const nameInput = signupForm.querySelector('input[type="text"]').value;
            const emailInput = signupForm.querySelector('input[type="email"]').value;
            currentUser = nameInput.split(' ')[0];
            localStorage.setItem('chowang_user', currentUser);
            
            // Record User Registration
            const userData = { action: 'register', name: nameInput, email: emailInput };
            try {
                await fetch('api.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(userData)
                });
            } catch(e) { console.log('API save failed'); }
            
            // Also save locally
            let localUsers = [];
            try { localUsers = JSON.parse(localStorage.getItem('chowang_users') || '[]'); } catch(e) {}
            if(!localUsers.some(u => u.email === emailInput)) {
                localUsers.push({ id: 'loc_'+Date.now(), name: nameInput, email: emailInput, created_at: new Date().toISOString() });
                localStorage.setItem('chowang_users', JSON.stringify(localUsers));
            }
            
            const isTh = localStorage.getItem('chowang_lang') === 'th';
            alert(isTh ? 'สมัครสมาชิกสำเร็จ ยินดีต้อนรับ!' : 'Account Created Successfully. Welcome!');
            
            authModal.classList.remove('show');
            updateAuthBtnState();
            
            // clear form
            e.target.reset();
        });
    }

    /* =========================================
       Booking System
       ========================================= */
    const monthNamesEn = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
    const monthNamesTh = ["มกราคม", "กุมภาพันธ์", "มีนาคม", "เมษายน", "พฤษภาคม", "มิถุนายน", "กรกฎาคม", "สิงหาคม", "กันยายน", "ตุลาคม", "พฤศจิกายน", "ธันวาคม"];
    
    const dayNamesEn = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];
    const dayNamesTh = ["อา", "จ", "อ", "พ", "พฤ", "ศ", "ส"];

    let currentYear = new Date().getFullYear();
    let currentMonth = new Date().getMonth();
    
    const calendarDaysHeader = document.getElementById('calendar-days-header');
    const calendarGrid = document.getElementById('calendar-grid');
    const prevMonthBtn = document.getElementById('prev-btn');
    const nextMonthBtn = document.getElementById('next-btn');

    function getMonthName(dateIndex) {
        return localStorage.getItem('chowang_lang') === 'th' ? monthNamesTh[dateIndex] : monthNamesEn[dateIndex];
    }
    
    function getDayName(dateIndex) {
        return localStorage.getItem('chowang_lang') === 'th' ? dayNamesTh[dateIndex] : dayNamesEn[dateIndex];
    }

    function renderCalendar(year, month) {
        if(!calendarGrid) return;
        calendarGrid.innerHTML = '';
        if(calendarDaysHeader) {
            calendarDaysHeader.innerHTML = '';
            for(let i=0; i<7; i++) {
                calendarDaysHeader.innerHTML += `<div>${getDayName(i)}</div>`;
            }
        }
        
        const currentLang = localStorage.getItem('chowang_lang') || 'en';
        const displayYear = currentLang === 'th' ? year + 543 : year;
        if(currentDateDisplay) currentDateDisplay.textContent = `${getMonthName(month)} ${displayYear}`;

        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        
        const today = new Date();
        today.setHours(0,0,0,0);

        // Blanks for formatting
        for (let i = 0; i < firstDay; i++) {
            const blank = document.createElement('div');
            calendarGrid.appendChild(blank);
        }

        for (let i = 1; i <= daysInMonth; i++) {
            const dateObj = new Date(year, month, i);
            const cell = document.createElement('div');
            cell.className = 'calendar-cell';
            cell.textContent = i;
            
            if (dateObj < today) {
                cell.classList.add('disabled');
            } else {
                if (dateObj.getTime() === today.getTime()) {
                    cell.classList.add('today');
                }
                if (selectedDate && dateObj.getTime() === selectedDate.getTime()) {
                    cell.classList.add('active');
                }

                cell.addEventListener('click', () => {
                    document.querySelectorAll('.calendar-cell').forEach(c => c.classList.remove('active'));
                    cell.classList.add('active');
                    selectedDate = dateObj;
                    selectedTime = null;
                    if(bookingAction) bookingAction.style.display = 'none';
                    renderTimeSlots(dateObj);
                });
            }
            calendarGrid.appendChild(cell);
        }
        
        if(!selectedDate) {
            selectedDate = today;
        }
    }

    if(prevMonthBtn && nextMonthBtn) {
        prevMonthBtn.addEventListener('click', () => {
            currentMonth--;
            if(currentMonth < 0) { currentMonth = 11; currentYear--; }
            renderCalendar(currentYear, currentMonth);
        });
        nextMonthBtn.addEventListener('click', () => {
            currentMonth++;
            if(currentMonth > 11) { currentMonth = 0; currentYear++; }
            renderCalendar(currentYear, currentMonth);
        });
    }

    function getDateKey(d) {
        return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
    }

    function updateBookingActionLabel() {
        if(selectedTime && selectedDate && selectedDatetimeLabel) {
            const currentLang = localStorage.getItem('chowang_lang') || 'en';
            const year = currentLang === 'th' ? selectedDate.getFullYear() + 543 : selectedDate.getFullYear();
            const displayDate = `${getDayName(selectedDate.getDay())}, ${selectedDate.getDate()} ${getMonthName(selectedDate.getMonth())} ${year}`;
            
            const rawHour = parseInt(selectedTime.split(':')[0]);
            let formatHour = rawHour > 12 ? rawHour - 12 : rawHour;
            let formatAmPm = rawHour >= 12 ? 'PM' : 'AM';
            
            if (currentLang === 'th') {
                selectedDatetimeLabel.textContent = `${displayDate} เวลา ${selectedTime} น.`;
            } else {
                selectedDatetimeLabel.textContent = `${displayDate} at ${String(formatHour).padStart(2, '0')}:00 ${formatAmPm}`;
            }
        }
    }

    async function renderTimeSlots(dateObj) {
        if (!timeGrid) return;
        timeGrid.innerHTML = '<div style="grid-column: 1/-1; text-align: center; color: var(--color-primary); padding: 20px;"><i class="fas fa-spinner fa-spin"></i> Loading...</div>';
        const dateKey = getDateKey(dateObj);
        
        let serverBookings = [];
        try {
            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 2000);
            const res = await fetch('api.php', { signal: controller.signal });
            clearTimeout(timeoutId);
            if (res.ok) {
                serverBookings = await res.json();
            }
        } catch(e) {
            console.error('API Error (Fallback Active)', e);
        }

        let localBookings = [];
        try {
            const stored = localStorage.getItem('chowang_bookings');
            if (stored) {
                localBookings = JSON.parse(stored);
                if (!Array.isArray(localBookings)) localBookings = [];
            }
        } catch(e) {
            console.warn('Local storage corrupted, resetting bookings');
            localStorage.removeItem('chowang_bookings');
        }

        let allBookings = [];
        if (Array.isArray(serverBookings)) allBookings = [...serverBookings];
        if (Array.isArray(localBookings)) allBookings = [...allBookings, ...localBookings];

        const bookedSlots = allBookings.filter(b => b && b.date === dateKey).map(b => b.time);

        timeGrid.innerHTML = '';
        const startHour = 9;
        const endHour = 23;
        const currentLang = localStorage.getItem('chowang_lang') || 'en';

        for (let i = startHour; i <= endHour; i++) {
            const hour12 = i > 12 ? i - 12 : i;
            const amPm = i >= 12 ? 'PM' : 'AM';
            const timeId = `${String(i).padStart(2, '0')}:00`;
            
            const timeStr = currentLang === 'th' 
                ? `${timeId} น.` 
                : `${String(hour12).padStart(2, '0')}:00 ${amPm}`;

            const slot = document.createElement('div');
            slot.className = 'time-slot';
            slot.textContent = timeStr;

            if (bookedSlots.includes(timeId)) {
                slot.classList.add('booked');
            } else {
                slot.addEventListener('click', () => {
                    document.querySelectorAll('.time-slot').forEach(s => s.classList.remove('selected'));
                    slot.classList.add('selected');
                    selectedTime = timeId;
                    
                    updateBookingActionLabel();
                    if(bookingAction) bookingAction.style.display = 'block';
                });
            }
            timeGrid.appendChild(slot);
        }
    }

    if(confirmBtn) {
        confirmBtn.addEventListener('click', async () => {
            if (!currentUser) {
                const isTh = localStorage.getItem('chowang_lang') === 'th';
                alert(isTh ? 'กรุณาเข้าสู่ระบบก่อนทำการจอง!' : 'Please sign in to make a booking!');
                authModal.classList.add('show');
                return;
            }

            if (!selectedDate || !selectedTime) return;
            
            const dateKey = getDateKey(selectedDate);
            const phoneInput = document.getElementById('booking-phone');
            const serviceInput = document.getElementById('booking-service');
            
            if (phoneInput && phoneInput.value.trim() === '') {
                const isTh = localStorage.getItem('chowang_lang') === 'th';
                alert(isTh ? 'กรุณากรอกเบอร์โทรศัพท์ของท่าน' : 'Please provide a valid phone number.');
                phoneInput.focus();
                return;
            }

            const phoneVal = phoneInput ? phoneInput.value : '-';
            const serviceVal = serviceInput ? serviceInput.value : 'Default';
            
            try {
                confirmBtn.disabled = true;
                const originalText = confirmBtn.textContent;
                confirmBtn.textContent = 'Processing...';

                const bookingData = {
                    id: 'local_' + Date.now(),
                    action: 'book',
                    user: currentUser,
                    phone: phoneVal,
                    service: serviceVal,
                    date: dateKey,
                    time: selectedTime,
                    status: 'Pending',
                    created_at: new Date().toISOString()
                };

                let apiSuccess = false;
                try {
                    const response = await fetch('api.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(bookingData)
                    });
                    const result = await response.json();
                    if(result.success) apiSuccess = true;
                } catch(e) {
                    console.log('API Post Failed. Saving to localStorage instead.');
                }

                // Always save to localStorage to guarantee preservation
                let localData = [];
                try {
                    const stored = localStorage.getItem('chowang_bookings');
                    if(stored) {
                        localData = JSON.parse(stored);
                        if(!Array.isArray(localData)) localData = [];
                    }
                } catch(e) {
                    console.warn('Storage corrupted, resetting');
                }
                
                localData.push(bookingData);
                localStorage.setItem('chowang_bookings', JSON.stringify(localData));

                confirmBtn.disabled = false;
                confirmBtn.textContent = originalText;

                const isTh = localStorage.getItem('chowang_lang') === 'th';
                if(isTh) {
                    alert(`✅ จองคิวสำเร็จ!\n\nวันที่รับบริการ: ${selectedDatetimeLabel.textContent}\nสถานที่: Chowang Massage\n\nขอบคุณที่เลือกใช้บริการของเรา!`);
                } else {
                    alert(`✅ Booking Confirmed!\n\nDate: ${selectedDatetimeLabel.textContent}\nLocation: Chowang Massage\n\nThank you for choosing us!`);
                }
                
                selectedTime = null;
                bookingAction.style.display = 'none';
                renderTimeSlots(selectedDate);
                
            } catch (err) {
                console.error(err);
                confirmBtn.disabled = false;
                alert('Error connecting to the booking system.');
            }
        });
    }

    /* =========================================
       Initialization & UI
       ========================================= */

    renderCalendar(currentYear, currentMonth);
    if(selectedDate) renderTimeSlots(selectedDate);

    // Load initial preferred lang and render initial state
    const savedLang = localStorage.getItem('chowang_lang') || 'en';
    applyLanguage(savedLang);
    updateAuthBtnState();

    // Package Auto-Select Logic
    document.querySelectorAll('.package-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const pkg = btn.getAttribute('data-package');
            if (pkg) {
                const serviceSelect = document.getElementById('booking-service');
                if (serviceSelect) {
                    serviceSelect.value = pkg;
                    // Flash highlight
                    serviceSelect.style.transition = 'all 0.3s';
                    serviceSelect.style.boxShadow = '0 0 0 4px rgba(192, 156, 105, 0.4)';
                    setTimeout(() => {
                        serviceSelect.style.boxShadow = '';
                    }, 1500);
                }
            }
        });
    });

    // Scroll Reveal 
    const revealElements = document.querySelectorAll('.reveal');
    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });

    revealElements.forEach(el => revealObserver.observe(el));

    // Parallax Effect for Hero Image
    window.addEventListener('scroll', () => {
        const scrolled = window.scrollY;
        const heroBg = document.getElementById('hero-bg');
        if (heroBg) {
            heroBg.style.transform = `translateY(${scrolled * 0.4}px)`;
        }
    });

    // Mobile Menu Interaction
    const mobileMenuToggleBtn = document.querySelector('.mobile-menu-toggle');
    const navLinksList = document.querySelector('.nav-links');

    if (mobileMenuToggleBtn) {
        mobileMenuToggleBtn.addEventListener('click', () => {
            const isDisplayed = navLinksList.style.display === 'flex';
            if (isDisplayed) {
                navLinksList.style.display = 'none';
            } else {
                navLinksList.style.display = 'flex';
                navLinksList.style.flexDirection = 'column';
                navLinksList.style.position = 'absolute';
                navLinksList.style.top = '80px';
                navLinksList.style.left = '0';
                navLinksList.style.width = '100%';
                navLinksList.style.background = 'rgba(253, 250, 243, 0.98)';
                navLinksList.style.padding = '20px';
                navLinksList.style.boxShadow = '0 10px 20px rgba(0,0,0,0.1)';
            }
        });
    }

    // Smooth Scroll targeting
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
                if (window.innerWidth <= 768 && navLinksList) {
                    navLinksList.style.display = 'none';
                }
            }
        });
    });

});
