// Небольшие клиентские функции проекта.

// Показываем примерную длительность сна при заполнении формы.
document.addEventListener("DOMContentLoaded", function () {
    const bedtimeInput = document.getElementById("bedtime");
    const wakeInput = document.getElementById("wake_time");
    const preview = document.getElementById("duration-preview");

    function updateDuration() {
        if (!bedtimeInput || !wakeInput || !preview) {
            return;
        }

        if (!bedtimeInput.value || !wakeInput.value) {
            preview.textContent = "Укажите время сна и подъёма.";
            return;
        }

        const bedParts = bedtimeInput.value.split(":");
        const wakeParts = wakeInput.value.split(":");

        let bedMinutes = Number(bedParts[0]) * 60 + Number(bedParts[1]);
        let wakeMinutes = Number(wakeParts[0]) * 60 + Number(wakeParts[1]);

        if (wakeMinutes <= bedMinutes) {
            wakeMinutes += 24 * 60;
        }

        const duration = wakeMinutes - bedMinutes;
        const hours = Math.floor(duration / 60);
        const minutes = duration % 60;

        if (duration === 24 * 60) {
            preview.textContent = "Время сна и подъёма совпадает. Проверьте значения.";
        } else {
            preview.textContent = "Продолжительность сна: " + hours + " ч " + minutes + " мин";
        }
    }

    if (bedtimeInput && wakeInput) {
        bedtimeInput.addEventListener("change", updateDuration);
        wakeInput.addEventListener("change", updateDuration);
        updateDuration();
    }
});
