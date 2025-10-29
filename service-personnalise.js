function gererLieu() {
    const lieu = document.getElementById("lieu").value;
    const adresseL = document.getElementById("adressesl");

    if (lieu === "autre") {
      adresseL.style.display = "block";
      document.getElementById("adressesl").required = true;
    } else {
      adresseL.style.display = "none";
      document.getElementById("adressesl").required = false;
    }
  }