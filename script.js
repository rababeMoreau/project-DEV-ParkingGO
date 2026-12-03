
document.addEventListener("DOMContentLoaded", function () {

    // Date minimale = aujourd'hui
    const dateInput = document.getElementById("date");

    if (dateInput) {
        const today = new Date();
        const localDate = new Date(
            today.getTime() - today.getTimezoneOffset() * 60000
        ).toISOString().split("T")[0];

        dateInput.min = localDate;
    }

    console.log("ParkiGo est prêt !");
});
