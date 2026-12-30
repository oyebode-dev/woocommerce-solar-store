document.addEventListener("DOMContentLoaded", () => {
    const calcBtn = document.getElementById("calc-solar-btn");
    const outputBox = document.getElementById("solar-calc-output");

    if (!calcBtn || !outputBox) return;

    calcBtn.addEventListener("click", () => {
        const fans = Number(document.getElementById("qty-fan").value) || 0;
        const tvs = Number(document.getElementById("qty-tv").value) || 0;
        const fridges = Number(document.getElementById("qty-fridge").value) || 0;
        const bulbs = Number(document.getElementById("qty-bulb").value) || 0;

        const totalWatts = (fans * 75) + (tvs * 120) + (fridges * 180) + (bulbs * 15);
        const recommendedKva = ((totalWatts / 0.8) * 1.25 / 1000).toFixed(1);

        let kitRecommendation = "1.5kVA / 12V Hybrid Inverter + 1x 200Ah Battery";
        if (recommendedKva > 1.5 && recommendedKva <= 3.5) {
            kitRecommendation = "3.5kVA / 24V Hybrid Inverter + 2x 200Ah Batteries";
        } else if (recommendedKva > 3.5 && recommendedKva <= 5.0) {
            kitRecommendation = "5kVA / 48V Hybrid Inverter + 4x 200Ah Batteries";
        } else if (recommendedKva > 5.0) {
            kitRecommendation = "10kVA / 48V Industrial Inverter + Lithium Battery Bank";
        }

        outputBox.style.display = "block";
        outputBox.innerHTML = `
            <strong>Estimated Running Load:</strong> ${totalWatts} W<br>
            <strong>Minimum Inverter Capacity:</strong> ${recommendedKva} kVA<br>
            <strong>Recommended Store Kit:</strong> ${kitRecommendation}<br>
            <a href="/shop/" style="display:inline-block;margin-top:8px;font-weight:600;">Browse Matching Inverters &amp; Batteries →</a>
        `;
    });
});
