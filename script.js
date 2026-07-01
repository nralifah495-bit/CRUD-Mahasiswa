const form = document.querySelector("form");

form.addEventListener("submit", function(e) {
    e.preventDefault();

    const data = new FormData(form);

    fetch("index.php", {
        method: "POST",
        body: data
    })
    .then(response => response.text())
    .then(result => {
        alert("Data berhasil disimpan");
        location.reload();
    })
    .catch(error => {
        console.log(error);
    });
});