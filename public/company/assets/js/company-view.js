(() => {
    "use strict";

    const steps = [...document.querySelectorAll(".step-content")];

    const indicators = [
        ...document.querySelectorAll("[data-step-indicator]")
    ];

    const prevBtn = document.getElementById("prevStep");
    const nextBtn = document.getElementById("nextStep");
    const stepCounter = document.getElementById("stepCounter");

    let currentStep = 1;

    const totalSteps = steps.length;

    // Convert numbers to Persian digits
    const toPersianNumber = (number) => {
        return number.toString().replace(/\d/g, digit =>
            "۰۱۲۳۴۵۶۷۸۹"[digit]
        );
    };

    // Show active step
    function showStep(step) {

        if (step < 1 || step > totalSteps) return;

        currentStep = step;

        // Content visibility
        steps.forEach((section, index) => {

            const isActive = index + 1 === currentStep;

            section.classList.toggle("active", isActive);
            section.hidden = !isActive;

        });

        // Progress indicators
        indicators.forEach((indicator, index) => {

            const stepNumber = index + 1;

            indicator.classList.toggle(
                "active",
                stepNumber === currentStep
            );

            indicator.classList.toggle(
                "completed",
                stepNumber < currentStep
            );

        });

        // Navigation buttons
        prevBtn.disabled = currentStep === 1;
        nextBtn.disabled = currentStep === totalSteps;

        // Step counter
        stepCounter.textContent =
            `مرحله ${toPersianNumber(currentStep)} از ${toPersianNumber(totalSteps)}`;

        // Scroll to top
        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });

    }

    // Next step
    nextBtn.addEventListener("click", () => {

        if (currentStep < totalSteps) {
            showStep(currentStep + 1);
        }

    });

    // Previous step
    prevBtn.addEventListener("click", () => {

        if (currentStep > 1) {
            showStep(currentStep - 1);
        }

    });

    // Click on step indicators
    indicators.forEach((indicator) => {

        indicator.addEventListener("click", () => {

            const targetStep = Number(
                indicator.dataset.stepIndicator
            );

            showStep(targetStep);

        });

    });

    // Initialize
    showStep(1);

})();
