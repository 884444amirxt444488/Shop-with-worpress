
console.log("Main JS Loaded");

const burgerBtn = document.querySelector("#burgerBtn")
const mobileMenu = document.querySelector("#butger_box")
const burgerBtn2 = document.querySelector("#burgerBtn2")
const AllHeadersLinks = document.querySelectorAll(".link2")

burgerBtn.addEventListener("click", () => {
    mobileMenu.classList.add("active")
})

burgerBtn2.addEventListener("click", () => {
    mobileMenu.classList.remove("active")
})

AllHeadersLinks.forEach((item) => {
    item.addEventListener("click", () => {
        mobileMenu.classList.remove("active")
    })
})


document.addEventListener("click", (e) => {
    const clickInsideMenue = mobileMenu.contains(e.target)
    const clickedBurgerBtn = burgerBtn.contains(e.target)

    if (!clickInsideMenue && !clickedBurgerBtn) {
        mobileMenu.classList.remove("active")
    }
})

const EditButtons = document.querySelectorAll(".edit_shopping_cart_btn");

EditButtons.forEach((btn) => {

    const Cart = btn.closest(".shopping_cart");
    const Stock = Cart.querySelector(".stock");
    const DeleteBtn = Cart.querySelector(".delete_shopping_cart_btn");
    const Form = btn.closest("form");

    let CurrentValue = "";


    btn.addEventListener("click", (e) => {

        if (btn.textContent.trim().toLowerCase() === "edit") {

            e.preventDefault();

            CurrentValue = Stock.textContent
                .replace("Stock:", "")
                .trim();

            const input = document.createElement("input");

            input.type = "number";
            input.name = "quantity";
            input.value = CurrentValue;
            input.min = "1";
            input.required = true;

            input.classList.add("stock_in");

            input.setAttribute("form", Form.id);

            Stock.textContent = "Stock: ";
            Stock.appendChild(input);

            DeleteBtn.textContent = "Close";
            DeleteBtn.type = "button";

            btn.textContent = "Save";
            btn.type = "submit";

        }

        else {

            const input = Stock.querySelector("input");
            const NewValue = Number(input.value);

            if (!input.value || !Number.isInteger(NewValue) || NewValue < 1) {
                e.preventDefault();
                input.focus();
                return;
            }

            // Allow form submission
        }

    });

    DeleteBtn.addEventListener("click", (e) => {

        if (DeleteBtn.textContent.trim().toLowerCase() === "close") {

            e.preventDefault();

            Stock.textContent = `Stock: ${CurrentValue}`;

            btn.textContent = "Edit";
            btn.type = "button";

            DeleteBtn.textContent = "Delete";
            DeleteBtn.type = "submit";

        }

    });

});
