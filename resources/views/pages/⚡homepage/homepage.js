const targetDate = new Date("2027-08-15T08:00:00+07:00").getTime();

const daysEl = document.getElementById("days");
const hoursEl = document.getElementById("hours");
const minutesEl = document.getElementById("minutes");
const secondsEl = document.getElementById("seconds");
const gridEl = document.getElementById("countdown-grid");
const finishedEl = document.getElementById("countdown-finished");
// const targetLabelEl = document.getElementById("target-date-label");

// Tampilkan tanggal target yang terformat
const formattedTarget = new Date(targetDate).toLocaleString("id-ID", {
    weekday: "long",
    day: "numeric",
    month: "long",
    year: "numeric",
    hour: "2-digit",
    minute: "2-digit",
    timeZoneName: "short",
});
// targetLabelEl.textContent = `${formattedTarget} | Bali Nusa Dua Convention Center`;

function padZero(num) {
    return String(num).padStart(2, "0");
}

function updateValue(el, newValue) {
    const formatted = padZero(newValue);
    if (el.textContent !== formatted) {
        el.textContent = formatted;
        // Efek transisi skala singkat saat angka berubah
        el.classList.add("scale-105");
        setTimeout(() => el.classList.remove("scale-105"), 180);
    }
}

function updateCountdown() {
    const now = new Date().getTime();
    const distance = targetDate - now;

    if (distance <= 0) {
        clearInterval(timer);
        updateValue(daysEl, 0);
        updateValue(hoursEl, 0);
        updateValue(minutesEl, 0);
        updateValue(secondsEl, 0);
        finishedEl.classList.remove("hidden");
        return;
    }

    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
    const hours = Math.floor(
        (distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60),
    );
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

    updateValue(daysEl, days);
    updateValue(hoursEl, hours);
    updateValue(minutesEl, minutes);
    updateValue(secondsEl, seconds);
}

updateCountdown();
const timer = setInterval(updateCountdown, 1000);
