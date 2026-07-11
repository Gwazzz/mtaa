const steps = document.querySelectorAll('.wizard-step');
const progressBar = document.getElementById('progressBar');
const form = document.getElementById('businessWizard');

let currentStep = 0;

showStep(currentStep);

function showStep(step) {

    steps.forEach((section, index) => {

        if (index === step) {

            section.style.display = "block";

        } else {

            section.style.display = "none";

        }

    });

    progressBar.style.width =
        ((step + 1) / steps.length) * 100 + "%";

}

document.querySelectorAll(".nextBtn").forEach(btn => {

    btn.addEventListener("click", function () {

        const currentSection = steps[currentStep];

        const fields = currentSection.querySelectorAll(
            "input, select, textarea"
        );

        let valid = true;

        fields.forEach(field => {

            if (!field.checkValidity()) {

                field.reportValidity();

                valid = false;

            }

        });

        if (!valid) return;

        currentStep++;

        showStep(currentStep);

    });

});

document.querySelectorAll(".prevBtn").forEach(btn => {

    btn.addEventListener("click", () => {

        if (currentStep > 0) {

            currentStep--;

            showStep(currentStep);

        }

    });

});

form.addEventListener("submit", function () {

    // Enable every field before sending to PHP
    document.querySelectorAll("input, select, textarea").forEach(el => {
        el.disabled = false;
    });

});
const btn = document.getElementById("getLocation");

if (btn) {

    btn.addEventListener("click", function () {

        if (!navigator.geolocation) {

            alert("Geolocation is not supported.");

            return;

        }

        navigator.geolocation.getCurrentPosition(

            function(position){

                document.getElementById("latitude").value =
                    position.coords.latitude;

                document.getElementById("longitude").value =
                    position.coords.longitude;

                alert("Location captured successfully.");

            },

            function(){

                alert("Unable to get location.");

            }

        );

    });

}