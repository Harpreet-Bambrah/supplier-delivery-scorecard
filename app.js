"use strict";

const month = document.querySelector("#month");
month.addEventListener("change", () => {
  if (month.checkValidity()) {
    month.form.requestSubmit();
  }
});
