document.querySelector("form").addEventListener("submit", function (e) {
    e.preventDefault(); // Empêche l'envoi réel

    // Affiche le message de confirmation
    const confirmation = document.getElementById("confirmation");
    confirmation.style.display = "block";

    // Réinitialise le formulaire après 2 secondes
    setTimeout(() => {
      this.reset();
    }, 1000);
  });