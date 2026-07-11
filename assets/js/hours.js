document.querySelectorAll(".dayToggle").forEach(function(box){

    box.addEventListener("change",function(){

        const row=this.closest(".row");

        const inputs=row.querySelectorAll("input[type=time]");

        inputs.forEach(function(input){

            input.disabled=!box.checked;

        });

    });

});