// Magtanong muna bago mag-claim o magbura
document.addEventListener("click", function (event) {
  const button = event.target.closest("button");
  if (!button) return;
  if (button.value === "redeem" && !confirm("Naibigay na ba ang libreng reward?")) event.preventDefault();
  if (button.value === "delete" && !confirm("Sigurado ka bang buburahin ang customer na ito?")) event.preventDefault();
});

// Kusang mag-update ang card, listahan ng customer, at history kada 2 segundo
if (document.querySelector(".loyalty, .scroll")) {
  setInterval(async function () {
    try {
      const response = await fetch(location.href, { cache: "no-store" });
      if (response.redirected) {
        location.reload(); // naka-log out na o nabura ang account
        return;
      }
      const page = new DOMParser().parseFromString(await response.text(), "text/html");
      const bago = page.querySelector("main");
      const luma = document.querySelector("main");
            const nagta_type = ["INPUT", "SELECT"].includes(document.activeElement.tagName);
      if (!nagta_type && page.querySelector(".loyalty, .scroll") && bago.innerHTML !== luma.innerHTML) {
        luma.innerHTML = bago.innerHTML;
      }
    } catch (error) {
      // susubukan ulit mamaya
    }
  }, 2000);
}