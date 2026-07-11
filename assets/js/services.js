let serviceIndex = 1;

document.getElementById("addService")?.addEventListener("click", function () {

    const container = document.getElementById("servicesContainer");

    const html = `

<div class="service-card card mb-3">

<div class="card-body">

<div class="row">

<div class="col-md-6 mb-3">

<label>Service Name</label>

<input
type="text"
name="services[${serviceIndex}][name]"
class="form-control">

</div>

<div class="col-md-6 mb-3">

<label>Price</label>

<input
type="number"
step="0.01"
name="services[${serviceIndex}][price]"
class="form-control">

</div>

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="services[${serviceIndex}][description]"
class="form-control"></textarea>

</div>

<button
type="button"
class="btn btn-danger removeService">

Remove

</button>

</div>

</div>

`;

    container.insertAdjacentHTML("beforeend", html);

    serviceIndex++;

});

document.addEventListener("click", function (e) {

    if (e.target.classList.contains("removeService")) {

        e.target.closest(".service-card").remove();

    }

});