//type d'evenement
function gererevenement(){
    const evenement = document.getElementById("evenement").value;
    const champevenement = document.getElementById("champevent");

    if(evenement=== "autret"){
        champevenement.style.display = "block";
        document.getElementById("champeven").required = true;
    }else{
        champevenement.style.display = "none";
        document.getElementById("champeven").required = false;
    }
}
//lieu
function gererLieu() {
  const lieu = document.getElementById("lieu").value;
  const champAdresse = document.getElementById("adressesl");

  if (lieu === "autre") {
    champAdresse.style.display = "block";
    document.getElementById("adresse").required = true;
  } else {
    champAdresse.style.display = "none";
    document.getElementById("adresse").required = false;
  }
}
//confirmation
document.getElementById('formulairevenement').addEventListener('submit', function(e) {
      e.preventDefault();
      document.getElementById('formulairevenement').reset();
      document.getElementById('confirmation').style.display = 'block';
    });
    