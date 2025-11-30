/*filters*/
document.addEventListener("DOMContentLoaded", () => {

    const btnFilter = document.getElementById("btnFilter");
    const filterYear = document.getElementById("filterYear");
    const filterPrice = document.getElementById("filterPrice");
    const vehicles = document.querySelectorAll(".vehicle-item");

    btnFilter.addEventListener("click", () => {
        const yearValue = filterYear.value.trim();
        const priceValue = filterPrice.value.trim();

        vehicles.forEach(v => {
            const year = parseInt(v.dataset.year);
            const price = parseFloat(v.dataset.price);

            let show = true;

            if (yearValue && year !== parseInt(yearValue)) {
                show = false;
            }
            if (priceValue && price > parseFloat(priceValue)) {
                show = false;
            }

            v.style.display = show ? "block" : "none";
        });
    });

});
