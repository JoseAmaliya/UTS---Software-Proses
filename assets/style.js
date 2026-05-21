// ==========================
// KONFIRMASI HAPUS
// ==========================
function konfirmasiHapus(){

    return confirm(
        "Yakin ingin menghapus data ini?"
    );

}

// ==========================
// AUTO CLOSE ALERT
// ==========================
setTimeout(() => {

    let alertBox =
    document.querySelector(".alert");

    if(alertBox){

        alertBox.style.opacity = "0";

        setTimeout(() => {

            alertBox.style.display = "none";

        },500);

    }

},3000);

// ==========================
// ANIMASI CARD
// ==========================
document.addEventListener(
    "DOMContentLoaded",
    function(){

        const cards =
        document.querySelectorAll(".card");

        cards.forEach((card,index)=>{

            card.style.opacity = "0";
            card.style.transform =
            "translateY(20px)";

            setTimeout(()=>{

                card.style.transition =
                "0.5s ease";

                card.style.opacity = "1";

                card.style.transform =
                "translateY(0px)";

            },index * 150);

        });

    }
);

// ==========================
// BUTTON LOADING
// ==========================
const forms =
document.querySelectorAll("form");

forms.forEach((form)=>{

    form.addEventListener(
        "submit",
        function(){

            const btn =
            form.querySelector(
                "button[type='submit']"
            );

            if(btn){

                btn.innerHTML =
                `
                <i class="fa-solid fa-spinner fa-spin"></i>
                Loading...
                `;

                btn.disabled = true;

            }

        }
    );

});

// ==========================
// PREVIEW INPUT FOCUS
// ==========================
const inputs =
document.querySelectorAll(
    "input, select, textarea"
);

inputs.forEach((input)=>{

    input.addEventListener(
        "focus",
        function(){

            this.style.transform =
            "scale(1.02)";

        }
    );

    input.addEventListener(
        "blur",
        function(){

            this.style.transform =
            "scale(1)";

        }
    );

});