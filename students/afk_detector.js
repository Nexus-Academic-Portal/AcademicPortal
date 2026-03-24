// AFK Detector for Student Portal - Stay or Logout Logic
(function() {
    'use strict';
    
    // Configuration
    const TIMEOUT_DURATION = 30000; // 30 seconds
    const CHECK_INTERVAL = 1000; // Check every second
    
    // State variables
    let lastActivity = Date.now();
    let isChecking = false;
    let checkTimer = null;
    
    // Activity events to track
    const activityEvents = [
        'mousedown', 'mousemove', 'keypress', 'scroll', 'touchstart', 'click'
    ];
    
    // Initialize AFK detection
    function initAFKDetector() {
        // Set up activity listeners
        activityEvents.forEach(event => {
            document.addEventListener(event, resetActivityTimer, true);
        });
        
        // Start checking for inactivity
        startChecking();
        console.log('AFK Detector initialized - Stay/Logout Logic Active');
    }
    
    // Reset activity timer when user is active
    function resetActivityTimer() {
        lastActivity = Date.now();
    }
    
    // Start the inactivity checking loop
    function startChecking() {
        if (isChecking) return;
        
        isChecking = true;
        
        checkTimer = setInterval(() => {
            const timeSinceLastActivity = Date.now() - lastActivity;
            
            // Check if user has been inactive for too long
            if (timeSinceLastActivity >= TIMEOUT_DURATION) {
                handleTimeout();
            }
        }, CHECK_INTERVAL);
    }
    
    // Stop the checking loop
    function stopChecking() {
        if (checkTimer) {
            clearInterval(checkTimer);
            checkTimer = null;
        }
        isChecking = false;
    }
    
    // Handle timeout - show modal
    function handleTimeout() {
        stopChecking();
        showFinalWarning();
    }
    
    // Show final warning with modern design
    function showFinalWarning() {
        // Remove previous warning if exists
        const existingWarning = document.getElementById('afk-final-warning');
        if (existingWarning) {
            existingWarning.remove();
        }
        
        // Create overlay
        const overlay = document.createElement('div');
        overlay.id = 'afk-final-warning';
        
        // Modern Glassmorphism Styling
        overlay.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            opacity: 0;
            transition: opacity 0.3s ease;
            font-family: 'Inter', sans-serif;
        `;
        
        overlay.innerHTML = `
            <div style="
                background: white;
                width: 95%;
                max-width: 400px;
                padding: 40px 30px;
                border-radius: 24px;
                text-align: center;
                box-shadow: 0 25px 50px rgba(0,0,0,0.2);
                transform: scale(0.9);
                transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            " id="afk-modal-box">
                <div style="width: 70px; height: 70px; background: #fee2e2; color: #ef4444; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 30px; margin: 0 auto 20px;">
                    <i class="fas fa-user-clock"></i>
                </div>
                <h3 style="margin: 0 0 10px; color: #1e293b; font-size: 22px; font-weight: 700;">Session Timeout</h3>
                <p style="margin: 0 0 30px; color: #64748b; font-size: 15px; line-height: 1.5;">
                    Masyadong matagal na walang aktibidad. Gusto mo bang manatili sa system?
                </p>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <button onclick="handleUserChoice(true)" style="padding: 14px; border: none; border-radius: 12px; background: #3b82f6; color: white; font-weight: 600; font-size: 15px; cursor: pointer;">
                        Oo, Mananatili ako
                    </button>
                    <button onclick="handleUserChoice(false)" style="padding: 14px; border: none; border-radius: 12px; background: #f1f5f9; color: #64748b; font-weight: 500; font-size: 14px; cursor: pointer;">
                        Hindi, Mag-logout na
                    </button>
                </div>
            </div>
        `;
        
        document.body.appendChild(overlay);
        
        // Fade in animation
        setTimeout(() => {
            overlay.style.opacity = '1';
            document.getElementById('afk-modal-box').style.transform = 'scale(1)';
        }, 10);
        
        // Choice logic
        window.handleUserChoice = function(keepSession) {
            if (keepSession) {
                // YES: Itatago ang modal at ire-reset ang session
                const modal = document.getElementById('afk-final-warning');
                if (modal) modal.remove();
                resetActivityTimer();
                startChecking();
            } else {
                // NO: Redirect sa login.php bitbit ang section data
                const params = new URLSearchParams(window.location.search);
                const course = params.get('course') || localStorage.getItem('session_course') || '';
                const year = params.get('year') || localStorage.getItem('session_year') || '';
                const block = params.get('block') || localStorage.getItem('session_block') || '';
                
                window.location.href = `login.php?course=${encodeURIComponent(course)}&year=${encodeURIComponent(year)}&block=${encodeURIComponent(block)}&timeout=1`;
            }
        };
    }
    
    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAFKDetector);
    } else {
        initAFKDetector();
    }
    
})();