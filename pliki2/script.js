function dodaj() {
    let pole = document.getElementById("zadanie");
    let tekst = pole.value;

    if (tekst !== "" && text.trim().length > 0) {
        let element = document.createElement("li");
        element.innerHTML = tekst +
            ' <button onclick="wykonaj(this)">Wykonane</button>';

        document.getElementById("lista").appendChild(element);
        pole.value = "";
    }
}

function wykonaj(przycisk) {
    let element = przycisk.parentElement;
    element.style.textDecoration = "line-through";
}
