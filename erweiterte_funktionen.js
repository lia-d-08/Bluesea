/* Teilnehmer/innen wird nur angezeigt, wenn bei den Radiobuttons Gruppe ausgesucht wurde
Codebeispeil von OneNote in Kombination mit Chat GPT hat mir geholfen */

const radios = document.querySelectorAll('input[name="group"]');
const participantsWrapper = document.getElementById("participants-wrapper");
const participantsInput = document.getElementById("participants");

radios.forEach((radio) => {
  radio.addEventListener("change", () => {
    if (radio.value === "gruppe" && radio.checked) {
      participantsWrapper.style.display = "block";
      participantsInput.setAttribute("required", "required");
    } else {
      participantsWrapper.style.display = "none";
      participantsInput.removeAttribute("required");
      participantsInput.value = "";
    }
  });
});
