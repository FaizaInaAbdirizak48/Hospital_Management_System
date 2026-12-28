
async function loadCount(endpoint, elementId) {
    const element = document.getElementById(elementId);

    try {
        const response = await fetch(endpoint, {
            method: "GET",
            credentials: "same-origin"
        });

        if (response.status === 401) {
            window.location.replace("../index.php?expired=1");
            return;
        }

        const result = await response.json();

        if (!response.ok || !result.success || !Array.isArray(result.data)) {
            throw new Error("Unable to load records");
        }

        element.textContent = result.data.length;

    } catch (error) {
        element.textContent = "!";
        console.error(error);
    }
}

// Five-minute inactivity timeout
const INACTIVITY_LIMIT = 5 * 60 * 1000;

let lastActivity = Date.now();
let inactivityTimer;
let loggingOut = false;

async function expireSession() {
    if (loggingOut) return;

    loggingOut = true;
    clearTimeout(inactivityTimer);

    try {
        await fetch("../../api/auth/expire.php", {
            method: "POST",
            credentials: "same-origin",
            cache: "no-store"
        });
    } catch (error) {
        console.error("Session expiration request failed:", error);
    }

    window.location.replace("../index.php?expired=1");
}

function checkInactivity() {
    const inactiveTime = Date.now() - lastActivity;

    if (inactiveTime >= INACTIVITY_LIMIT) {
        expireSession();
        return;
    }

    clearTimeout(inactivityTimer);

    inactivityTimer = setTimeout(
        checkInactivity,
        INACTIVITY_LIMIT - inactiveTime
    );
}

function recordActivity() {
    if (loggingOut) return;

    lastActivity = Date.now();
    checkInactivity();
}

document.addEventListener("DOMContentLoaded", () => {

    // Load dashboard statistics
    loadCount("../../api/patients/index.php", "patientsCount");
    loadCount("../../api/doctors/index.php", "doctorsCount");
    loadCount("../../api/appointments/index.php", "appointmentsCount");
    loadCount("../../api/rooms/index.php", "roomsCount");

    // Start inactivity monitoring
    checkInactivity();

    // Reset timeout when the user interacts
    [
        "mousemove",
        "mousedown",
        "keydown",
        "scroll",
        "touchstart",
        "click"
    ].forEach(eventName => {
        document.addEventListener(eventName, recordActivity, {
            passive: true
        });
    });

    // Check elapsed time when returning from laptop lock or sleep
    document.addEventListener("visibilitychange", () => {
        if (!document.hidden) {
            checkInactivity();
        }
    });

    window.addEventListener("focus", checkInactivity);
});
